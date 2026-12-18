<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$address = trim($_POST["address"] ?? "");
$course = trim($_POST["course"] ?? "");

if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $phone === "" || $dob === "" || $gender === "" ||
    $address === "" || $course === "") {
    die("Please go back and enter all the required details correctly.");
}

$sql = "INSERT INTO students (fullname, email, phone, dob, gender, address, course)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Could not prepare the registration. Please check your database table.");
}

mysqli_stmt_bind_param($stmt, "sssssss",
    $name, $email, $phone, $dob, $gender, $address, $course
);

$success = mysqli_stmt_execute($stmt);
$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
<?php if ($success): ?>
    <h1>Registration Successful!</h1>
    <p class="intro">Your details have been submitted and saved.</p>
    <h3>Student Details</h3>
    <p><strong>Name:</strong> <?= safe($name) ?></p>
    <p><strong>Email:</strong> <?= safe($email) ?></p>
    <p><strong>Phone:</strong> <?= safe($phone) ?></p>
    <p><strong>Date of Birth:</strong> <?= safe($dob) ?></p>
    <p><strong>Gender:</strong> <?= safe($gender) ?></p>
    <p><strong>Address:</strong> <?= nl2br(safe($address)) ?></p>
    <p><strong>Course:</strong> <?= safe($course) ?></p>
    <a href="index.php">Back to Registration Form</a>
<?php else: ?>
    <h1>Registration Not Completed</h1>
    <p><?= safe($error) ?></p>
    <a href="index.php">Go back and try again</a>
<?php endif; ?>
</main>
</body>
</html>
