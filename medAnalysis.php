

<!DOCTYPE html>
<html>
<head>
    <title>ELECTRONIC MEDICAL RECORDS</title>
</head>
<body>

<link rel="stylesheet" type="text/css" href="styleMA.css">

    <h1>VitaLine</h1>
    <h2> Medication Prescriptions By Time Span </h2>
    <form action="medAnalysis.php" method="post">
        <label for="start_year">Start Year:</label>
        <input type="number" name="start_year" id="start_year" required>

        <label for="end_year">End Year:</label>
        <input type="number" name="end_year" id="end_year" required><br>
<br>
        <input type="submit" value="Submit">
    </form>
    <br>
    <a href="mainPage.php" class="button-link"><button type="button">← Back to Main Page</button></a>
</body>
</html>


<?php
$dbname = "MR";
$servername = "localhost";
$username = "root";
$password = "";


$conn = new mysqli($servername, $username, $password, $dbname);
// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $startYear = $_POST['start_year'];
    $endYear = $_POST['end_year'];

    // validate that end year is not before start year
    if ($endYear < $startYear) {
        die("End year must be on or after the start year.");
    }

    // query to get the prescription count of each doctor 
    $sql = "SELECT doctor_id, COUNT(*) AS prescription_count
            FROM medications
            LEFT JOIN visit_details ON medications.encounter_id = visit_details.encounter_id
            WHERE YEAR(visit_details.date) BETWEEN $startYear AND $endYear
            GROUP BY doctor_id
            ORDER BY prescription_count DESC";

    $result = $conn->query($sql);

    if ($result) {
        // check if there are any rows in the result 
        if ($result->num_rows > 0) {
            echo "<h2>Results</h2>";
            echo "<table><tr><th>Doctor ID</th><th>Prescription Count</th></tr>";
            // iterate through each row in the result 
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row['doctor_id'] . "</td><td>" . $row['prescription_count'] . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='no-results'>No prescriptions found for the specified time range.</p>";
        
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>