<?php
require 'dbconn.php'; // Assuming you have a db_connection.php file for database connectivity
$teamBaseUrl = 'https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams';

// Enable CORS headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check for database connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

// Get the car ID and check if the driver parameter is present
$carID = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($method === 'GET') {
    // GET /car/:id/driver - Retrieve the driver associated with a car
    if ($carID !== null) {
        $sql = "SELECT d.driver_number, d.short_name, d.driver_name FROM cars c
                LEFT JOIN drivers d ON c.driver_number = d.driver_number
                WHERE c.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $carID);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            echo json_encode($result->fetch_assoc());
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Driver not found for the specified car"]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Car ID is required"]);
    }
} elseif ($method === 'PUT') {
    // PUT /car/:id/driver - Associate a driver with a car
    $data = json_decode(file_get_contents('php://input'), true);
    $driverNumber = isset($data['driverNumber']) ? intval($data['driverNumber']) : null;
    if ($carID !== null && $driverNumber !== null) {
        $sql = "UPDATE cars SET driver_number = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $driverNumber, $carID);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Driver associated with car successfully"]);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Failed to associate driver with car"]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Car ID and driver number are required"]);
    }
} elseif ($method === 'DELETE') {
    // DELETE /car/:id/driver - Remove the driver from a car
    if ($carID !== null) {
        $sql = "UPDATE cars SET driver_number = NULL WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $carID);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Driver removed from car successfully"]);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Failed to remove driver from car"]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Car ID is required"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
}

$conn->close();
