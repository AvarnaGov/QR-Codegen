<?php
	session_start();
	include("dbconfig.php");

?>
<!DOCTYPE>
<html>
<head>
<title>Effective Feature Estimation of Cars</title>
<link href="css/bootstrap.css" rel="stylesheet">
</head>
<body>
<?php include('loginheader.php');?>
<br>
<div class="card text-white bg-info mb-3" style="max-width: 40rem;margin-left:25%;margin-top:5%;">
  <div class="card-header">Login</div>
  <div class="card-body">
    <form method="POST" action="login.php">
  <fieldset>
  <div class="form-group">
      <label for="exampleInputEmail1">Email address</label>
      <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
    
    </div>
    <div class="form-group">
      <label for="exampleInputPassword1">Password</label>
      <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
    </div>
	<button type="submit" name="submit" class="btn btn-success">Login</button>&nbsp;&nbsp;&nbsp;<button type="clear" class="btn btn-danger">Clear</button>
	<br><br>
<button type="button"  class="btn btn-link" style="color:#fff;"><a href="register.php" style="color:#fff;">New User Register here!!!!</a></button> 

 </fieldset>
  </form>
  <?php
		if(isset($_POST['submit']))
		{
			$email=$_POST["email"];
			$password=$_POST["password"];
			
				$sql = "SELECT user_id,email,password FROM register WHERE email='$email' AND password='$password'";
				$result=$con->query($sql);
				if($result->num_rows==1)
				{
					$_SESSION["email"]=$email;
					header("location:index.php");
				}
				else
				{
					echo"Invalid User";
				}
			
		}
		
		?>
  </div>
</div>


</body>
</html>