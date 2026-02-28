<!-- Electronic medical records database project -->
<!-- Abby Hawken                         CS:4400 -->


<!DOCTYPE html>
<html>
<head>
<title>ELECTRONIC MEDICAL RECORDS</title>
<header>
    <h1 style="font-size:200%;">VitaLine</h1>
</header>
</head>
<link rel="stylesheet" href="styleAV.css">
<!-- form inputs -->
<body>
<body>
  <form method="post">
    <br>
    <div class="container">
      <!-- container for Patient ID -->
      <div class="input-container">
        <label for="patID">Patient ID:</label>
        
        <input name="patID" type="text" required minlength="6" maxlength="6" pattern="[0-9]{6}" placeholder="Enter six-digit ID">
      </div>

      <!-- container for Provider ID -->
      <div class="input-container">
        <label for="provID">Provider ID:</label>
        <input name="provID" type="text" required minlength="5" maxlength="5" pattern="[0-9]{5}" placeholder="Enter five-digit ID">
      </div>
<br>
      <!-- Submit Button -->
      <div class="input-container">
        <input name="submit" type="submit" style="font-size: 100%;" value="Submit">
      </div>
    </div>
  </form>
  <br>
  <div class="back-button-container">
    <a href="mainPage.php"><button class="back-button"> ← Exit to Main Page</button></a>
  </div>
</body>

</html>

<?php 

// start session to save inputs/values to use in next pages
session_start();

if(isset($_SESSION['diagnosisDesc'])) {
  unset($_SESSION['diagnosisDesc']);
}
if(isset($_SESSION['medicationDesc'])) {
  unset($_SESSION['medicationDesc']);
}
if(isset($_SESSION['medicationCode'])) {
  unset($_SESSION['medicationCode']);
}
if(isset($_SESSION['medicationReas'])) {
  unset($_SESSION['medicationReas']);
}

$servername = "localhost";
$user = "root";
$pass = ""; 
$database = "MR";

if(isset($_POST['submit']))
{
  // if pressed submit, connect to database
  $conn = mysqli_connect($servername, $user, $pass, $database);           
  if($conn->connect_error)
  {
    // error message if error
    die("Connection failed: " . $conn->connect_error);       
  }

  // get user inputs from form
  $patID = $_POST['patID'];
  $provID = $_POST['provID'];

  // find patient and provider in database
  $findPat = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
  $findPat->bind_param("s", $patID); 
  $findPat->execute();
  $patient = $findPat->get_result();
  $findPat->close();

  $findProv = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
  $findProv->bind_param("s", $provID); 
  $findProv->execute();
  $provider = $findProv->get_result();
  $findProv->close();

  // if found, display name of patient and provider for user to confirm
  if ($patient->num_rows > 0 && $provider->num_rows > 0)
    {
      $patientInfo = $patient->fetch_assoc();
      $providerInfo = $provider->fetch_assoc();
      echo '<br>';
      echo "<p class='center-message'> <b>Patient:</b> $patientInfo[name] </p>";
      echo "<p class='center-message'> <b>Provider:</b> $providerInfo[name] </p>";
      
      echo '<br>';
      echo "<p class='center-message';font-size:120%;'> Press 'Continue' if the patient and provider are correct </p>";
      echo "<div class='back-button-container'>";
      echo '<a href="visitdetails.php"><button class="back-button" style="font-size:120%;">Continue</button></a>';
      echo "</div>";
      // store patient and provider full info
      $_SESSION['patient'] = $patientInfo;
      $_SESSION['doctor'] = $providerInfo;
      mysqli_close($conn);
    }

  // if not found, display message
  else {
    if (!$patient->num_rows > 0)
    {
      echo "<p class='center-message' ;font-size:120%;'><b>Patient not found</b></p>";
    }
    if (!$provider->num_rows > 0)
    {
      echo "<p class='center-message';font-size:120%;'><b>Provider not found</b></p>";
    }
    mysqli_close($conn);
  }
}

?>