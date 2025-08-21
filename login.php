<?php 
include "header.php";

if(!isset($_SESSION)) {
    session_start();
}

// Check if already logged in
if (isset($_SESSION['SESS_NAME']) && $_SESSION['SESS_NAME'] != "") {
    header("Location: voter.php");
    exit();
}

// Display registration success message if redirected from registration
if (isset($_SESSION['registration_success']) && $_SESSION['registration_success']) {
    echo '<center><h4><font color="green">Registration successful! Please login with your Student ID.</font></h4></center>';
    unset($_SESSION['registration_success']);
}

// Display any errors
if (isset($_SESSION['login_error'])) {
    echo '<center><h4><font color="#FF0000">' . $_SESSION['login_error'] . '</font></h4></center>';
    unset($_SESSION['login_error']);
}
?>
<br>
<center>
<legend><h3>Student Login</h3></legend> 
</center>
<br>
<center><font size="4">
<form action="login_action.php" method="post" id="myform">
Student ID: 
<input type="text" name="student_id" value="" required> 
<br>
<br>
Password: 
<input type="password" name="password" value="" required>
<br>
<br>
<input type="submit" name="login" value="Login"> 
</form>
</font>
</center>

<script type="text/javascript"> 
var frmvalidator = new Validator("myform");
frmvalidator.addValidation("student_id", "req", "Please enter your Student ID");
frmvalidator.addValidation("student_id", "maxlen=20", "Student ID too long");
frmvalidator.addValidation("password", "req", "Please enter your Password");
</script>

<?php include "footer.php"; ?>