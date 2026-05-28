<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>learning-php</title>

    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<h1>FAVOURITE STUDENT LIST</h1>

<!-- FORM INPUT -->
<form action="" method="post">

    <label>Fullname:</label>
    <input type="text" placeholder="Enter Fullname" name="Fullname">

    <label>Age:</label>
    <input type="number" placeholder="Age" name="Age">

    <label>Favourite Course:</label>
    <input type="text" placeholder="favouritecourse" name="favouritecourse">

    <label>Marks Scored:</label>
    <input type="number" placeholder="marks scored" name="marksscored">

    <button type="submit">submit</button>

</form>

<?php

echo "Hello students<br>";

//declaring variables
$Fullname = "Jayden magufuli";
$favouritecourse = "web development";
$Age = 24;
$marksscored = 80;

echo $Fullname . "<br>";
echo $favouritecourse . "<br>";
echo $Age . "<br>";
echo $marksscored . "<br>";

// handling form submission safely
if (isset($_POST["Fullname"])) {

    $Fullname = $_POST["Fullname"];

    // IF statement for name check
    if ($Fullname == "Jayden Migori") {
        echo "Welcome Jayden Migori<br>";
    } else {
        echo "Unknown user<br>";
    }

    echo "You entered: " . $Fullname."<br>";
}

// Age declaration
if (isset($_POST["Age"])) {

    $age = $_POST["Age"];

    if ($age >= 24) {
        echo "You are " . $age . " years old. You are 24 years old";
    } else {
        echo "You are " . $age . " years old. You are a minor" ."<br>";
    }
}
// favourite course
$favourite_course = "Website Development";
echo "My favourite course is " . $favourite_course . "<br>";

// marks grading
if(isset($_POST["marksscored"])){
    $marksscored = $_POST["marksscored"];
    if ($marksscored >= 70 && $marksscored <= 100) {echo "Grade A"."<br>";
    } 
    elseif ($marksscored >= 60) {
    echo "Grade B";
    } 
    elseif ($marksscored >= 50) {
    echo "Grade C";
    } 
    elseif ($marksscored >= 40) {
    echo "Grade D";
    } 
    else {
    echo "SUPP";
    }
}
// displaying for loop

for ($i = 1; $i <= 10; $i++) {
    echo $i . "<br>";
}
// display for each loop

$students = [
    "James Mokaya",
    "Hillary Pius",
    "Mbavu Destroyer",
    "Karen",
    "Tbag",
    "Michael",
    "John",
    "James",
    "Cliff",
    "Mercy"
];

$number = 1;

foreach ($students as $student) {

    echo $number . ". " . $student . "<br>";

    $number++;
}


?>

</body>
</html>