<!DOCTYPE html>
<html>

<head>
    <title>Filling Database</title>
</head>

<body>

<?php
/*
 * db_seeder.php
 * Run AFTER db_generator.php. Fills every table with sample data.
 * Safe to re-run: tables are emptied first, so you won't get duplicates.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbname = "washing_machine_db";

// Same connection details that db_generator.php uses
$conn = new mysqli("oisinproject", "root", "", $dbname);
$conn->set_charset("utf8mb4");

try {
    $conn->begin_transaction();

    // ------------------------------------------------------------
    // Empty tables (foreign key checks off so order doesn't matter)
    // ------------------------------------------------------------
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    foreach (["order_items", "orders", "saved_comparisons", "users", "subjects", "washing_machines"] as $table) {
        $conn->query("TRUNCATE TABLE $table");
    }
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    echo "Tables cleared<br>";

    // ------------------------------------------------------------
    // washing_machines
    // brand, model, weight_kg, price, stock, description, image_url, is_active
    // ------------------------------------------------------------
    $machines = [
        ["Bosch",    "Serie 4 WAN28258GB",   68.00, 449.00, 25, "8kg front loader with 1400 rpm spin and EcoSilence Drive motor.",          "images/machines/bosch-serie4.jpg",   1],
        ["Bosch",    "Serie 6 WGG244A9GB",   72.50, 649.00, 14, "9kg front loader with i-DOS automatic dosing and 15 minute quick wash.",     "images/machines/bosch-serie6.jpg",   1],
        ["Samsung",  "Series 5 WW90T534DAW", 66.00, 399.00, 30, "9kg front loader with AddWash door and Hygiene Steam cycle.",                "images/machines/samsung-series5.jpg",1],
        ["Samsung",  "Series 7 WW11BB744DGB",76.00, 699.00,  9, "11kg smart washer with AI Control and Wi-Fi app connectivity.",              "images/machines/samsung-series7.jpg",1],
        ["LG",       "F4V510WSE",            70.00, 479.00, 18, "10.5kg front loader with AI DD and direct drive motor.",                    "images/machines/lg-f4v510.jpg",      1],
        ["LG",       "F4V710STSE",           73.00, 599.00, 12, "10.5kg TurboWash 360 with steam and 6 Motion DD technology.",              "images/machines/lg-f4v710.jpg",      1],
        ["Miele",    "WWB020 WCS",           74.00, 899.00,  6, "8kg front loader with CapDosing and a 20 year design lifetime.",           "images/machines/miele-wwb020.jpg",   1],
        ["Hotpoint", "NSWM 843C",            63.50, 329.00, 40, "8kg budget front loader with Steam Hygiene and 1400 rpm spin.",             "images/machines/hotpoint-nswm843.jpg",1],
        ["Beko",     "WTL84151W",            61.00, 279.00, 35, "8kg entry level front loader with 15 minute quick programme.",              "images/machines/beko-wtl84151.jpg",  1],
        ["Indesit",  "BWE 91484X",           62.00, 299.00,  0, "9kg front loader, currently out of stock.",                                 "images/machines/indesit-bwe91484.jpg",1],
        ["Siemens",  "iQ700 WG56G2M9GB",     77.00, 849.00,  5, "10kg front loader with speedPack and intelligent dosing.",                  "images/machines/siemens-iq700.jpg",  1],
        ["Candy",    "Smart CS 148TE",       60.00, 259.00, 22, "8kg front loader with NFC connectivity. Discontinued model.",               "images/machines/candy-cs148te.jpg",  0],
    ];

    $stmt = $conn->prepare(
        "INSERT INTO washing_machines (brand, model, weight_kg, price, stock, description, image_url, is_active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $machineIds = [];
    $machineWeights = [];
    $machinePrices = [];
    foreach ($machines as $m) {
        $stmt->bind_param("ssddissi", $m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $m[7]);
        $stmt->execute();
        $id = $conn->insert_id;
        $machineIds[] = $id;
        $machineWeights[$id] = $m[2];
        $machinePrices[$id] = $m[3];
    }
    $stmt->close();
    echo count($machines) . " washing machines added<br>";

    // ------------------------------------------------------------
    // subjects
    // name, category, avg_weight_kg, image_url
    // (avg_weight_kg is DECIMAL(10,2), so the smallest value is 0.01)
    // ------------------------------------------------------------
    $subjects = [
        // Animals
        ["Hamster",            "Animals",   0.12,      "images/subjects/hamster.jpg"],
        ["House cat",          "Animals",   4.50,      "images/subjects/cat.jpg"],
        ["Labrador",           "Animals",   30.00,     "images/subjects/labrador.jpg"],
        ["Sheep",              "Animals",   75.00,     "images/subjects/sheep.jpg"],
        ["Red deer",           "Animals",   150.00,    "images/subjects/red-deer.jpg"],
        ["Horse",              "Animals",   500.00,    "images/subjects/horse.jpg"],
        ["Cow",                "Animals",   650.00,    "images/subjects/cow.jpg"],
        ["African elephant",   "Animals",   6000.00,   "images/subjects/elephant.jpg"],
        ["Blue whale",         "Animals",   150000.00, "images/subjects/blue-whale.jpg"],
        // Food
        ["Apple",              "Food",      0.18,      "images/subjects/apple.jpg"],
        ["Loaf of bread",      "Food",      0.80,      "images/subjects/bread.jpg"],
        ["Bag of potatoes",    "Food",      2.50,      "images/subjects/potatoes.jpg"],
        ["Watermelon",         "Food",      9.00,      "images/subjects/watermelon.jpg"],
        // Household
        ["Smartphone",         "Household", 0.19,      "images/subjects/smartphone.jpg"],
        ["Laptop",             "Household", 2.00,      "images/subjects/laptop.jpg"],
        ["Bowling ball",       "Household", 6.30,      "images/subjects/bowling-ball.jpg"],
        ["Microwave",          "Household", 14.00,     "images/subjects/microwave.jpg"],
        ["Fridge freezer",     "Household", 65.00,     "images/subjects/fridge.jpg"],
        // People
        ["Newborn baby",       "People",    3.50,      "images/subjects/baby.jpg"],
        ["Adult human",        "People",    75.00,     "images/subjects/human.jpg"],
        ["Rugby player",       "People",    105.00,    "images/subjects/rugby.jpg"],
        // Vehicles
        ["Bicycle",            "Vehicles",  12.00,     "images/subjects/bicycle.jpg"],
        ["Motorbike",          "Vehicles",  200.00,    "images/subjects/motorbike.jpg"],
        ["Small car",          "Vehicles",  1100.00,   "images/subjects/car.jpg"],
        ["Double decker bus",  "Vehicles",  11000.00,  "images/subjects/bus.jpg"],
    ];

    $stmt = $conn->prepare(
        "INSERT INTO subjects (name, category, avg_weight_kg, image_url) VALUES (?, ?, ?, ?)"
    );
    $subjectIds = [];
    $subjectWeights = [];
    foreach ($subjects as $s) {
        $stmt->bind_param("ssds", $s[0], $s[1], $s[2], $s[3]);
        $stmt->execute();
        $id = $conn->insert_id;
        $subjectIds[] = $id;
        $subjectWeights[$id] = $s[2];
    }
    $stmt->close();
    echo count($subjects) . " subjects added<br>";

    // ------------------------------------------------------------
    // users
    // username, email, password_hash, is_admin
    // All sample accounts use the password: password123
    // ------------------------------------------------------------
    $users = [
        ["admin",   "admin@example.com",   1],
        ["oisin",   "oisin@example.com",   1],
        ["aoife",   "aoife@example.com",   0],
        ["conor",   "conor@example.com",   0],
        ["siobhan", "siobhan@example.com", 0],
        ["liam",    "liam@example.com",    0],
        ["niamh",   "niamh@example.com",   0],
    ];

    $stmt = $conn->prepare(
        "INSERT INTO users (username, email, password_hash, is_admin) VALUES (?, ?, ?, ?)"
    );
    $userIds = [];
    foreach ($users as $u) {
        $hash = password_hash("password123", PASSWORD_DEFAULT);
        $stmt->bind_param("sssi", $u[0], $u[1], $hash, $u[2]);
        $stmt->execute();
        $userIds[] = $conn->insert_id;
    }
    $stmt->close();
    echo count($users) . " users added (password for all: password123)<br>";

    // ------------------------------------------------------------
    // saved_comparisons
    // result_value = how many of the subject (x quantity) it takes to
    // match the machine's weight, i.e. machine weight / total subject weight
    // ------------------------------------------------------------
    mt_srand(42); // fixed seed so the data is the same on every run

    $stmt = $conn->prepare(
        "INSERT INTO saved_comparisons (user_id, subject_id, machine_id, subject_quantity, result_value)
         VALUES (?, ?, ?, ?, ?)"
    );
    $comparisonCount = 30;
    for ($i = 0; $i < $comparisonCount; $i++) {
        $userId    = $userIds[array_rand($userIds)];
        $subjectId = $subjectIds[array_rand($subjectIds)];
        $machineId = $machineIds[array_rand($machineIds)];
        $quantity  = mt_rand(1, 5);

        $result = $machineWeights[$machineId] / ($subjectWeights[$subjectId] * $quantity);
        $result = round($result, 2);

        $stmt->bind_param("iiiid", $userId, $subjectId, $machineId, $quantity, $result);
        $stmt->execute();
    }
    $stmt->close();
    echo "$comparisonCount saved comparisons added<br>";

    // ------------------------------------------------------------
    // orders + order_items
    // total is calculated from the items so everything adds up
    // ------------------------------------------------------------
    $addresses = [
        "12 Shop Street, Galway, H91 AB12",
        "45 Eyre Square, Galway, H91 CD34",
        "7 Salthill Road, Galway, H91 EF56",
        "23 Main Street, Tuam, Co. Galway, H54 GH78",
        "9 Dublin Road, Oranmore, Co. Galway, H91 JK90",
        "31 Bridge Street, Athlone, Co. Westmeath, N37 LM12",
        "5 O'Connell Street, Limerick, V94 NP34",
        "18 Patrick Street, Cork, T12 QR56",
    ];

    $orderStmt = $conn->prepare(
        "INSERT INTO orders (user_id, total, shipping_address) VALUES (?, ?, ?)"
    );
    $itemStmt = $conn->prepare(
        "INSERT INTO order_items (order_id, machine_id, quantity, unit_price) VALUES (?, ?, ?, ?)"
    );

    $orderCount = 12;
    $itemCount = 0;
    for ($i = 0; $i < $orderCount; $i++) {
        $userId  = $userIds[array_rand($userIds)];
        $address = $addresses[array_rand($addresses)];

        // pick 1-3 different machines for this order
        $numItems = mt_rand(1, 3);
        $picked = (array) array_rand($machineIds, $numItems);

        $items = [];
        $total = 0;
        foreach ($picked as $idx) {
            $machineId = $machineIds[$idx];
            $qty = mt_rand(1, 2);
            $price = $machinePrices[$machineId];
            $items[] = [$machineId, $qty, $price];
            $total += $qty * $price;
        }

        $orderStmt->bind_param("ids", $userId, $total, $address);
        $orderStmt->execute();
        $orderId = $conn->insert_id;

        foreach ($items as $it) {
            $itemStmt->bind_param("iiid", $orderId, $it[0], $it[1], $it[2]);
            $itemStmt->execute();
            $itemCount++;
        }
    }
    $orderStmt->close();
    $itemStmt->close();
    echo "$orderCount orders added with $itemCount order items<br>";

    $conn->commit();
    echo "<br><strong>Database filled successfully.</strong>";
} catch (Throwable $e) {
    $conn->rollback();
    echo "<br>Error filling database: " . htmlspecialchars($e->getMessage());
}

$conn->close();
?>

</body>
</html>
