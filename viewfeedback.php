<?php

session_start();

if(!isset($_SESSION['name']))
{
	header("location:login.php");
}
include ("config.php");
	
require_once 'config123.php';

if(isset($_GET['delete_id']))
	{
		// it will delete an actual record from db
		$stmt_delete = $DB_con->prepare('DELETE FROM feedback WHERE feedback_id =:pid');
		$stmt_delete->bindParam(':pid',$_GET['delete_id']);
		$stmt_delete->execute();
		
		header("Location: viewcontact.php");
	}	

?>

<!DOCTYPE>
<html>
<head>
<title>Effective Features Estimation of Cars</title>
<link href="css/bootstrap.css" rel="stylesheet">
</head>
<body>
<?php include('adminheader.php');?>
<div class="jumbotron">
  <h4><?php echo $_SESSION["name"]; ?> !!</h4>
  <hr class="my-4">
  <div class="card text-white bg-warning mb-3" style="max-width: 80rem;margin-top:2%;">
  <div class="card-header">Manage Feedback</div>
  <div class="card-body">
 <form method="post" enctype="multipart/form-data" class="form-horizontal">
<div class="row">
	<?php
	
	$stmt = $DB_con->prepare('SELECT feedback_id,name,feedback FROM feedback ORDER BY feedback_id DESC');
	$stmt->execute();
	
	if($stmt->rowCount() > 0)
	{
		while($row=$stmt->fetch(PDO::FETCH_ASSOC))
		{
			extract($row);
			?>
			<table class="table table-hover text-white">
			<tr>
			<th><label class="control-label"><b>Name</b></label></th> 
			<th><label class="control-label"><b>Feedback</b></label></th> 
			<th><label class="control-label"><b>Action</b></label></th> 
			
			</tr> 
	
    <tr>
    	<td><label class="control-label"><?php echo $name; ?></label></td>
    	<td><label class="control-label"><?php echo $feedback; ?></label></td>
    	<td><label class="control-label"><a class="btn btn-danger" href="?delete_id=<?php echo $row['feedback_id']; ?>" title="click for delete" onclick="return confirm('sure to delete ?')"><span class="glyphicon glyphicon-remove-circle"></span> Delete</a></label></td>
    
		<td>
		
		
		</td>
    </tr>
    
    </table>
			   
			<?php
		}
	}
	
?>
</div>
</form>
  </div>
</div>
</div>
</body>
</html>