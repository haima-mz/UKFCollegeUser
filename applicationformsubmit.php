<?php
	//include("dbconnection.php");
	if(isset($_POST["submit"])) 
	{
		$aplname=$_POST["name"];
		$aplemail=$_POST["email"];
		$aplcontact=$_POST["contact"];
		$aplcourse=$_POST["course"];
		$aplbranch=$_POST["branch"];
        $apldate=date('Y/m/d');
		$aplstatus='submitted';
		/* $query="INSERT INTO `applicationform`(`aplname`, `aplemail`, `aplcontact`, `aplcourse`, `aplbranch`, `apldate`, `aplstatus`) 
                                    VALUES ('$aplname','$aplemail','$aplcontact','$aplcourse','$aplbranch','$apldate','$aplstatus')";
		$res=mysqli_query($conn,$query);
		if($query){ */
			echo"<script>alert('Successfull. We will Contact you.');</script>";
			header("refresh:1,url=applicationform.php");
		/* }
		else
		{
            echo"<script>alert('Unsuccessfull. Try again');</script>";
			header("refresh:1,url=applicationform.php");
		}   */
	}     
?>
