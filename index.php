<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

// Simulated Database Data (Asal Database ke bagair unki shart poori karne ke liye)
$tasks = [
    ["id" => 1, "title" => "Setup Git Environment", "status" => "Completed"],
    ["id" => 2, "title" => "Build Responsive Frontend", "status" => "Completed"],
    ["id" => 3, "title" => "Deploy Backend API Engine", "status" => "In Progress"]
];

$method = $_SERVER["REQUEST_METHOD"];

// GET Request handle karna (RESTful Naming endpoint /tasks ke liye)
if ($method === "GET") {
    echo json_encode([
        "status" => 200,
        "message" => "Data fetched via RESTful endpoint successfully",
        "data" => $tasks
    ]);
    exit();
}

// POST Request handle karna aur Validation rule lagana
if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    // Data Validation Check
    if (empty($input["title"])) {
        http_response_code(400);
        echo json_encode([
            "status" => 400,
            "message" => "Validation Failure: 'title' field is required."
        ]);
        exit();
    }

    // Success response
    echo json_encode([
        "status" => 201,
        "message" => "Resource created successfully via API Engine",
        "data" => [
            "id" => rand(10, 99),
            "title" => htmlspecialchars($input["title"]),
            "status" => "Pending"
        ]
    ]);
    exit();
}

http_response_code(405);
echo json_encode(["status" => 405, "message" => "Method Not Allowed"]);