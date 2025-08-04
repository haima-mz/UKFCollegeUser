<?php include 'header.php'; ?>

<!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Contact</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <!-- <li class="breadcrumb-item"><a class="text-white" href="#">About</a></li> -->
                            <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
<!-- Header End -->

<!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Contact Us</h6>
                <h1 class="mb-5">Contact For Any Query</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h5>Get In Touch with UKF Team</h5>
                    <!-- <p class="mb-4">The contact form is currently inactive. Get a functional and working contact form with Ajax & PHP in a few minutes. Just copy and paste the files, add a little code and you're done. <a href="https://htmlcodex.com/contact-form">Download Now</a>.</p> -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Office</h5>
                            <p class="mb-0">Near ESIC Medical College, Parippally (via) Kollam, Kerala, India <br>PIN Code-691302</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Mobile/Land Phone/Fax</h5>
                            <p class="mb-0">8893009997 (For Admission)</p>
                            <p class="mb-0">0474-2577958/59</p>
                            <p class="mb-0">0474-2577960</p>
                        </div>
                    </div>                     
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-envelope-open text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Email</h5>
                            <p class="mb-0">admin@ukfcet.ac.in</p>
                        </div>
                    </div><br>
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-random text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Distance</h5>
                            <p class="mb-0">45 kms from Thiruvananthapuram Airport,<br>
                                            8 kms from Varkala Railway Station<br>
                                            22 kms from Kollam Town<br>
                                            3 kms from NH47 deviating from Parippally, Kollam District
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <iframe class="position-relative rounded w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3942.84649041479!2d76.7369699745549!3d8.800489092525014!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b05e6737fb08e1d%3A0xe9a7bc5ee867b5af!2sUKF%20College%20of%20Engineering%20and%20Technology!5e0!3m2!1sen!2sin!4v1752066947917!5m2!1sen!2sin"
                        frameborder="0" style="min-height: 300px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                    <form method="post" action="contactsubmit.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" name="message" style="height: 150px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit" name="submit" id="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- Contact End -->
<?php include 'footer.php'; ?>

<script>
$(document).ready(function () {
    let formSubmitted = false;

    function validateName() {
        const $field = $('#name');
        const name = $field.val().trim();
        if (name === '') {
            if (formSubmitted) showError($field, 'Name is required.');
            return false;
        }
        hideError($field);
        return true;
    }

    function validateSubject() {
        const $field = $('#subject');
        const name = $field.val().trim();
        if (name === '') {
            if (formSubmitted) showError($field, 'Subject is required.');
            return false;
        }
        hideError($field);
        return true;
    }

    function validateMessage() {
        const $field = $('#message');
        const name = $field.val().trim();
        if (name === '') {
            if (formSubmitted) showError($field, 'Message is required.');
            return false;
        }
        hideError($field);
        return true;
    }

    function validateEmail() {
        const $field = $('#email');
        const email = $field.val().trim();
        const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!pattern.test(email)) {
            if (formSubmitted) showError($field, 'Enter a valid email address.');
            return false;
        }
        hideError($field);
        return true;
    }

    function showError($field, message) {
        $field.addClass('is-invalid');
        removeError($field);
        $field.closest('.form-floating').append('<div class="invalid-feedback d-block">' + message + '</div>');
    }

    function hideError($field) {
        $field.removeClass('is-invalid');
        removeError($field);
    }

    function removeError($field) {
        $field.closest('.form-floating').find('.invalid-feedback').remove();
    }

    // Real-time validation but only after first submit attempt
    $('#name').on('keyup blur', function () {
        if (formSubmitted) validateName();
    });

    $('#subject').on('keyup blur', function () {
        if (formSubmitted) validateContact();
    });

    $('#message').on('keyup blur', function () {
        if (formSubmitted) validateContact();
    });

    $('#email').on('keyup blur', function () {
        if (formSubmitted) validateEmail();
    });

    // Final validation on submit
    $('#submit').click(function (e) {
        formSubmitted = true;

        const isValid =
            validateName() &&
            validateEmail() &&
            validateSubject() &&            
            validateMessage();

        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>