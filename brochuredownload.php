<?php include 'header.php'; ?>

    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Brochure Download</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <!-- <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li> -->
                            <li class="breadcrumb-item text-white active" aria-current="page">View Brochure</li>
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
                <h6 class="section-title bg-white text-center text-primary px-3">UKF College of Engineering</h6>
                <h1 class="mb-5">Download Brochure</h1>
            </div>
            <div class="row g-4">                
                <div class="col-lg-12 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                    <form method="post" action="brochuredownloadsubmit.php" id="brochureForm">                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Student Name">
                                    <label for="name">Student Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="contact" name="contact" placeholder="Contact Number">
                                    <label for="subject">Contact Number</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Student Email">
                                    <label for="email">Student Email</label>                                
                                </div>
                            </div>
                            <div class="col-12">
                                Select Applicable Options For You
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="courses" value="courses" id="courses">
                                    <label class="form-check-label" for="courses">
                                        Looking For Engineering Courses & Admissions
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="career" value="career" id="career">
                                    <label class="form-check-label" for="career">
                                        Interested in Career Guidance & Counseling For Opting course
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="others" value="others" id="others">
                                    <label class="form-check-label" for="others">
                                        Others
                                    </label>
                                </div>
                            </div>
                            <div class="col-2">
                                <button class="btn btn-primary w-100 py-3" type="submit" name="submit" id="submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
<!-- <a href="files/ukf logo 350px x 110px.pdf" download id="myButton"><button class="btn btn-primary w-100 py-3" type="submit" name="submit" id="submit">Submit</button></a> -->
                           

<?php include 'footer.php'; ?>

<script>
$(document).ready(function () {
    let formSubmitted = false;

    function showError($field, message) {
        $field.addClass('is-invalid');
        removeError($field);
        $field.closest('.form-floating, .col-12').append('<div class="invalid-feedback d-block">' + message + '</div>');
    }

    function removeError($field) {
        $field.removeClass('is-invalid');
        $field.closest('.form-floating, .col-12').find('.invalid-feedback').remove();
    }

    function validateName() {
        const $field = $('#name');
        const name = $field.val().trim();
        if (name === '') {
            if (formSubmitted) showError($field, 'Name is required.');
            return false;
        }
        removeError($field);
        return true;
    }

    function validateContact() {
        const $field = $('#contact');
        const contact = $field.val().trim();
        if (contact === '') {
            if (formSubmitted) showError($field, 'Contact number is required.');
            return false;
        }
        removeError($field);
        return true;
    }

    function validateEmail() {
        const $field = $('#email');
        const email = $field.val().trim();
        if (email === '') {
            if (formSubmitted) showError($field, 'Email is required.');
            return false;
        }
        removeError($field);
        return true;
    }

    function validateCheckbox() {
        const $checkboxes = $('input[type=checkbox]');
        const $wrapper = $checkboxes.first().closest('.col-12');
        if ($checkboxes.filter(':checked').length === 0) {
            if (formSubmitted) {
                $wrapper.find('.invalid-feedback').remove();
                $wrapper.append('<div class="invalid-feedback d-block">Please select at least one option.</div>');
            }
            return false;
        }
        $wrapper.find('.invalid-feedback').remove();
        return true;
    }

    // Real-time validation after first submit
    $('#name, #contact, #email').on('keyup blur', function () {
        if (formSubmitted) {
            validateName();
            validateContact();
            validateEmail();
        }
    });

    $('input[type=checkbox]').on('change', function () {
        if (formSubmitted) validateCheckbox();
    });

    $('#submit').click(function (e) {
        formSubmitted = true;

        const isValid =
            validateName() &&
            validateContact() &&
            validateEmail() &&
            validateCheckbox();

        if (!isValid) {
            e.preventDefault(); // prevent submission if any validation fails
        } 
    });
});
document.getElementById('brochureForm').addEventListener('submit', function () {
    setTimeout(function () {
        document.getElementById('brochureForm').reset();
    }, 100); // Small delay if redirecting or alerting
});
</script>

