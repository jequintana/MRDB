<!DOCTYPE html>
<html>
<head>
    <title>ELECTRONIC MEDICAL RECORDS</title>
    <!--  add CSS stylesheet -->
    <link rel="stylesheet" type="text/css" href="styleVRE.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chartContainer {
            width: 400px;
            height: 400px;
            margin: auto;
        }
    </style>
</head>
<body>

    <?php
    $servername = "localhost";
    $user = "root";
    $pass = "";
    $database = "MR";

    // connect to the database
    $conn = mysqli_connect($servername, $user, $pass, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // get total number of patients in the patients table
    $numPts = "SELECT COUNT(*) FROM patients";
    $numPtsResult = mysqli_query($conn, $numPts);
    $row = mysqli_fetch_assoc($numPtsResult);
    $totalPatients = $row['COUNT(*)'];

    // get the number of people vaccinated by at least one vaccine
    $numVaccinated = "SELECT COUNT(DISTINCT patient_id) FROM immunizations";
    $numVaccinatedResult = mysqli_query($conn, $numVaccinated);
    $row = mysqli_fetch_assoc($numVaccinatedResult);
    $totalVaccinated = $row['COUNT(DISTINCT patient_id)'];

    echo '<h1>VitaLine</h1>';
    echo  '<br>';
    echo '<p>Total Patients in the system: ' . $totalPatients . '</p>';
    echo '<p>Total Patients vaccinated by at least one vaccine: ' . $totalVaccinated . '</p><br>';
    echo '<br>';
    // Define an array of races and ethnicities
    $races = ['Black', 'Asian', 'Native', 'Other', 'Hawaiian', 'White'];
    $ethnicities = ['NonHispanic', 'Hispanic', 'Other'];

    // arrays to set counts for race and ethnicity breakdowns
    $raceCounts = array();
    $ethnicityCounts = array();

    // query to  calculate the breakdown of races for patients who received vaccines
    foreach ($races as $race) {
        $query = $conn->prepare("SELECT COUNT(DISTINCT p.patient_id) 
                                 FROM immunizations i 
                                 INNER JOIN patients p ON i.patient_id = p.patient_id 
                                 WHERE LOWER(p.race) = LOWER(?)");
        $query->bind_param("s", $race);
        $query->execute();
        $result = $query->get_result()->fetch_row();
        $immunizedCount = $result[0];
        $query->close();

        $raceCounts[$race] = $immunizedCount;
    }
    
    //query to calculate the breakdown of ethnicities for patients who received vaccines 
    foreach ($ethnicities as $ethnicity) {
        $query = $conn->prepare("SELECT COUNT(DISTINCT p.patient_id) 
                                 FROM immunizations i 
                                 INNER JOIN patients p ON i.patient_id = p.patient_id 
                                 WHERE LOWER(p.ethnicity) = LOWER(?)");
        $query->bind_param("s", $ethnicity);
        $query->execute();
        $result = $query->get_result()->fetch_row();
        $immunizedCount = $result[0];
        $query->close();

        $ethnicityCounts[$ethnicity] = $immunizedCount;
    }

    mysqli_close($conn);
    ?>
    <!-- create a container for the race chart -->
    <div class="chartContainer">
        <canvas id="raceChart"></canvas>
    </div>

    <!-- create a container for the ethnicity chart -->
    <div class="chartContainer">
        <canvas id="ethnicityChart"></canvas>
    </div>

    <script>
    // variables needed for chart data   
    var raceData = <?php echo json_encode($raceCounts); ?>;
    var ethnicityData = <?php echo json_encode($ethnicityCounts); ?>;

    //find html elements with respective ID's, and get a 2D rendering
    var raceCtx = document.getElementById('raceChart').getContext('2d');
    var ethnicityCtx = document.getElementById('ethnicityChart').getContext('2d');

     // create the race breakdown pie chart
    var raceChart = new Chart(raceCtx, {
        type: 'pie',
        data: {
            labels: Object.keys(raceData),
            datasets: [{
                data: Object.values(raceData),
                backgroundColor: [
                    '#FEA3C3', 
                    '#FDE3A7', 
                    '#7CD1F1',
                    '#B4F79F', 
                    '#E8BCEC', 
                    '#FFB3B3'  
                ],
                borderColor: [
                    '#FD6A9E', 
                    '#FDCB5F', 
                    '#5BC0EB', 
                    '#9CEC5B', 
                    '#DDA2DF', 
                    '#FF8C8C'  
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: false, // won't resize
            title: {
                display: true,
                text: 'Race Breakdown for Vaccinated Patients'
            }
        }
    });
     // create the ethnicity breakdown pie chart
    var ethnicityChart = new Chart(ethnicityCtx, {
        type: 'pie',
        data: {
            labels: Object.keys(ethnicityData),
            datasets: [{
                data: Object.values(ethnicityData),
                backgroundColor: [
                    '#FEA3C3', 
                    '#7CD1F1', 
                    '#FDE3A7'  
                ],
                borderColor: [
                    '#FD6A9E', 
                    '#5BC0EB', 
                    '#FDCB5F'  
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: true,
            title: {
                display: true,
                text: 'Ethnicity Breakdown for Vaccinated Patients'
            }
        }
    });
    </script>
    <a href="mainPage.php"><button>Go to Main Page</button></a>
</body>
</html>
