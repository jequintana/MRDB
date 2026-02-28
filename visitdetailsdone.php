<!DOCTYPE html>
<html>
<head>
    <title>Summary</title>
    <link rel="stylesheet" href="styleVDD.css"> <!-- Linking the CSS file -->
    <header>
        <h1 style="font-size:200%;">VitaLine</h1>
        <h2 style="font-size:200%;">Visit summary:</h2>
        
    </header>
</head>
<body>

<?php 
session_start();

$servername = "localhost";
$user = "root";
$pass = ""; 
$database = "MR";


if (isset($_GET['reset']) && $_GET['reset'] == 'yes') {
    // reset session variables so we can forget the medication info
    $_SESSION["diagCount"] = 0;
    $_SESSION["medCount"] = 0;
    $_SESSION["diagnosisDesc"] = array();
    $_SESSION["medicationDesc"] = array();
    $_SESSION["medicationCode"] = array();
}

// check and reset the session variables if "Add another visit" is clicked
if (isset($_POST['resetVisit'])) {
    // Reset specific session variables
    $diagCount =  0;
    $medCount = 0;
    $diagnosisDesc =  array();
    $medicationDesc =  array();
    $medicationCode = array();
    // Redirect back to the current page or any other desired page
    header('Location: visitdetails.php');
    exit;
}

// get stored values 
$pat = $_SESSION['patient'];
$prov = $_SESSION['doctor'];
$id = $_SESSION['encounter_id'];
$date = $_SESSION['date'];
$type = $_SESSION['type'];
$complaint = $_SESSION['complaint'];
$height = $_SESSION['height'];
$weight = $_SESSION['weight'];
$temp = $_SESSION['temp'];
$sys = $_SESSION['sys'];
$dia = $_SESSION['dia'];

// new diagnoses and medications may be null
$diagnoses = isset($_SESSION['diagnosisDesc']) ? $_SESSION['diagnosisDesc'] : null;
$medDesc = isset($_SESSION['medicationDesc']) ? $_SESSION['medicationDesc'] : null;
$medCode = isset($_SESSION['medicationCode']) ? $_SESSION['medicationCode'] : null;
$medReas = isset($_SESSION['medicationReas']) ? $_SESSION['medicationReas'] : null;

// display details for the visit added
echo "<div class='container'>";
echo "<p>Patient: $pat[name] ($pat[patient_id])<br>     
      Provider: $prov[name] ($prov[doctor_id])</p>
      <p>Visit ID: $id <br>
      Visit Type: $type <br>
      Visit Date: $date <br>
      Chief complaint: " . ($complaint ? $complaint : 'N/A') . "</p>
      <p><b>Vitals/measurements: </b><br>
      Height (in.): $height<br>
      Weight (lbs.): $weight<br>
      Temperature (degrees F): $temp<br>
      Blood pressure (mm/Hg): $sys / $dia</p>
      <p><b>New diagnoses:</b> " . (!empty($diagnoses) ? implode(", ", $diagnoses) : 'None') . "</p>
      <p><b>New medications:</b> " . (!empty($medDesc) ? implode(", ", $medDesc) : 'None') . "</p>";
  echo "</div>";
// check if the exit button has been clicked, destroy session info
if(isset($_POST['exit_button'])) {
    session_destroy();
}
?>
<br>
<form method="post" action="visitdetails.php">
    <input type="submit" name="resetVisit" value="Add Another Visit" class="custom-button" />
</form>

<!-- HTML Form to handle the exit session action -->
<form action="mainPage.php" method="POST">
    <button type="submit" name="exit_button" class="custom-button"> ← exit patient session and return to main page</button>
</form>




</body>
</html>
