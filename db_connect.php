<?php 

	$host ='localhost'; 
	$user ='root';
	$password= '';

	$dbname ='year_2_c';

	//Crate connection
	$con = mysqli_connect($host,$user,$password,$dbname);

	//Check connection

	if(!$con){
		die("Connection failed: ".mysqli_connect_error());
	}
	//echo "Connected sussessfully";
 ?>