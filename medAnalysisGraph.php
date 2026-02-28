<!DOCTYPE html>
<html>
<head>
    <title>ELECTRONIC MEDICAL RECORDS</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="styleMAG.css"> <!-- link to css file -->
</head>
<body>

    <h1>VitaLine</h1>
    <h2>Medication Analysis</h2>
    <p>Displaying the top 10 doctors who prescribe the most medication.</p>

    <?php
    $dbname = "MR";
    $servername = "localhost";
    $username = "root";
    $password = "";

    // make connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // get the top 10 prescribers
    $sqlTop10 = "SELECT vd.doctor_id, COUNT(*) AS prescription_count
                 FROM medications m
                 JOIN visit_details vd ON m.encounter_id = vd.encounter_id
                 GROUP BY vd.doctor_id
                 ORDER BY prescription_count DESC
                 LIMIT 10"; 

    // get the total prescriptions by all doctors
    $sqlTotal = "SELECT COUNT(*) AS total_prescription_count
                 FROM medications m
                 JOIN visit_details vd ON m.encounter_id = vd.encounter_id";

    // Execute the queries
    $resultTop10 = $conn->query($sqlTop10);
    $resultTotal = $conn->query($sqlTotal);

    if (!$resultTop10 || !$resultTotal) {
        die("Error in SQL query: " . $conn->error);
    }

    $totalPrescriptions = $resultTotal->fetch_assoc()['total_prescription_count'];
    $chartData = array();
    $top10Total = 0;

    // Process top 10 prescribers, getting the total count for those 10 and all in all
    while ($row = $resultTop10->fetch_assoc()) {
        $doctorID = $row['doctor_id'];
        $prescriptionCount = $row['prescription_count'];
        $top10Total += $prescriptionCount;

        // use an array for each of the 10 doctors
        $doctorData = array(
            "label" => "Doctor $doctorID",
            "data" => $prescriptionCount
        );
        $chartData[] = $doctorData;
    }

    // add "Other" category
    $otherPrescriptions = $totalPrescriptions - $top10Total;
    if ($otherPrescriptions > 0) {
        $chartData[] = array(
            "label" => "Other Doctors",
            "data" => $otherPrescriptions
        );
    }
    // encode data as JSON for JavaScript
    $chartData = json_encode($chartData);
    // close the database connection
    $conn->close();
    ?>


    <?php if (!empty($chartData)): ?>
        <div class="chart-container">
            <canvas id="chart" ></canvas>
        </div>
        <!-- javaScript for Chart.js -->
        <script>
            var chartData = JSON.parse('<?php echo $chartData; ?>');
            var ctx = document.getElementById("chart").getContext("2d");
            var pieChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: chartData.map(function(item) { return item.label; }),
                    datasets: [{
                        data: chartData.map(function(item) { return item.data; }),
                        backgroundColor: ['#FFC3A0','#B0E57C','#A49ECE','#FF677D',  '#71A9F7', '#C2E9FB', '#7BDCB5', '#FF83A8','#A8DADC', '#FFE1A8',   '#fff0f3' ]
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: 'Medication Prescription Breakdown'
                    },
                    legend: {
                        display: true,
                        position: 'right'
                    }
                }
            });
        </script>
    <?php else: ?>
        <p>No data to display.</p>
    <?php endif; ?>
<br>
<br>
    <a href="mainPage.php"><button> ← back to main page </button></a>
</body>

</html>
