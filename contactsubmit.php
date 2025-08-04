<?php
	//include("dbconnection.php");
	if(isset($_POST["submit"])) 
	{
		$conname=$_POST["name"];
		$conemail=$_POST["email"];
		$consubject=$_POST["subject"];
		$conmessage=$_POST["message"];
        $condate=date('Y/m/d');
		$constatus='submitted';
		/* $query="INSERT INTO `contact`(`conname`, `consubject`, `conemail`, `conmessage`, `condate`, `constatus`) VALUES 
                                    ('$conname','$consubject','$conemail','$conmessage','$condate','$constatus')";
		$res=mysqli_query($conn,$query);
		if($query){ */
			echo"<script>alert('Successfull. We will Contact you.');</script>";
			header("refresh:1,url=contact.php");
		/* }
		else
		{
            echo"<script>alert('Unsuccessfull. Try again');</script>";
			header("refresh:1,url=contact.php");
		}   */
	}     
?>
