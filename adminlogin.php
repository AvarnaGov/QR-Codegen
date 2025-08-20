<?php
	session_start();
	include("dbconfig.php");

?>
<!DOCTYPE>
<html>
<head>
<title>Modern Agricultural Development System</title>
<link href="css/bootstrap.css" rel="stylesheet">
</head>
<body>
<?php include('loginheader.php');?>
<br>
<div class="card text-white bg-info mb-3" style="max-width: 40rem;margin-left:25%;margin-top:5%;">
  <div class="card-header">Admin Login</div>
  <div class="card-body">
    <form method="post">
  <fieldset>
  <div class="form-group">
      <label for="exampleInputAdmin">Admin name</label>
      <input type="text" name="name" class="form-control" id="exampleInputAdmin" placeholder="Enter Admin Name">
    
    </div>
    <div class="form-group">
      <label for="exampleInputPassword1">Password</label>
      <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
    </div>
	<button type="submit" name="submit" class="btn btn-success">Login</button>&nbsp;&nbsp;&nbsp;<button type="clear" class="btn btn-danger">Clear</button>
	<br><br>

 </fieldset>
  </form>
  <?php
		if(isset($_POST['submit']))
		{
			$name=$_POST["name"];
			$password=$_POST["password"];
			
				$sql = "SELECT admin_id,name,password FROM admin WHERE name='$name' AND password='$password'";
				$result=$con->query($sql);
				if($result->num_rows==1)
				{
					$_SESSION["name"]=$name;
					header("location:adminindex.php");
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