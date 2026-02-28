<?php 
session_start();

// connect to database
$servername = "localhost";
$user = "root";
$pass = ""; 
$database = "MR";
$conn = mysqli_connect($servername, $user, $pass, $database);           
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);       
}

// get patient and provider info from saved session
$pat = $_SESSION['patient'];
$prov = $_SESSION['doctor'];

// function to generate a new encounter ID/visit ID
function getNewID($conn) {
    $randomID = rand(100000, 999999);
    $checkID = mysqli_query($conn, "SELECT encounter_id FROM visit_details WHERE encounter_id = $randomID");
    if (mysqli_num_rows($checkID) > 0) {
        return getNewID($conn);
    } else {
        return $randomID;
    }
}

if(isset($_POST['submit'])) {
    // check if doctor was changed and update session
    if (!empty($_POST['newDoctorID'])) {
        $newProvID = $_POST['newDoctorID'];
        $findProv = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
        $findProv->bind_param("s", $newProvID); 
        $findProv->execute();
        $providerResult = $findProv->get_result();
        $findProv->close();

        if ($providerResult->num_rows > 0) {
            $prov = $providerResult->fetch_assoc();
            $_SESSION['doctor'] = $prov;
        } else {
            echo "<p style='color:red;font-size:120%;'><b>Provider not found</b></p>";
        }
    }

    // put form data into vars
    $date = $_POST['date'];
    $type = $_POST['visitType'];
    $complaint = $_POST['complaint'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $temp = $_POST['temp'];
    $sys = $_POST['sys'];
    $dia = $_POST['dia'];

    // store inputs in session
    $_SESSION['date'] = $date;
    $_SESSION['type'] = $type;
    $_SESSION['complaint'] = $complaint;
    $_SESSION['height'] = $height;
    $_SESSION['weight'] = $weight;
    $_SESSION['temp'] = $temp;
    $_SESSION['sys'] = $sys;
    $_SESSION['dia'] = $dia;

    // generate new encounter ID
    $newEID = getNewID($conn);
    $_SESSION['encounter_id'] = $newEID;

    // actual insertion into the database
    $insertVisit = "INSERT INTO visit_details (patient_id, doctor_id, encounter_id, date, visit_type, details, temperature, systolic, diastolic, height, weight) VALUES ('$pat[patient_id]', '$prov[doctor_id]', '$newEID', '$date', '$type', '$complaint', '$temp', $sys, $dia, $height, $weight)";
    if (!mysqli_query($conn, $insertVisit)) {
        echo "<p style='color:red;font-size:150%;'>Error: " . mysqli_error($conn) . "</p>";
    } else {
        echo "<p class='success-message'><b>Visit information submitted</b></p>";
        echo "<p style='font-size:120%;'>Were any diagnoses made or medications prescribed during this visit?</p>";
        echo '<a href="diagnosismedication.php"> <button class="response-button">Yes</button></a> ';
        echo '<a href="visitdetailsdone.php?reset=yes"> <button class="response-button">No</button></a>';

        
        
    }
}

// Close the database connection
mysqli_close($conn);

if(isset($_POST['exit_button'])) {
    session_destroy();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visit Details</title>
    <link rel="stylesheet" href="styleVD.css"> <!-- Linking the CSS file -->
    <h1 style="font-size:250%;">VitaLine</h1>
    <h2 style="font-size:120%;">Patient: <?php echo $pat['name']; ?> , Patient ID: <?php echo $pat['patient_id']; ?></h2>
    <p>Current Provider: <?php echo $prov['name'] . " (" . $prov['doctor_id'] . ")"; ?></p>
</head>
<body>
    <form method="post">
        <p>Change Doctor ID (optional): <input name="newDoctorID" type="text" pattern="[0-9]{5}" title="Enter a 5-digit ID"></p>
        <br>
        <p> Visit date: <input name="date" type="date" required></p>
        <p>
            <!-- dropdown menu for selecting visit type -->
            Visit type:  
            <select name="visitType" required>
            <option value="" selected disabled> </option>
            <option value="General examination of patient">Check-up or General Examination</option>
            <option value="Well child visit">Well Child visit</option>
            <option value="Encounter for problem">Visit for problem or condition</option>
            <option value="Follow-up encounter">Follow-up visit</option>
            <option value="Admission to surgical department">Admission to surgical department</option>
            <option value="Prenatal visit">Prenatal visit</option>
            <option value="Obstetric emergency hospital admission">Obstetric emergency hospital admission</option>
            <option value="Admission to skilled nursing facility">Admission to skilled nursing facility</option>
            <option value="Emergency room admission">Emergency room admission</option>
            <option value="Hospital admission">Hospital admission</option>
            <option value="Admission to hospice">Admission to hospice</option>
            <option value="Patient transfer to intensive care unit">Patient transfer to intensive care unit</option>
            <option value="Drug rehabilitation and detoxification">Drug rehabilitation and detoxification</option>
            <option value="Allergic disorder initial assessment">Allergic disorder initial assessment</option>
            <option value="Outpatient procedure">Outpatient procedure</option>
            <option value="Non-urgent orthopedic admission">Non-urgent orthopedic admission</option>
            <option value="Initial Psychiatric Interview with mental status evaluation">Initial Psychiatric Interview with mental status evaluation</option>
            </select>
        </p>
        <!-- chief complaint and other input fields -->
        <p> Chief complaint: <input name="complaint" type="text"></p>
        
        <p> Height (in): <input name="height" type="number" step=".1" required></p>
        <p> Weight (lbs): <input name="weight" type="number" step=".1" required></p>
        <p> Temperature (F): <input name="temp" type="number" step=".01" required></p>
        <p> Blood pressure:<br> Systolic: <input name="sys" type="number" required> Diastolic: <input name="dia" type="number" required> </p>
        
         <input name="submit" type="submit" style="font-size:120%;"> 
    </form>
    <!-- HTML form to handle the exit session action -->
    <a href="mainPage.php" class="exit-button">← Exit patient session and return to main page</a>

</body>
</html>
