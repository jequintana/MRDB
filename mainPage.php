<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Main Page</title> <!-- title of the webpage -->
    <link rel="stylesheet" href="styleMAIN.css"> <!-- link to css file -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- library for access to heart -->
</head>

<body>
    <header>
        <h1>VeraLine<i class="fas fa-heart"></i></h1>
    </header>

    <section class="link-section"> <!-- links -->
        <h2>New Entry</h2>
        <ul>
            <li><a href="patientCreation.php">Patient Creation</a></li>
            <li><a href="addvisit.php">Visit Creation</a></li>
            <li><a href="giveImmunization.php">Give Immunization</a></li>
        </ul>
    </section>

    <section class="link-section"> <!-- links -->
        <h2>Data Analysis</h2>
        <ul>
            <li><a href="patientQUERY.php">Patient Medication</a></li>
            <li><a href="medAnalysis.php">Prescriptions by Doctor</a></li>
        </ul>
    </section>

    <section class="link-section"> <!-- links -->
        <h2>Graphical Analysis</h2>
        <ul>
            <li><a href="genderVitals.php">Average Vitals by Gender</a></li>
            <li><a href="medAnalysisGraph.php">Average Doctor Prescriptions</a></li>
            <li><a href="vaccineByRace.php">Vaccines By Race/Ethnicity</a></li>
        </ul>
    </section>
</body>

</html>
