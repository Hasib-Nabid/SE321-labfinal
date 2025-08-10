<?php

$host = "localhost";
$user = "root"; 
$pass = "";     
$dbname = "diu"; 

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("<div class='alert alert-danger text-center'>Connection failed: " . mysqli_connect_error() . "</div>");
}

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$password = $_POST['password'];

// Bootstrap CSS for alerts
echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';

if (empty($full_name) || empty($email) || empty($dob) || empty($password)) {
    echo "<div class='alert alert-danger text-center'>All fields are required.</div>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<div class='alert alert-danger text-center'>Invalid email format.</div>";
    exit;
}

if (strlen($password) < 6) {
    echo "<div class='alert alert-danger text-center'>Password must be at least 6 characters long.</div>";
    exit;
}

$sql = "INSERT INTO reg (full_name, email, dob, password) 
        VALUES ('$full_name', '$email', '$dob', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "<div class='alert alert-success text-center'>Registration Successful</div>";
} else {
    echo "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
}

mysqli_close($conn);
?>
