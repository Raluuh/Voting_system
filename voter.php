<?php
if(!isset($_SESSION)) { 
    session_start();
}
include "auth.php";
include "header_voter.php"; 
include "connection.php";

// Check voting status
$voter_query = mysqli_query($con, "SELECT has_voted_president, has_voted_vice_president FROM voters WHERE username='".$_SESSION['SESS_NAME']."'");
$voter_status = mysqli_fetch_assoc($voter_query);
?>

<div class="dashboard">
    <div class="welcome-card card mb-4">
        <div class="card-body text-center">
            <h2 class="card-title">Welcome, <?php echo htmlspecialchars($_SESSION['SESS_FULLNAME']); ?></h2>
            <p class="card-text">Cast your vote for student leadership positions</p>
        </div>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if(!$voter_status['has_voted_president']): ?>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h3>Vote for President</h3>
            </div>
            <div class="card-body">
                <form action="submit_vote.php" method="post">
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <?php
                        $presidents = mysqli_query($con, "SELECT * FROM candidates WHERE position='President'");
                        while($candidate = mysqli_fetch_assoc($presidents)): ?>
                            <div class="col">
                                <div class="card h-100">
                                    <img src="candidates/<?php echo $candidate['photo']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($candidate['full_name']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($candidate['full_name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($candidate['bio']); ?></p>
                                    </div>
                                    <div class="card-footer text-center">
                                        <input class="form-check-input" type="radio" name="candidate_id" id="candidate<?php echo $candidate['candidate_id']; ?>" value="<?php echo $candidate['candidate_id']; ?>" required>
                                        <label class="form-check-label" for="candidate<?php echo $candidate['candidate_id']; ?>">Select</label>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <input type="hidden" name="position" value="President">
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Vote</button>
                    </div>
                </form>
            </div>
        </div>
    
    <?php elseif(!$voter_status['has_voted_vice_president']): ?>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h3>Vote for Vice President</h3>
            </div>
            <div class="card-body">
                <form action="submit_vote.php" method="post">
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <?php
                        $vps = mysqli_query($con, "SELECT * FROM candidates WHERE position='Vice President'");
                        while($candidate = mysqli_fetch_assoc($vps)): ?>
                            <div class="col">
                                <div class="card h-100">
                                    <img src="candidates/<?php echo $candidate['photo']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($candidate['full_name']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($candidate['full_name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($candidate['bio']); ?></p>
                                    </div>
                                    <div class="card-footer text-center">
                                        <input class="form-check-input" type="radio" name="candidate_id" id="candidate<?php echo $candidate['candidate_id']; ?>" value="<?php echo $candidate['candidate_id']; ?>" required>
                                        <label class="form-check-label" for="candidate<?php echo $candidate['candidate_id']; ?>">Select</label>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <input type="hidden" name="position" value="Vice President">
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Vote</button>
                    </div>
                </form>
            </div>
        </div>
    
    <?php else: ?>
        <div class="card text-center">
            <div class="card-body">
                <h3 class="card-title">Voting Complete</h3>
                <p class="card-text">Thank you for participating in the election.</p>
                <a href="profile.php" class="btn btn-primary">View Your Voting Receipt</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>