<?php
require 'dbconn.php'; // Include your database connection
$teamBaseUrl = 'https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams';


// Enable CORS headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if the database connection failed
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$driverNumber = isset($_GET['number']) ? intval($_GET['number']) : null;

if ($method === 'GET') {
    if ($driverNumber !== null) {
        // Retrieve a specific driver by 'number'
        $sql = "SELECT * FROM drivers WHERE driver_number = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $driverNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            echo json_encode($result->fetch_assoc());
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Driver not found"]);
        }
        $stmt->close();
    } else {
        // Retrieve all drivers
        $sql = "SELECT * FROM drivers";
        $result = $conn->query($sql);
        $drivers = [];

        while ($row = $result->fetch_assoc()) {
            $drivers[] = $row;
        }
        echo json_encode($drivers);
    }
} elseif ($method === 'PUT') {
    // Handle updating a driver
    if ($driverNumber !== null) {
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

        // Extract values from the input data
        $shortName = isset($data['shortName']) ? $data['shortName'] : null;
        $driverName = isset($data['driverName']) ? $data['driverName'] : null;
        $skillRace = isset($data['skillRace']) ? intval($data['skillRace']) : null;
        $skillStreet = isset($data['skillStreet']) ? intval($data['skillStreet']) : null;

        // Check if all required fields are provided
        if ($driverNumber === null || $shortName === null || $driverName === null || $skillRace === null || $skillStreet === null) {
            http_response_code(400); // Bad Request
            echo json_encode(["error" => "All fields are required"]);
            exit();
        }

        // Step 1: Check if the driver already exists
        $sql = "SELECT * FROM drivers WHERE driver_number = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $driverNumber);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Driver exists, so update the details
            $updateSql = "UPDATE drivers SET short_name = ?, driver_name = ?, skill_race = ?, skill_street = ? WHERE driver_number = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("ssiii", $shortName, $driverName, $skillRace, $skillStreet, $driverNumber);

            if ($updateStmt->execute()) {
                echo json_encode(["message" => "Driver updated successfully"]);
            } else {
                http_response_code(500); // Internal Server Error
                echo json_encode(["error" => "Failed to update driver: " . $updateStmt->error]);
            }
            $updateStmt->close();
        } else {
            // Driver does not exist, so insert a new driver
            $insertSql = "INSERT INTO drivers (driver_number, short_name, driver_name, skill_race, skill_street) VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("issii", $driverNumber, $shortName, $driverName, $skillRace, $skillStreet);

            if ($insertStmt->execute()) {
                http_response_code(201); // Created
                echo json_encode(["message" => "Driver added successfully"]);
            } else {
                http_response_code(500); // Internal Server Error
                echo json_encode(["error" => "Failed to insert driver: " . $insertStmt->error]);
            }
            $insertStmt->close();
        }
        $stmt->close();
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Driver number is required for updating"]);
    }
} elseif ($method === 'DELETE') {
    // Handle deleting a driver
    if ($driverNumber !== null) {
        $sql = "DELETE FROM drivers WHERE driver_number = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $driverNumber);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(["message" => "Driver deleted successfully"]);
            } else {
                http_response_code(404); // Not Found
                echo json_encode(["error" => "Driver not found"]);
            }
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(["error" => "Failed to delete driver: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Driver number is required for deleting"]);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["error" => "Method not allowed"]);
}

$conn->close();
