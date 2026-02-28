<!DOCTYPE html>
<html>
<head>
    <title>Vitals Graph</title>
    <!-- adds Chart.js libary -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- CSS style sheet -->
    <link rel="stylesheet" type="text/css" href="styleGV.css">
    
</head>
<body>
    <h1>VitaLine</h1>
    <br>
    <h2> Average Visit Measurements by Gender</h2>
    <br>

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

    // calculate the average visit vital signs/measurements for men 
    $queryMen = "SELECT 
        AVG(temperature) AS avg_temperature_men,
        AVG(systolic) AS avg_systolic_men,
        AVG(diastolic) AS avg_diastolic_men,
        AVG(height) AS avg_height_men,
        AVG(weight) AS avg_weight_men
    FROM visit_details
    WHERE patient_id IN (
        SELECT patient_id FROM patients WHERE gender = 'M'
    )";

    //  calculate the average visit vital signs /measurements for women (F)
    $queryWomen = "SELECT 
        AVG(temperature) AS avg_temperature_women,
        AVG(systolic) AS avg_systolic_women,
        AVG(diastolic) AS avg_diastolic_women,
        AVG(height) AS avg_height_women,
        AVG(weight) AS avg_weight_women
    FROM visit_details
    WHERE patient_id IN (
        SELECT patient_id FROM patients WHERE gender = 'F'
    )";
    
    //  query to get the total number of visits
    $queryTotalVisits = "SELECT COUNT(*) AS total_visits FROM visit_details";

    //  query to get the number of male visits
    //  inner query returns the set of patient ID's of those who are M
    //  outer query counts the visits where patient ID is also in set above (M)
    $queryMaleVisits = "SELECT COUNT(*) AS male_visits FROM visit_details
                        WHERE patient_id IN (
                            SELECT patient_id FROM patients WHERE gender = 'M'
                        )";

    //  query to get the number of female visits
    //  inner query returns the set of patient ID's of those who are F
    //  outer query counts the visits where patient ID is also in set above (F)
    $queryFemaleVisits = "SELECT COUNT(*) AS female_visits FROM visit_details
                          WHERE patient_id IN (
                              SELECT patient_id FROM patients WHERE gender = 'F'
                          )";

    //  carry out the queries and store them in variables 
    //  for easier use
    $resultMen = mysqli_query($conn, $queryMen);
    $resultWomen = mysqli_query($conn, $queryWomen);
    $resultTotalVisits = mysqli_query($conn, $queryTotalVisits);
    $resultMaleVisits = mysqli_query($conn, $queryMaleVisits);
    $resultFemaleVisits = mysqli_query($conn, $queryFemaleVisits);

    if ($resultMen && $resultWomen && $resultTotalVisits && $resultMaleVisits && $resultFemaleVisits) {
        
        $dataMen = mysqli_fetch_assoc($resultMen);
        $dataWomen = mysqli_fetch_assoc($resultWomen);
        $totalVisits = mysqli_fetch_assoc($resultTotalVisits);
        $maleVisits = mysqli_fetch_assoc($resultMaleVisits);
        $femaleVisits = mysqli_fetch_assoc($resultFemaleVisits);
        // close database connection
        mysqli_close($conn);

        // create the datasets for the table 
        $datasets = array(
            array(
                "label" => "Men",
                "backgroundColor" => "#FFD1DC", // Pastel pink
                "borderColor" => "#FFB6C1", 
                "data" => array(
                    $dataMen['avg_temperature_men'],
                    $dataMen['avg_systolic_men'],
                    $dataMen['avg_diastolic_men'],
                    $dataMen['avg_weight_men'],
                    $dataMen['avg_height_men']
                )
            ),
            array(
                "label" => "Women",
                "backgroundColor" => "#CDB7D5", // Pastel purple
                "borderColor" => "#BA55D3",
                "data" => array(
                    $dataWomen['avg_temperature_women'],
                    $dataWomen['avg_systolic_women'],
                    $dataWomen['avg_diastolic_women'],
                    $dataWomen['avg_weight_women'],
                    $dataWomen['avg_height_women']
                )
            )
        );

        // encode the data as JSON for JS
        $chartData = json_encode($datasets);
        // print the total number of visits
        echo "<p>Total Visits: " . $totalVisits['total_visits'] . "</p>";
        // print  the number of male and female visits
        echo "<p>Male Visits: " . $maleVisits['male_visits'] . "</p>";
        echo "<p>Female Visits: " . $femaleVisits['female_visits'] . "</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    ?>

    <?php
    //check to see if ChartData is set
    if (isset($chartData)) {
        echo '<canvas id="chart" width="100" height="50"></canvas>';
        echo '<script>';
        echo 'var chartData = ' . $chartData . ';';
        echo 'var ctx = document.getElementById("chart").getContext("2d");';
        echo 'var labels = ["Temperature", "Systolic", "Diastolic", "Height", "Weight"];';
    
        // create the grouped bar chart 
        echo 'var barChart = new Chart(ctx, {';
        echo 'type: "bar",';
        echo 'data: {';
        echo 'labels: labels,';
        echo 'datasets: chartData';
        echo '},';
        echo 'options: {';
        echo 'scales: {';
        echo 'yAxes: [{';
        echo 'ticks: {';
        echo 'beginAtZero: true'; //ensure y axis starts at 0
        echo '}';
        echo '}]';
        echo '}';
        echo '}';
        echo '});';
        echo '</script>';
    }
    ?>
</body>
<a href="mainPage.php" class="back-button"><button> ← back to main page</button></a>
</html>