<?php 
// Initialize the variable to show the form
$showForm = true;

$servername = "localhost";
$user = "root";
$pass = ""; 
$database = "MR";

// connect to database
$conn = mysqli_connect($servername, $user, $pass, $database);

// check if you can connect
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

function generatePatientId($conn) {
    $isUnique = false;
    $unique_patient_id = '';

    while (!$isUnique) {
        $unique_patient_id = rand(100000, 999999);

        $query = "SELECT patient_id FROM patients WHERE patient_id = '$unique_patient_id'";
        $result = $conn->query($query);

        if ($result->num_rows == 0) {
            $isUnique = true;
        }
    }

    return $unique_patient_id;
}

// check for form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $race = $_POST['race'];
    $ethnicity = $_POST['ethnicity'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $phone_number = $_POST['phone_number'];
    $allergies = $_POST['allergies'];
    // prep sql query to insert info
    $stmt = $conn->prepare("INSERT INTO patients (patient_id, name, dob, race, ethnicity, gender, address, phone_number, allergies) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $patient_id, $name, $dob, $race, $ethnicity, $gender, $address, $phone_number, $allergies);

    $patient_id = generatePatientId($conn);
    if ($stmt->execute()) {
        $added_name = $name;
        $added_patient_id = $patient_id;
        echo "<p class='success-message'>Record added successfully for <strong>$added_name (Patient ID: $added_patient_id)</strong></p>";
        $showForm = false;
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Electronic Medical Records - Add Patient</title>
<link rel="stylesheet" href="stylePC.css">
</head>
<body>


<h1 >VitaLine</h1>
<h2 class="centered-text">Create New Patient</h1>

<?php
if ($showForm) {
    echo '<form method="post" action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '" class="patient-form">';
    echo '    Name: <input type="text" name="name" required><br>';
    echo '    Date of Birth: <input type="date" name="dob" required><br>';
    echo '    Race: <select name="race" required>';
    echo '        <option value="white">White</option>';
    echo '        <option value="asian">Asian</option>';
    echo '        <option value="native">Native</option>';
    echo '        <option value="other">Other</option>';
    echo '        <option value="hawaiian">Hawaiian</option>';
    echo '        <option value="black">Black</option>';
    echo '    </select><br>';
    echo '    Ethnicity: <select name="ethnicity" required>';
    echo '        <option value="nonhispanic">NonHispanic</option>';
    echo '        <option value="hispanic">Hispanic</option>';
    echo '        <option value="other">Other</option>';
    echo '    </select><br>';
    echo '    Gender: <select name="gender" required>';
    echo '        <option value="M">Male</option>';
    echo '        <option value="F">Female</option>';
    echo '    </select><br>';
    echo '    Address: <input type="text" name="address" required placeholder="# StreetName Street"><br>';
    echo '    Phone Number: <input type="text" name="phone_number" pattern="[0-9]{10}" title="Must be exactly 10 digits" maxlength="10" required><br>';
    echo '    Allergies: <br>';
    echo '    <textarea name="allergies" placeholder="Enter allergies separated by commas"></textarea><br>';
    echo '    <input type="submit" value="Submit"> ';
    echo '</form>';
} else {

    echo '<div class="button-container">';
    echo '<a href="addVisit.php" class="button-link"><button class="action-button">Add Visit</button></a><br>';
    echo '<a href="patientCreation.php" class="button-link"><button class="action-button">Add another Patient</button></a><br>';
    echo '</div>';
}
?>
<a href="mainPage.php" style="text-decoration: none;"><button class="back-button"> ← Exit to Main Page</button></a>
</body>
</html>
