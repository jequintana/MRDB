<!DOCTYPE html>
<html>
<head>
    <title>ELECTRONIC MEDICAL RECORDS</title>
    <style>
        .error-message {
            color: red;
        }
    </style>
</head>
<body>

    <h1> VitaLine</h1>
    <h2>PATIENT MEDICATION request form</h2>
    <link rel="stylesheet" type="text/css" href="stylePQ.css">

    <form action="patientQuery.php" method="post">
        <label for="patient_id">Patient ID (must be 6 numbers):</label>
        <input type="text" name="patient_id" id="patient_id" required><br><br>

        <label for="visit_id"> If you know the visit ID, enter it here, otherwise leave it blank:</label>
        <input type="text" name="visit_id" id="visit_id"><br><br>

        <div class="button-container">
            <!-- submit button inside the form -->
            <button type="submit">Submit</button>

            <!-- back to Main Page link -->
            <a href="mainPage.php" class="no-underline"><button type="button">← Back to Main Page</button></a>
        </div>
    </form>
    
    <?php
    $dbname = "MR";
    $servername = "localhost";
    $username = "root";
    $password = "";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $patientID = $_POST['patient_id'];
        $encounterID = $_POST['visit_id'];

        // create query
        if (empty($encounterID)) {
            // If encounter ID is empty, select all medications for the given patient ID
            $sql = "SELECT * FROM medications WHERE patient_id = '$patientID'";
        } else {
            // If encounter ID is provided, select medications for the specific encounter
            $sql = "SELECT * FROM medications WHERE patient_id = '$patientID' AND encounter_id = '$encounterID'";
        }

        $result = $conn->query($sql);

        // check if the query was successful
        if ($result) {
            // check if there are any rows in the result 
            if ($result->num_rows > 0) {
                // output the results formatted by Dosage Description and Encounter ID under it
                echo "<h2>Medication Information</h2>";
                while ($row = $result->fetch_assoc()) {
                    echo "<p><strong>Dosage Description:</strong> " . $row['dosage_description'] . "</p>";
                    echo "<p><strong>Encounter ID:</strong> " . $row['encounter_id'] . "</p>";
                    echo "<hr>";
                }
            } else {
                // Display the error message in red
                echo "<p class='error-message'><strong>No medications found for the specified patient.</strong></p>";
            }
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();
    }
    ?>

</body>
</html>
