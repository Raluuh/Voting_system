<?php
session_start();
include "connection.php";

if(isset($_POST['login'])) {
    $student_id = mysqli_real_escape_string($con, $_POST['student_id']);
    $password = $_POST['password'];

    // Basic validation
    if(empty($student_id) || empty($password)) {
        $_SESSION['login_error'] = "Please enter both Student ID and Password";
        header("Location: login.php");
        exit();
    }

    // Get user from database
    $query = "SELECT voter_id, student_id, full_name, password, is_admin FROM voters WHERE student_id='$student_id'";
    $result = mysqli_query($con, $query);

    if(!$result || mysqli_num_rows($result) == 0) {
        $_SESSION['login_error'] = "Invalid Student ID or Password";
        header("Location: login.php");
        exit();
    }

    $user = mysqli_fetch_assoc($result);

    // Verify password
    if(password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['SESS_NAME'] = $user['student_id'];
        $_SESSION['SESS_FULLNAME'] = $user['full_name'];
        $_SESSION['SESS_VOTER_ID'] = $user['voter_id'];
        
        // Redirect based on user type
        if($user['is_admin']) {
            $_SESSION['SESS_ADMIN'] = true;
            header("Location: admin.php");
        } else {
            header("Location: voter.php");
        }
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid Student ID or Password";
        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION['login_error'] = "Invalid request";
    header("Location: login.php");
    exit();
}
?>