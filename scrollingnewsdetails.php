<?php include 'header.php'; ?>

    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">News / Events</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <!-- <li class="breadcrumb-item"><a class="text-white" href="#">Gallery</a></li> -->
                            <li class="breadcrumb-item text-white active" aria-current="page">News / Events</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
<?php
if(isset($_GET['id'])){
    $eventid=$_GET['id'];
    if($eventid==1){
        $eventname="BLOOD DONATION";
        $path="Blood Donation.jpeg";
        $description="Give the Gift of Life!
Join us for a Blood Donation Camp organized by NSS Units 250, 540 & 668 of UKF College of Engineering & Technology.
Date: June 25, 2025

Time: From 9:30 AM
Venue: UKF College of Engineering & Technology
“Your little effort can give others a second chance at life.”";
    } elseif ($eventid==2) {
        $eventname="UKF Polytechnic Team";
        $path="POLY First position.jpeg";
        $description="Congratulations to UKF Polytechnic Team! 
-
-
We are delighted to announce that UKF College of Engineering & Technology has secured The First RANK in the State of Kerala based on the institution ranking published by the State Board of Technical Examination (SBTE) in the second semester diploma examination results, April 2025.! ";
    } elseif ($eventid==3) {
        $eventname="NEXORA";
        $path="placement-Nexora.jpeg";
        $description="Placement Skill Training Kicks off 
2023-27 Batch
 
 NEXORA:  Empowering the Next Era of Professionals 
 
Residential Training : \"Building Tomorrow 's Leaders, Today \"
.
16 June 2025 Onwards 
.
.
Organized by: Training and Placement Cell | UKFCET";
    } elseif ($eventid==4) {
        $eventname="Placement 2025";
        $path="Placement  2025.jpeg";
        $description="";
    } elseif ($eventid==5) {
        $eventname="Launchix";
        $path="launchix.jpeg";
        $description="Placement Skill Training Kicks off 
2022-26 Batch
 
 Launchix: 
 Powering Your Launch into the Tech World 
 
???? 09 June 2025 Onwards 
.
.
Organized by: Training and Placement Cell | UKFCET";
    } elseif ($eventid==6) {
        $eventname="Environment Day 2025";
        $path="environmental day.jpeg";
        $description="Celebrating World Environment Day 2025 at UKF College of Engineering & Technology, Parippally! 

Join us for a Technical Talk on \"Beat Plastic Pollution\" by 
Mr. Thodiyoor Radhakrishnan, 
 (Faculty and Resource Person from Suchitwa Mission and Kerala Institute of Local Administration)
 
 3rd June 2025  
11:00 AM  
Seminar Hall I  

Organized by:  
IEI Students Chapter, Department of Civil Engineering & NSS Unit 250, 540, & 668 | UKFCET Parippally  

Let’s come together to make a difference! ";
    } elseif ($eventid==7) {
        $eventname="INTERNSHIP DRIVE";
        $path="Internship drive.jpeg";
        $description="Unlock Your Career Potential at AKIASSC 2025!

We are excited to announce an exclusive Internship Drive powered by multiple reputed companies, organized as part of the  AKIASSC 2025.

 Dates: July 11, 12, 13 
 Venue: UKF College of Engineering & Technology
 Exclusively for AKIASSC 2025 participants 
 Register Now:bit.ly/Akiassc2025

Gain valuable real-world exposure, connect with industry leaders, and take the first step toward a successful professional journey. Don't miss out on this incredible opportunity!

LinkedIn: https://www.linkedin.com/posts/ieeeiaiepelskerala_ieeeiaiepelsjtchapter-ieeeiaiepelskerala-activity-7333135534392836097-YAcA?utm_source=social_share_send&utm_medium=android_app&rcm=ACoAAEhwy18B8X5GquzvXEWK04zfMZ4PIVtA8kA&utm_campaign=copy_link

Instagram: https://www.instagram.com/p/DKKQF6jPZyQ/?igsh=MXgyM2NzOWtiYjd1Zg==";
    } else{
        $eventname="HANDS-ON TRAINING PROGRAM";
        $path="hands on training.jpeg";
        $description="Dear Colleagues,
The Department of Mechanical Engineering, UKF College of Engineering & Technology is organizing a Hands-on Training Program on “ Mechatronics and Automation with IoT ” from 9th to 13th June 2025 at the UKFCET campus.

We request you to kindly inform and encourage eligible B.Tech students from CSE, ME, CE, EEE, and ECE branches to register and participate.

Program Highlights:
1. 20 KTU Activity Points
2. Industrial expert sessions
3. Free training kit
4. Certificate with memento

This is an excellent opportunity for students to gain practical skills in cutting-edge technologies.

Registration Fee: Rs 2000 
Registration Link/QR Code is available in the attached poster.

For any queries, students may contact:
Prof. Sarath Das – 9995507321
Prof. Sreeraj S – 8848714167
Prof. Bobby John – 7907259309

Thank you for your support.";
    }

}
?>
    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">UKF College of Engineering</h6>
                <h1 class="mb-5"><?php echo $eventname; ?></h1>
                <!-- <h5 class="mb-4">Date & Description</h5> -->
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item" align="center">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="img/<?php echo $path;?>" width="300px" height="500px" alt="">
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-8 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p>
                        <?php echo $description;?>
                    </p>
                </div>             
            </div>
        </div>
    </div>
    <!-- Courses End -->

<?php include 'footer.php'; ?>