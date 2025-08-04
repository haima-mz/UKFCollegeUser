<?php
	//include("dbconnection.php");
	if(isset($_POST["submit"])) 
	{
		$broname=$_POST["name"];
        $brocontact=$_POST["contact"];
		$broemail=$_POST["email"];
		$brodate=date('Y/m/d');
		$brocourse = isset($_POST["courses"]) ? $_POST["courses"] : '';
        $brocareer = isset($_POST["career"]) ? $_POST["career"] : '';
        $broothers = isset($_POST["others"]) ? $_POST["others"] : '';        
		$brostatus='downloaded';
		/* $query="INSERT INTO `brochuredownload`(`broname`, `brocontact`, `broemail`, `brodate`, `brocourse`, `brocareer`, `broothers`, `brostatus`) 
        VALUES ('$broname','$brocontact','$broemail','$brodate','$brocourse','$brocareer','$broothers','$brostatus')";
		$res=mysqli_query($conn,$query);
		if($query){ */
			echo"<script>alert('Successfull. Brochure is downloading.');</script>";
             // path to the PDF
            $file = 'files/UKF Brochure New Edited.pdf';

            // Force download
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="UKF Brochure New Edited.pdf"');
            header('Content-Length: ' . filesize($file));
            readfile($file);
			header("refresh:1,url=brochuredownload.php");
		/* }
		else
		{
            echo"<script>alert('Unsuccessfull. Try again');</script>";
			header("refresh:1,url=brochuredownload.php");
		}   */
	}     
?>
