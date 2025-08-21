<?php
session_start();
include "auth.php"; // Checks if user is logged in
include "connection.php";

// Fetch President candidates
$presidents = mysqli_query($con, "SELECT * FROM candidates WHERE position = 'President'");
?>

<center><h2>VOTE FOR PRESIDENT</h2></center>

<div class="candidates">
    <?php while($candidate = mysqli_fetch_assoc($presidents)): ?>
        <div class="candidate-card">
            <img src="<?php echo $candidate['photo_url']; ?>" width="150" height="150">
            <h3><?php echo $candidate['full_name']; ?></h3>
            <p><?php echo $candidate['bio']; ?></p>
            <form action="submit_vote.php" method="post">
                <input type="hidden" name="candidate_id" value="<?php echo $candidate['candidate_id']; ?>">
                <input type="hidden" name="position" value="President">
                <button type="submit">VOTE</button>
            </form>
        </div>
    <?php endwhile; ?>
</div>