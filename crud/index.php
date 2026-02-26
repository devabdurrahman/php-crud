<?php 
require_once "inc/functions.php";
$info = '';
$task = $_GET['task']?? 'report';
$error = $_GET['error']?? false;
if('delete' == $task){
	$id = $_GET['id'];
	if($id>0){
		deleteStudent($id);
		header('location: /crud/index.php?task=report');
	}
}
if('seed' == $task){
 seed(DB_NAME);
 $info =  "seeding is complete";
}
$fname = '';
$lname = '';
$roll = '';
if(isset($_POST['submit'])){
	$fname = filter_input(INPUT_POST, 'fname', FILTER_SANITIZE_STRING);
	$lname = filter_input(INPUT_POST, 'lname', FILTER_SANITIZE_STRING);
	$roll = filter_input(INPUT_POST, 'roll', FILTER_SANITIZE_STRING);
	$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_STRING);

	if($id){
		if($fname!='' && $lname!='' && $roll!=''){
			$result = updateStudent($id, $fname, $lname, $roll);
			if($result){
				header('location: /crud/index.php?task=report');
			}else{
				$error = 1;
			}
			
		}
	}else{
		if($fname!='' && $lname!='' && $roll!=''){
			$result = addStudent($fname, $lname, $roll);
			if($result){
				header('location: /crud/index.php?task=report');
			}else{
				$error = 1;
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>

	<h2>Project - 2 CRUD</h2>
	<P>A sample project to perform a CRUD operations using a plain files and PHP</P>
	<?php 
	include_once('inc/templates/nav.php');
	 ?>
	 <hr>
	 <?php 
	 if($info != ''){
	 	echo "<p>{$info}</p>";
	 }
	  ?>
	  <?php 
	  if($error){
	  	?>
	  	<blockquote>Duplicate Roll Number</blockquote>
	  	<?php
	  }
	   ?>
	  <?php 
	  if('report' == $task){
	  	generateReport();
	  }
	   ?>

	   <?php 
	  if('add' == $task){
	  	?>
	  	<form action="/crud/index.php?task=add" method="POST">
	  		<label for="fname">First Name</label>
	  		<input type="text" name="fname" id="fname" value="<?php echo $fname;  ?>">
	  		<label for="lname">Last Name</label>
	  		<input type="text" name="lname" id="lname" value="<?php echo $lname;  ?>">
	  		<label for="roll">Roll</label>
	  		<input type="number" name="roll" id="roll" value="<?php echo $roll;  ?>">
	  		<button type="submit" value="save" name="submit">Save</button>
	  	</form>
	  	<?php
	  }

	  if('edit' == $task){
	  	$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_STRING);
	  	$student = getStudent($id);
	  	if($student){	  		
	  	?>
	  	<form method="POST">
	  		<input type="hidden" value="<?php echo $id?>" name="id">
	  		<label for="fname">First Name</label>
	  		<input type="text" name="fname" id="fname" value="<?php echo $student['fname'];  ?>">
	  		<label for="lname">Last Name</label>
	  		<input type="text" name="lname" id="lname" value="<?php echo $student['lname'];  ?>">
	  		<label for="roll">Roll</label>
	  		<input type="number" name="roll" id="roll" value="<?php echo $student['roll'];  ?>">
	  		<button type="submit" value="save" name="submit">Update</button>
	  	</form>
	  	<?php
	  	}
	  }

	   ?>
	   <script type="text/javascript" src="assets/js/script.js"></script>
</body>

</html>