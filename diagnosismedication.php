<?php
session_start();

// Get stored patient
$pat = $_SESSION['patient'];
$eid = $_SESSION['encounter_id'];

// Initialize counters/arrays for processing inputs
$diagCount = isset($_SESSION["diagCount"]) ? $_SESSION["diagCount"] : 0;
$medCount = isset($_SESSION["medCount"]) ? $_SESSION["medCount"] : 0;
$diagnosisDesc = isset($_SESSION["diagnosisDesc"]) ? $_SESSION["diagnosisDesc"] : array();
$medicationDesc = isset($_SESSION["medicationDesc"]) ? $_SESSION["medicationDesc"] : array();
$medicationCode = isset($_SESSION["medicationCode"]) ? $_SESSION["medicationCode"] : array();

$servername = "localhost";
$user = "root";
$pass = "";
$database = "MR";

// Connect to the database
$conn = mysqli_connect($servername, $user, $pass, $database);
if ($conn->connect_error) {
    // Error message if connection fails
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['addDiagnosis'])) {
        $_SESSION["diagCount"]++;
    }
    if (isset($_POST['addMedication'])) {
        $_SESSION["medCount"]++;
    }

    // Store inputs
    if (isset($_POST['diagnosisDesc'])) {
        $_SESSION["diagnosisDesc"] = $_POST['diagnosisDesc'];
    }
    if (isset($_POST['medicationDesc'])) {
        $_SESSION["medicationDesc"] = $_POST['medicationDesc'];
        $_SESSION["medicationCode"] = $_POST['medicationCode'];
    }

    // Check if the "Remove All Fields" button is clicked
    if (isset($_POST['removeAll'])) {
        // Clear all diagnosis fields
        $_SESSION["diagnosisDesc"] = array();
        $_SESSION["diagCount"] = 0;

        // Clear all medication fields
        $_SESSION["medicationDesc"] = array();
        $_SESSION["medicationCode"] = array();
        $_SESSION["medCount"] = 0;
    }

    if (isset($_POST['submit'])) {
        $diagnosisInsertSuccess = true;
        $medicationInsertSuccess = true;

        // Check for duplicate medication codes
        $medicationCodes = isset($_SESSION["medicationCode"]) ? $_SESSION["medicationCode"] : array();
        $uniqueCodes = array_unique($medicationCodes);

        if (count($medicationCodes) !== count($uniqueCodes)) {
            echo '<span class="error-message">Error: Duplicate medication codes found.</span>';
        } else {
            // Check if diagnoses are provided and insert if not empty
            if (isset($_SESSION["diagnosisDesc"]) && !empty($_SESSION["diagnosisDesc"])) {
                // Concatenate diagnoses into a single string
                $diagnoses = implode(", ", $_SESSION["diagnosisDesc"]);

                // Insert diagnoses into the database
                $stmt = $conn->prepare("INSERT INTO diagnosis (patient_id, encounter_id, diagnosis_description) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $pat['patient_id'], $eid, $diagnoses);
                $diagnosisInsertSuccess = $stmt->execute();
                $stmt->close();
            } else {
                // Reset diagnosis-related variables to null or 0
                $_SESSION["diagnosisDesc"] = null;
                $_SESSION["diagCount"] = 0;
            }

            // Check if medications are provided and insert if not empty
            if (isset($_SESSION["medicationDesc"]) && !empty($_SESSION["medicationDesc"])) {
                foreach ($_SESSION["medicationDesc"] as $key => $desc) {
                    $code = $_SESSION["medicationCode"][$key];
                    if (!empty($desc)) {
                        $stmt = $conn->prepare("INSERT INTO medications (patient_id, encounter_id, medical_code, dosage_description) VALUES (?, ?, ?, ?)");
                        $stmt->bind_param("ssss", $pat['patient_id'], $eid, $code, $desc);
                        $medicationInsertSuccess &= $stmt->execute();
                        $stmt->close();
                    }
                }
            } else {
                // Reset medication-related variables to null or 0
                $_SESSION["medicationDesc"] = null;
                $_SESSION["medicationCode"] = null;
                $_SESSION["medCount"] = 0;
            }

            // Check if either diagnosis or medication insertion was successful
            if ($diagnosisInsertSuccess && $medicationInsertSuccess) {
                echo "Insertion successful.";
                // Redirect to visitdetailsdone.php
                header("Location: visitdetailsdone.php");
                exit();
            } else {
                echo "Error: Insertion failed.";

                if (!$diagnosisInsertSuccess) {
                    // Reset diagnosis-related variables
                    $_SESSION["diagnosisDesc"] = null;
                    $_SESSION["diagCount"] = 0;
                }

                if (!$medicationInsertSuccess) {
                    // Reset medication-related variables
                    $_SESSION["medicationDesc"] = null;
                    $_SESSION["medicationCode"] = null;
                    $_SESSION["medCount"] = 0;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ELECTRONIC MEDICAL RECORDS</title>
    <!-- some formatting stuff -->
    <style>
        .container {
            display: flex;
            justify-content: space-between;
        }
        .diagnosis, .medication {
            flex: 1;
        }
    </style>
</head>
<body>
    <!-- form inputs -->
    <link rel="stylesheet" type="text/css" href="styleDM.css">
    <h1 style="font-size:200%;">VitaLine</h1>
    <h2 style="font-size:200%;">Add diagnosis or medication</h1>
    <h2 style="font-size:120%;">Patient: <?php echo $pat['name'] . ' ' . $pat['patient_id']; ?> </h2>
    <form method="post" action="diagnosismedication.php">
    
    <button type="submit" name="removeAll" class="centered-button">Clear All Fields</button> <br>
    <br>
        <div class="container">
            <div class="diagnosis">
                <?php
                // Diagnosis form loop
                for ($i = 0; $i < $_SESSION["diagCount"]; $i++) {
                    if ($i == 0) {
                        // show entry directions only for first entry
                        echo '<p> Enter the diagnosis name/description (such as "Acute bronchitis" or "Laceration - injury") </p>';
                    }
                    $diagnosisValue = isset($_SESSION["diagnosisDesc"][$i]) ? $_SESSION["diagnosisDesc"][$i] : '';
                    echo '<p>Description: <input type="text" name="diagnosisDesc[]" value="' . $diagnosisValue . '"></p>';
                }
                ?>
                <!-- Button to add a new diagnosis field -->
                <input type="submit" name="addDiagnosis" class="button" value="Add Diagnosis" />

            </div>
            <div class="medication">
                <?php
                // Medication form loop
                for ($j = 0; $j < $_SESSION["medCount"]; $j++) {
                    if ($j == 0) {
                        // show entry directions only for first entry
                        echo '<p> Enter the medication description as the name, dosage, and route of administration (such as "Acetaminophen 325 MG Oral Tablet") </p>';
                    }
                    $medicationDescValue = isset($_SESSION["medicationDesc"][$j]) ? $_SESSION["medicationDesc"][$j] : '';
                    $medicationCodeValue = isset($_SESSION["medicationCode"][$j]) ? $_SESSION["medicationCode"][$j] : '';
                    echo '<p>Description: <input type="text" name="medicationDesc[]" value="' . $medicationDescValue . '"></p>';
                    echo '<p>Code: <input type="text" name="medicationCode[]" placeholder=" 10 Digits required" value="' . $medicationCodeValue . '" minlength="10" maxlength="10" pattern="[0-9]{10}"></p>';
                }
                ?>
                <!-- Button to add a new medication field -->
                <input type="submit" name="addMedication" class="button" value="Add Medication" />

            </div>
        </div>
        <!-- Get counts of inputs -->
        <input type="hidden" name="diagCount" value="<?php echo $_SESSION["diagCount"]; ?>" />
        <input type="hidden" name="medCount" value="<?php echo $_SESSION["medCount"]; ?>" />
        <!-- Submit the last inputs -->
        <br>
        <input type="submit" name="submit" class="button" value="Submit Diagnoses and Medications"/>
        <a href="visitdetailsdone.php?reset=yes" class="button">Skip and Go to Visit Detail Summary</a>

        
    </form>
</body>
</html>
