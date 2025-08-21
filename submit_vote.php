<?php
session_start();
include "connection.php";

// Check if user is logged in
if (!isset($_SESSION['SESS_NAME'])) {
    header("Location: login.php");
    exit();
}

// Check if form was submitted
if (!isset($_POST['submit'])) {
    $error = "<center><h4><font color='#FF0000'>Invalid request!</h4></center></font>";
    header("Location: voter.php");
    exit();
}

// Validate selection
if (empty($_POST['lan'])) {
    $error = "<center><h4><font color='#FF0000'>Please select a candidate!</h4></center></font>";
    include "voter.php";
    exit();
}

$selected_candidate = mysqli_real_escape_string($con, $_POST['lan']);
$username = $_SESSION['SESS_NAME'];

// Check if user has already voted for president
$check_vote = mysqli_query($con, "SELECT status FROM voters WHERE username='$username'");
$row = mysqli_fetch_assoc($check_vote);

if ($row['status'] == 'VOTED') {
    $msg = "<center><h4><font color='#FF0000'>You have already voted!</h4></center></font>";
    include 'voter.php';
    exit();
}

// Process the vote
mysqli_begin_transaction($con);

try {
    // 1. Update candidate vote count
    $update_candidate = "UPDATE languages SET votecount = votecount + 1 WHERE fullname = '$selected_candidate'";
    if (!mysqli_query($con, $update_candidate)) {
        throw new Exception("Failed to update candidate votes");
    }

    // 2. Mark voter as voted
    $update_voter = "UPDATE voters SET status='VOTED', voted='$selected_candidate' WHERE username='$username'";
    if (!mysqli_query($con, $update_voter)) {
        throw new Exception("Failed to update voter record");
    }

    // Commit transaction
    mysqli_commit($con);

    // Set success message and redirect to VP voting
    $_SESSION['president_voted'] = true;
    $_SESSION['msg'] = "<center><h4><font color='green'>Your presidential vote has been recorded! Please now vote for Vice President.</h4></center></font>";
    header("Location: vote_vicepresident.php");
    exit();

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($con);
    $error = "<center><h4><font color='#FF0000'>Error: " . $e->getMessage() . "</h4></center></font>";
    include "voter.php";
    exit();
}
?>