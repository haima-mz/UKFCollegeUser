<!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="img/carousel-3.webp" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Learning from experience</h5>
                                <h1 class="display-3 text-white animated slideInDown">Universal <br>Knowledge<br>Foundation</h1>
                                <p class="fs-5 text-white mb-4 pb-2">UKF College of Engineering & Technology, established in 2009</p>
                                <a href="#" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>
                                <a href="applicationform.php" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a>
                                <br><br><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="img/carousel-4.webp" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">10+ Departments <br>2500+ activate Students</h5>
                                <h1 class="display-3 text-white animated slideInDown">Universal <br>Knowledge<br>Foundation</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Learn new skills. Get Placements in Top Companies</p>
                                <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>
                                <a href="applicationform.php" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->
     
<!-- Bootstrap Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Hello!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Admission open for 2025-26 - Apply Now 
      </div>
      <div class="modal-footer">
        <a href="applicationform.php" class="btn btn-primary py-md-3 px-md-5 animated slideInLeft">Join Now</a>
        <button type="button" class="btn btn-light py-md-3 px-md-5 animated slideInRight" data-bs-dismiss="modal">Close</button>                            
      </div>
    </div>
  </div>
</div>

    <script>
  // Wait for the DOM to fully load
  document.addEventListener("DOMContentLoaded", function () {
    // Wait 2 seconds then show modal
    setTimeout(function () {
      var myModal = new bootstrap.Modal(document.getElementById('myModal'));
      myModal.show();
    }, 2000);
  });
</script>