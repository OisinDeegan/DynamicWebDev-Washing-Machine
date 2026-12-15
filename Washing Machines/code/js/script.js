let showModalLogin = () =>{
    let modal = document.getElementById("login_modal");
    modal.style.display = "block";
    document.getElementById("backdrop").style.display = "block";

    modal_header = `<span class="close_cursor" onclick="hideModalLogin()">&times;</span>
    <div class="modal-content">`;

    modal_content = `<form id="login" onsubmit="return loginUser();">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name ="username" required><br>
                        <label for"password">Password:</label>
                        <input type="password" id="password" name="password" required><br>
                        <div id="login_button">
                            <input type="submit" value="Login"><br>
                        </div>
                    </form>

                    <div id="login_response"><br></div>
                    
                    Create account here: <button class="button_3" onclick="showCreateUserModal()">Create User</button>
                    </div>`;

    modal.innerHTML = modal_header + modal_content;
}

let hideModalLogin = () =>{
    let modal = document.getElementById("login_modal");
    modal.style.display = "none";
    document.getElementById("backdrop").style.display = "none";
}

function loginUser(){
    const formData = new FormData(document.getElementById("login"));

    fetch("login.php", {

        method:"POST",
        body: formData,
    })
    .then((response) => {
        if (response.ok) {
            return response.json();
        }
        throw new Error("Network response was not ok");
    })
    .then((data) => {
        if (data.success) {
            document.getElementById("login_response").innerHTML = data.message;
            document.getElementById("user_name").innerHTML = formData.get("username");
            hideModalLogin();
        } else {
            document.getElementById("login_response").innerHTML = data.message;
        }
    })
    .catch((error) => {
        console.error("Error:", error);
    });

    return false;
}