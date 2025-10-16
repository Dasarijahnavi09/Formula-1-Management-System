<?php
require 'dbconn.php';  // Assuming you have a db_connection.php file for database connectivity
$teamBaseUrl = 'https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams';

// Enable CORS headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Check for database connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$carID = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($method === 'GET') {
    // GET /car/:id/lap - Retrieve the lap result for a specific car
    if ($carID !== null) {
        // Retrieve car and driver details for calculating lap time
        $sql = "SELECT c.id, c.suitability_race, c.suitability_street, c.reliability, d.skill_race, d.skill_street
                FROM cars c 
                LEFT JOIN drivers d ON c.driver_number = d.driver_number 
                WHERE c.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $carID);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $car = $result->fetch_assoc();
            $trackType = isset($_GET['trackType']) ? $_GET['trackType'] : 'race'; // Default to race track
            $baseLapTime = isset($_GET['baseLapTime']) ? floatval($_GET['baseLapTime']) : 100.0; // Default base lap time

            // Determine reliability and chance of crashing
            $reliabilityFactor = ($trackType === 'street') ? $car['reliability'] + 10 : $car['reliability'] + 5;
            $crashed = rand(0, $reliabilityFactor) > $car['reliability'];

            if ($crashed) {
                $lapResult = [
                    "time" => 0,
                    "randomness" => 0,
                    "crashed" => true
                ];
            } else {
                // Calculate car's speed for the track type
                $carSuitability = $trackType === 'street' ? $car['suitability_street'] : $car['suitability_race'];
                $driverSkill = $trackType === 'street' ? $car['skill_street'] : $car['skill_race'];
                $speed = ($carSuitability + $driverSkill + (100 - $car['reliability'])) / 3;

                // Calculate lap time
                $lapTime = $baseLapTime + 10 * ($speed / 100);
                $randomness = rand(0, 500) / 100;  // Randomness factor between 0 and 5 seconds

                $lapResult = [
                    "time" => $lapTime + $randomness,
                    "randomness" => $randomness,
                    "crashed" => false
                ];
            }

            echo json_encode($lapResult);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Car not found"]);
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
?>


