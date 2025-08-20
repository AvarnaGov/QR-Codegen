<?php
include('config.php');
if(isset($_POST['submit']))
		{
			$name = $_POST["name"];
			$email = $_POST["email"];
			$password = $_POST["password"];
			$sql = mysql_query("INSERT INTO register(name,email,password)VALUES('$name','$email','$password')");
			
			if($sql)
			{
				echo"Insert Successfully!";
				header ("location:login.php");
			}
			else
			{
				echo "Insert Failed!!";
			}
		}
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
  <div class="card-header">User Registration</div>
  <div class="card-body">
    <form method="post">
  <fieldset>
    <div class="form-group">
      <label for="exampleInputName">Name</label>
      <input type="text" name="name" class="form-control" id="exampleInputName" placeholder="Enter Name">
    
    </div>
  <div class="form-group">
      <label for="exampleInputEmail1">Email address</label>
      <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Email">
    
    </div>
    <div class="form-group">
      <label for="exampleInputPassword1">Password</label>
      <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
    </div>
	<button type="submit" name="submit" class="btn btn-warning">Register</button>&nbsp;&nbsp;&nbsp;<button type="clear" class="btn btn-danger">Clear</button>
	<br><br>


 </fieldset>
  </form>
  </div>
</div>


</body>
</html>