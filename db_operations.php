<?php 
	include('db_connect.php');

// DATA CREATION
	//$sql = "INSERT INTO users(id,username,email,created_at)
			//VALUES('','livana','livana@ines.ac.rw','NOW()')";
	//$ins = mysqli_query($con,$sql);

	//if(!$ins){
		//die("An error: ".mysqli_error($con));
	//}else{

		//echo "Data inserted successfully";
	//}

  //DATA READING

	$sql ="SELECT * FROM users";
	$res = mysqli_query($con,$sql);

	while($row=mysqli_fetch_assoc($res)){
		echo $row['username']. "<br>";
	} 
 ?>