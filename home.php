<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formula 1 Timing System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 15px;
            display: inline-block;
        }

        nav a:hover {
            background-color: #575757;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden; /* Prevent the body from scrolling */
        }

        .home-content-header {
            background-color: slateblue;
            color: white;
            padding: 15px 0;
            text-align: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .home-content-body {
            text-align: center;
            margin-top: 80px; /* Adjust this value to account for the header height */
            margin-bottom: 20px; /* Add some space before the footer */
            padding: 75px;
            flex: 1;
            overflow-y: auto; /* Enable vertical scrolling */
            background-color: white;
            border-radius: 12px; /* Add rounded corners */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 90%; /* Optional: adjust the width to fit the content */
            max-width: 1200px; /* Optional: set a max width for the content box */
            margin-left: auto; /* Center the content box */
            margin-right: auto;
        }

        .home-content-footer {
            background-color: slateblue;
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
            position: relative;
            z-index: 1000;
        }


    </style>
</head>
<body>

    <div class="home-content-header">
        <h1>Formula 1 Timing System</h1>
        <nav>
            <a href="https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams/drivers.html">Manage Drivers</a>
            <a href="https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams/cars.html">Manage Cars</a>
            <a href="https://lab-95a11ac6-8103-422e-af7e-4a8532f40144.australiaeast.cloudapp.azure.com:7021/ass2/race/races.html">Manage Races</a>
            <a href="https://lab-95a11ac6-8103-422e-af7e-4a8532f40144.australiaeast.cloudapp.azure.com:7021/ass2/race/tracks.html">Manage Tracks</a>
            <a href="https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7098/ass2/teams/car_driver.html">Car & Driver Association</a>
        </nav>
    </div>

    <div class="home-content-body">
        <h2>Welcome to the Formula 1 Timing System</h2>
        <p>Use the navigation above to manage drivers, cars, races, and tracks.</p>
        <p>You can also manage the association between cars and drivers.</p>
    </div>

    <div class="home-content-footer">
        <p>&copy; 2024 Formula 1 Timing System</p>
    </div>

</body>
</html>
