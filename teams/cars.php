<?php
$teamBaseUrl = 'https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams';

require 'dbconn.php';  // Assuming you have a db_connection.php file for database connectivity

// Enable CORS headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

// Check if 'number' parameter is present
//$carid = isset($_GET['id']) ? intval($_GET['id']) : null;
$carid = isset($request[0]) && is_numeric($request[0]) ? intval($request[0]) : null;

if ($method === 'GET') {
    if ($carid !== null) {
        // Retrieve specific driver by 'number'

        $sql = "SELECT * FROM cars WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $carid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Return the specific driver as JSON
            echo json_encode($result->fetch_assoc());
        } else {
            // Driver not found
            http_response_code(404);
            echo json_encode(["error" => "car not found"]);
        }
        $stmt->close();
    } else {
        // If no 'number' parameter is present, return all drivers
        $sql = "SELECT * FROM cars";
        $result = $conn->query($sql);
        $cars = [];

        while ($row = $result->fetch_assoc()) {
            $cars[] = $row;
        }
        echo json_encode($cars);
    }
}elseif ($method === 'POST') {
    // Read the raw input data
    $input = file_get_contents("php://input");

    // Decode the JSON input into a PHP associative array
    $data = json_decode($input, true);

    // Check if the input data is valid and not null
    if ($data === null) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Invalid JSON format"]);
        exit();
    }

    // Extract car details from the input data
    $driverNumber = isset($data['driver_number']) ? intval($data['driver_number']) : null;
    $suitabilityRace = isset($data['suitability_race']) ? intval($data['suitability_race']) : null;
    $suitabilityStreet = isset($data['suitability_street']) ? intval($data['suitability_street']) : null;
    $reliability = isset($data['reliability']) ? intval($data['reliability']) : null;

    // Check if all required fields are provided
    if ($suitabilityRace === null || $suitabilityStreet === null || $reliability === null) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "All fields are required"]);
        exit();
    }

    // Insert the new car into the database
    $sql = "INSERT INTO cars (driver_number, suitability_race, suitability_street, reliability) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $driverNumber, $suitabilityRace, $suitabilityStreet, $reliability);

    if ($stmt->execute()) {
        http_response_code(201); // Created
        echo json_encode(["message" => "Car added successfully"]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Failed to add car: " . $stmt->error]);
    }
} elseif ($method === 'PUT') {
        // Handle updating a car
        if ($carid !== null) {
            $input = file_get_contents("php://input");
            $data = json_decode($input, true);
            if ($data === null) {
                http_response_code(400); // Bad Request
                echo json_encode(["error" => "Invalid JSON format"]);
                exit();
            }
    
            // Extract values from the input data
            $driverNumber = isset($data['driver_number']) ? intval($data['driver_number']) : null;
            $suitabilityRace = isset($data['suitability_race']) ? intval($data['suitability_race']) : null;
            $suitabilityStreet = isset($data['suitability_street']) ? intval($data['suitability_street']) : null;
            $reliability = isset($data['reliability']) ? intval($data['reliability']) : null;
    
            // Check if all required fields are provided
            if ($suitabilityRace === null || $suitabilityStreet === null || $reliability === null) {
                http_response_code(400); // Bad Request
                echo json_encode(["error" => "All fields (suitability_race, suitability_street, reliability) are required"]);
                exit();
            }
    
            // Step 1: Check if the car already exists
            $sql = "SELECT * FROM cars WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $carid);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows > 0) {
                // Car exists, so update the details
                $updateSql = "UPDATE cars SET driver_number = ?, suitability_race = ?, suitability_street = ?, reliability = ? WHERE id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("iiiii", $driverNumber, $suitabilityRace, $suitabilityStreet, $reliability, $carid);
    
                if ($updateStmt->execute()) {
                    echo json_encode(["message" => "Car updated successfully"]);
                } else {
                    http_response_code(500); // Internal Server Error
                    echo json_encode(["error" => "Failed to update car: " . $updateStmt->error]);
                }
                $updateStmt->close();
            } else {
                // Car does not exist
                http_response_code(404); // Not Found
                echo json_encode(["error" => "Car not found"]);
            }
            $stmt->close();
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(["error" => "Car ID is required for updating"]);
        }
    } elseif ($method === 'DELETE') {
        // Handle deleting a car
        if ($carid !== null) {
            $sql = "DELETE FROM cars WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $carid);
    
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(["message" => "Car deleted successfully"]);
                } else {
                    http_response_code(404); // Not Found
                    echo json_encode(["error" => "Car not found"]);
                }
            } else {
                http_response_code(500); // Internal Server Error
                echo json_encode(["error" => "Failed to delete car: " . $stmt->error]);
            }
            $stmt->close();
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(["error" => "Car ID is required for deleting"]);
        }
    } else {
        http_response_code(405); // Method Not Allowed
        echo json_encode(["error" => "Method not allowed"]);
    }
    

$conn->close();
?>

