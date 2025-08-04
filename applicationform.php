<?php include 'header.php'; ?>

    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Join Now</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <!-- <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li> -->
                            <li class="breadcrumb-item text-white active" aria-current="page">Online Application</li>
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
                <h1 class="mb-5">Online Application Form</h1>
            </div>
            <div class="row g-4">                
                <div class="col-lg-12 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                    <form method="post" action="applicationformsubmit.php">                        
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
                                <div class="form-floating">
                                    <select id="course" name="course" class="form-control">
                                        <option>Select preferred course</option>
                                        <option value="B.Tech">B.Tech</option>
                                        <option value="M.Tech">M.Tech</option>
                                        <option value="Diploma">Diploma</option>
                                    </select>
                                    <label for="message">Course Preferred</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <select id="branch" name="branch" class="form-control">
                                        <option>Select preferred branch</option>
                                        <option value="B.Tech - Civil Engineering">B.Tech - Civil Engineering</option>
                                        <option value="B.Tech - Mechanical Engineering">B.Tech - Mechanical Engineering</option>
                                        <option value="B.Tech - Computer Science Engineering">B.Tech - Computer Science Engineering</option>
                                        <option value="B.Tech - CSE(Data Science)">B.Tech - CSE(Data Science)</option>
                                        <option value="B.Tech - CSE(Cyber Security)">B.Tech - CSE(Cyber Security)</option>
                                        <option value="B.Tech - Electrical & Electronics Engineering">B.Tech - Electrical & Electronics Engineering</option>
                                        <option value="B.Tech - Electronics & Communication Engineering">B.Tech - Electronics & Communication Engineering</option>
                                        <option value="Diploma - Civil and Environmental Engineering">Diploma - Civil and Environmental Engineering</option>
                                        <option value="Diploma - Renewable Energy">Diploma - Renewable Energy</option> 
                                        <option value="Diploma - Robotic Process Automation">Diploma - Robotic Process Automation</option>                              
                                        <option value="M.Tech - Environmental Engineering & Management">M.Tech - Environmental Engineering & Management</option>
                                        <option value="M.Tech - Power System">M.Tech - Power System</option>                                 
                                    </select>
                                    <label for="message">Branch Preferred</label>                                    
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit" name="submit" id="submit">Submit</button>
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

    function validateContact() {
        const $field = $('#contact');
        const contact = $field.val().trim();
        const pattern = /^\d{10}$/;
        if (!pattern.test(contact)) {
            if (formSubmitted) showError($field, 'Contact number must be 10 digits.');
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

    function validateBranch() {
        const $field = $('#branch');
        const course = $('#course').val();
        const branch = $field.val();
        if (!branch.startsWith(course)) {
            if (formSubmitted) showError($field, 'Branch must match the selected course.');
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

    $('#contact').on('keyup blur', function () {
        if (formSubmitted) validateContact();
    });

    $('#email').on('keyup blur', function () {
        if (formSubmitted) validateEmail();
    });

    $('#course, #branch').on('change', function () {
        if (formSubmitted) validateBranch();
    });

    // Final validation on submit
    $('#submit').click(function (e) {
        formSubmitted = true;

        const isValid =
            validateName() &&
            validateContact() &&
            validateEmail() &&
            validateBranch();

        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
