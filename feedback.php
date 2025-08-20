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
  <h4><?php echo $_SESSION["email"]; ?> !! FeedBack</h4>
  <hr class="my-4">
  <div class="card text-white bg-info  mb-3" style="max-width: 40rem;margin-left:25%;margin-top:5%;">
  <div class="card-header">FeedBack</div>
  <div class="card-body">
    <form method="post">
  <fieldset>
  <div class="form-group">
      <label for="exampleInputName">Name</label>
      <input type="text" name="name" class="form-control" id="exampleInputName" placeholder="Enter Name">
    </div>
  <div class="form-group">
      <label for="exampleInputFeedback">FeedBack</label>
      <textarea type="text" name="feedback" class="form-control" id="exampleInputFeedback" placeholder="Enter Feedback"></textarea>
    </div>
	<button type="submit" name="submit" class="btn btn-success">Submit</button>&nbsp;&nbsp;&nbsp;<button type="clear" class="btn btn-danger">Clear</button>

 </fieldset>
  </form>
  
  <?php
  if(isset($_POST['submit']))
		{
			$name = $_POST["name"];
			$feedback = $_POST["feedback"];
			
			$sql = mysql_query("INSERT INTO feedback(name,feedback)VALUES('$name','$feedback')");
			
			if($sql)
			{
				echo"Insert Successfully!";
				header ("location:feedback.php");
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