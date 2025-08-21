<?php include "header.php";
if(!isset($_SESSION)) {
    session_start();
}
if (isset($_SESSION['SESS_NAME'])!="") {
    header("Location: voter.php");
}
?>
<br>
<br>
<center>
<legend> <h3> Student Registration </h3></legend> </center>
<?php global $error; echo $error; ?>
<center><font size="4" >
<form action="reg_action.php" method="post" id="myform">
Student ID: 
<input type="text" name="student_id" value="" required />
<br>
<br>
Full Name: 
<input type="text" name="full_name" value="" required />
<br>
<br>
Email: 
<input type="email" name="email" value="" required />
<br>
<br>
Password: 
<input type="password" name="password" value="" required />
<br>
<br>
Confirm Password: 
<input type="password" name="confirm_password" value="" required />
<br>
<br>
<input type="submit" name="submit" value="Register" />
</form>
</font>
</center>
<script type="text/javascript">
var frmvalidator = new Validator("myform"); 
frmvalidator.addValidation("student_id","req","Please enter your student ID"); 
frmvalidator.addValidation("student_id","maxlen=20","Student ID too long");
frmvalidator.addValidation("full_name","req","Please enter your full name"); 
frmvalidator.addValidation("full_name","maxlen=100","Name too long");
frmvalidator.addValidation("email","req","Please enter your email"); 
frmvalidator.addValidation("email","email","Invalid email format");
frmvalidator.addValidation("password","req","Please enter password"); 
frmvalidator.addValidation("password","minlen=6","Password must be at least 6 characters");
frmvalidator.addValidation("confirm_password","req","Please confirm password");
</script>
<?php include "footer.php"; ?>