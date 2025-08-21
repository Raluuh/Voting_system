<?php
if(!isset($_SESSION)) { 
    session_start();
}
include "../auth.php";
include "../header_voter.php";
include "../connection.php";

// Get voter information
$username = $_SESSION['SESS_NAME'];
$query = "SELECT v.*, 
          (SELECT fullname FROM languages WHERE lan_id = 
              (SELECT voted FROM voters WHERE username = '$username')) as voted_for
          FROM voters v WHERE username = '$username'";
$result = mysqli_query($con, $query);
$voter = mysqli_fetch_assoc($result);

// Get election results
$results = mysqli_query($con, "SELECT * FROM languages ORDER BY votecount DESC");
?>

<center><h2>Voter Profile</h2></center>

<div style="margin: 20px; padding: 15px; border: 1px solid #ddd; width: 80%; margin-left: auto; margin-right: auto;">
    <h3>Your Information</h3>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($voter['username']); ?></p>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($voter['firstname'] . ' ' . $voter['lastname']); ?></p>
    
    <h3>Your Voting Status</h3>
    <?php if (!empty($voter['voted_for'])): ?>
        <p>You voted for: <strong><?php echo htmlspecialchars($voter['voted_for']); ?></strong></p>
        <p style="color: green;">Thank you for voting!</p>
    <?php else: ?>
        <p style="color: red;">You have not voted yet.</p>
        <a href="voter.php" style="background: #0066CC; color: white; padding: 5px 10px; text-decoration: none;">Vote Now</a>
    <?php endif; ?>
</div>

<center><h3>Current Election Results</h3></center>
<table border="1" style="width: 80%; margin: 0 auto; border-collapse: collapse;">
    <tr bgcolor="#FF6600">
        <th>Candidate</th>
        <th>Position</th>
        <th>Votes</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($results)): ?>
    <tr bgcolor="#BBBEFF" <?php echo ($row['fullname'] == $voter['voted_for']) ? 'style="border: 2px solid green;"' : ''; ?>>
        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
        <td><?php echo htmlspecialchars($row['about']); ?></td>
        <td><?php echo $row['votecount']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<br><br>
<?php include "../footer.php"; ?>