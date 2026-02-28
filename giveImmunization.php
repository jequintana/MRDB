<?php
$servername = "localhost";
$user = "root";
$pass = "";
$database = "MR";
// connect to database
$conn = mysqli_connect($servername, $user, $pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$patient_id = $vaccine_code = $date_given = $vaccine_name = "";
$patient_id_error = "";

// check for form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'];
    $vaccine_code = strtoupper($_POST['vaccine_code']);
    $date_given = $_POST['date_given'];
    $vaccine_name = $_POST['vaccine_name'];
    
    //validate patient id length
    if (!preg_match('/^\d{6}$/', $patient_id)) {
        $patient_id_error = "Patient ID must be exactly 6 numbers.";
    }
    //validate patient in database
    $check_query = "SELECT patient_id FROM patients WHERE patient_id = '$patient_id'";
    $result = $conn->query($check_query);
    if ($result->num_rows === 0) {
        $patient_id_error = "Patient ID does not exist in the database.";
    }

    $check_combination_query = "SELECT * FROM immunizations WHERE patient_id = '$patient_id' AND vaccine_code = '$vaccine_code'";
    $result_combination = $conn->query($check_combination_query);

    //check for combo of patient id and vaccine code, has to be unique, patient cant receive same vaccine more than once
    if ($result_combination->num_rows > 0) {
        $patient_id_error = "This combination of Patient ID and Vaccine Code already exists.";
    }
    //actual insertion
    if (empty($patient_id_error)) {
        $insert_query = "INSERT INTO immunizations (patient_id, vaccine_code, date_given, vaccine_name) VALUES ('$patient_id', '$vaccine_code', '$date_given', '$vaccine_name')";

        if (mysqli_query($conn, $insert_query)) {
            echo "<p style='color: #0074D9;'>Immunization record added successfully</p>";
        } else {
            echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Electronic Medical Records - Add Immunization</title>
<script>
    // JavaScript function to convert input to uppercase
    function makeUpperCase(el) {
        el.value = el.value.toUpperCase();
    }
</script>
</head>
<body>
<link rel="stylesheet" href="styleIM.css">
<h1>VitaLine</h1>
<div class="exit-button-container">
    <a href="mainPage.php" class="custom-button exit-button"> ← back to main page</a>
</div>
<div class="container">
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Patient ID: <input type="text" name="patient_id" required pattern="\d{6}" title="Patient ID must be exactly 6 numbers" maxlength="6">
    <span class="error"><?php echo $patient_id_error; ?></span><br>
    <br>
    Vaccine Code: <input type="text" name="vaccine_code" oninput="makeUpperCase(this)" required pattern="[A-Za-z0-9]{7}" title="Vaccine Code must be exactly 7 letters/numbers" maxlength="7"><br>
    <br>
    Date Given: <input type="date" name="date_given" required><br>
    <br>
    Vaccine Name: <input type="text" name="vaccine_name" required><br>
    <input type="submit" class="custom-button" value="Submit">
</form>

<div class="container">

</body>

</html>
