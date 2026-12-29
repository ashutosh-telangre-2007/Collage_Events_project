
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: frontend.html");
    exit();
}

// DATABASE CONNECTION

$host = "localhost";
$username = "root";
$password = "";
$database = "college_events";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

$conn->set_charset("utf8mb4");

// ACCEPT FORM DATA

$student_name = trim($_POST["student_name"]);
$email = trim($_POST["email"]);
$mobile = trim($_POST["mobile"]);
$college = trim($_POST["college"]);
$course = $_POST["course"];
$year = $_POST["year"];
$roll_number = trim($_POST["roll_number"]);
$event_name = $_POST["event_name"];

// INSERT DATA INTO DATABASE

$sql = "INSERT INTO registrations
        (student_name, email, mobile, college,
         course, year, roll_number, event_name)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssssss",
    $student_name,
    $email,
    $mobile,
    $college,
    $course,
    $year,
    $roll_number,
    $event_name
);

if ($stmt->execute()) {
    $registration_id = $conn->insert_id;
} else {
    exit("Registration failed. Please try again.");
}

$stmt->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="about-card" style="text-align:center; margin-top:50px;">

            <h1 style="color:#681b27;">
                Registration Successful!
            </h1>

            <p>Your event registration has been saved.</p>

            <p>
                Registration ID:
                <?php echo $registration_id; ?>
            </p>

            <p>
                Event:
                <?php echo htmlspecialchars($event_name); ?>
            </p>

            <br>

            <a href="frontend.html">
                <button class="main-btn">
                    Back to Home
                </button>
            </a>

        </div>

    </div>

</body>
</html>
