<?php
session_start();
include "auth.php";
include "header_voter.php";
include "connection.php";

// Check if user voted for president first
if (!isset($_SESSION['president_voted'])) {
    header("Location: voter.php");
    exit();
}

// Check if already voted for VP
$check_vp = mysqli_query($con, "SELECT vp_status FROM voters WHERE username='".$_SESSION['SESS_NAME']."'");
$vp_row = mysqli_fetch_assoc($check_vp);

if ($vp_row['vp_status'] == 'VOTED') {
    header("Location: profile.php");
    exit();
}
?>

<center><h3>Vote for Vice President</h3></center>
<?php global $msg; echo $msg; ?>
<?php global $error; echo $error; ?>

<form action="submit_vp_vote.php" name="vote" method="post" id="myform">
    <center><font size='6'>
    Select Vice President Candidate:<BR>
    <input type="radio" name="vp_candidate" value="REGINA ADRIANO"> REGINA ADRIANO<BR>
    <input type="radio" name="vp_candidate" value="MWAJUMA MOHAMMED"> MWAJUMA MOHAMMED<BR>
    <input type="radio" name="vp_candidate" value="LUSTICA KOMBA"> LUSTICA KOMBA<BR>
    </font></center><br>
    <center><input type="submit" value="Submit Vote" name="submit" style="height:30px; width:100px" /></center>
</form>

<?php include "../footer.php"; ?>