<?php

session_start();

if(!isset($_SESSION['email']))
{
	header("location:login.php");
}
include ("config.php");
	
require_once 'dbconfig.php';


?>

<!DOCTYPE>
<html>
<head>
<title>Effective Feature Estimation of Cars</title>
<link href="css/bootstrap.css" rel="stylesheet">
</head>
<body>
<?php include('userheader.php');?>


<div class="jumbotron">
  <h4><?php echo $_SESSION["email"]; ?> !! Contact</h4>
  <hr class="my-4">
  <div class="card text-white bg-info  mb-3" style="max-width: 40rem;margin-left:25%;margin-top:5%;">
  <div class="card-header">Contact</div>
  <div class="card-body">
    <form method="post">
  <fieldset>
  <div class="form-group">
      <label for="exampleInputName">Name</label>
      <input type="name" name="name" class="form-control" id="exampleInputName" placeholder="Enter Name">
    </div>
	  <div class="form-group">
      <label for="exampleInputEmail">Email</label>
      <input type="email" name="email" class="form-control" id="exampleInputEmail" placeholder="Enter Email">
    </div>
	  <div class="form-group">
      <label for="exampleInputPhone">Phone</label>
      <input type="phone" name="phone" class="form-control" id="exampleInputPhone" placeholder="Enter Phone">
    </div>
	  <div class="form-group">
      <label for="exampleInputAddress">address</label>
      <textarea type="address" name="address" class="form-control" id="exampleInputAddress" placeholder="Enter Name"></textarea>
    </div>
  <div class="form-group">
      <label for="exampleInputMessage">Message</label>
      <textarea type="name" name="message" class="form-control" id="exampleInputMessage" placeholder="Enter Message"></textarea>
    </div>
	<button type="submit" name="submit" class="btn btn-success">Submit</button>&nbsp;&nbsp;&nbsp;<button type="clear" class="btn btn-danger">Clear</button>

 </fieldset>
  </form>
  
  <?php
  if(isset($_POST['submit']))
		{
			$name = $_POST["name"];
			$email = $_POST["email"];
			$phone = $_POST["phone"];
			$address = $_POST["address"];
			$message = $_POST["message"];
			
			$sql = mysql_query("INSERT INTO contact(name,email,phone,address,message)VALUES('$name','$email','$phone','$address','$message')");
			
			if($sql)
			{
				echo"Insert Successfully!";
				header ("location:contact.php");
			}
			else
			{
				echo "Insert Failed!!";
			}
		}
  
  
  ?>
  </div>
</div>
</div>

</body>
</html>