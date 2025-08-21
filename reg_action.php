<?php
session_start();
include "connection.php";

// Initialize error message
$error = "";

if(isset($_POST['submit'])) {
    // Sanitize and validate inputs
    $student_id = mysqli_real_escape_string($con, $_POST['student_id']);
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);

    // Basic validation
    if(empty($student_id) || empty($full_name) || empty($email) || empty($password)) {
        $error = "<center><h4><font color='#FF0000'>All fields are required!</h4></center></font>";
        include('register.php');
        exit();
    }

    if($password !== $confirm_password) {
        $error = "<center><h4><font color='#FF0000'>Passwords do not match!</h4></center></font>";
        include('register.php');
        exit();
    }

    if(strlen($password) < 6) {
        $error = "<center><h4><font color='#FF0000'>Password must be at least 6 characters!</h4></center></font>";
        include('register.php');
        exit();
    }

    // Check if student ID already exists
    $check_id = mysqli_query($con, "SELECT student_id FROM voters WHERE student_id='$student_id'");
    if(mysqli_num_rows($check_id) > 0) {
        $error = "<center><h4><font color='#FF0000'>This student ID is already registered!</h4></center></font>";
        include('register.php');
        exit();
    }

    // Check if email already exists
    $check_email = mysqli_query($con, "SELECT email FROM voters WHERE email='$email'");
    if(mysqli_num_rows($check_email) > 0) {
        $error = "<center><h4><font color='#FF0000'>This email is already registered!</h4></center></font>";
        include('register.php');
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert into database
    $query = "INSERT INTO voters (student_id, full_name, email, password) 
              VALUES ('$student_id', '$full_name', '$email', '$hashed_password')";

    if(mysqli_query($con, $query)) {
        // Registration successful
        $_SESSION['registration_success'] = true;
        $_SESSION['registered_student_id'] = $student_id;
        header("Location: login.php");
        exit();
    } else {
        $error = "<center><h4><font color='#FF0000'>Registration failed: " . mysqli_error($con) . "</h4></center></font>";
        include('register.php');
        exit();
    }
} else {
    $error = "<center><h4><font color='#FF0000'>Invalid request method!</h4></center></font>";
    include('register.php');
    exit();
}
?>