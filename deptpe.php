<?php include 'header.php'; ?>

<!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Physical Education</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-white" href="#">Department</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Physical Education</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
<!-- Header End -->

<!-- Department Start -->
    <div class="container py-5">                
        <div class="container my-5">
            <div class="row">                
                <div class="col-md-4 text-center">
                    <img src="img/pehod.jpg" alt="UNNI C NAIR" class="img-fluid rounded mb-3" style="max-width: 250px;">
                    <h4>UNNI C NAIR</h4>
                    <p class="lead">Director Of Physical Education</p>
                </div>
                <div class="col-md-8">
                    <h4>Director Profile</h4>                     
                    <br>
                    <h5>Educational Qualifications</h5>
                    <ul>
                        <li>Academic : MPEd, NET</li>
                    </ul>
                    
                    <h5>Sports Achievement</h5>
                    <ul>
                        <li>State Level Kabaddi player</li>
                        <li>National Kabaddi player</li>
                        <li>Kerala University Kabaddi player</li>
                        <li>Calicut University Kabaddi Player</li>
                        <li>State Level Volley Ball Player</li>
                    </ul>                    

                    <h5>Contact</h5>
                    <p><strong>Email:</strong> <a href="mailto:ucnairkerala@gmail.com">ucnairkerala@gmail.com</a></p>                    
                    <p><strong>Official Contact:</strong> +91 - 7994567155</p>

                    <div>                        
                        <p>Sports and games are very important for us. They keep us healthy and fit. They provide a positive switch from the monotony of daily life, thereby energizing us for our daily activities. Sports and games help in building. They give us energy and strength, and bring out the best in us; in terms of emotional and physical potential. During sports we come to learn many things. We can attain mental regulation by receiving the strength to face every situation. Sports develop a sense of friendliness. They develop in us team spirit. They help in developing mental and physical toughness. Our body becomes fit and becomes stronger as days pass. They remove tiredness and lethargy. They improve blood circulation. This improves our physical well- being. Thus sports have great value in life.</p>
                    </div>
                </div>
            </div>
        </div> 
    </div>  
<!-- Department End -->

<?php include 'footer.php'; ?>
<script>
  // Initialize all popovers
  document.addEventListener('DOMContentLoaded', function () {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
      return new bootstrap.Popover(popoverTriggerEl);
    });
  });
</script>