<?php include 'header.php'; ?>

<!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Central Library</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-white" href="#">Facilities</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Central Library</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
<!-- Header End -->

    <div class="container my-5">
        <h2 class="text-center text-primary mb-4">Library Overview</h2>

        <!-- General Information -->
        <div class="mb-4">
            <h4 class="text-success">General Information</h4>
            <p>The College Library has more than <strong>32,000 books</strong> covering all disciplines of Science, Engineering, Technology, Humanities, and Social Science, and over <strong>720 CD ROMs</strong>. It includes a reference section with reprographic facilities, audio/video reference facilities, and a seating capacity for <strong>120 students</strong>. The library is fully computerized and has a separate online digital library. A staff resource center helps clear student doubts, and a <strong>Book Bank Scheme</strong> provides textbooks on loan per semester.</p>
        </div>

        <!-- Circulation Services -->
        <div class="mb-4">
            <h4 class="text-success">Circulation Services</h4>
            <ul>
                <li>Members can borrow <strong>4 books</strong> for <strong>30 days</strong>.</li>
                <li>Books can be renewed once if not reserved.</li>
                <li>Overdue fines: Rs.1/day (1st week), Rs.2/day (2nd week), Rs.5/day (following weeks).</li>
                <li>Members are responsible for lost/damaged books (replace or pay double cost).</li>
            </ul>
        </div>

        <!-- Working Hours -->
        <div class="mb-4">
            <h4 class="text-success">Working Hours</h4>
            <ul>
                <li><strong>Monday to Thursday:</strong> 8:30 AM to 5:30 PM</li>
                <li><strong>Friday & Saturday:</strong> College Working Hours</li>
            </ul>
        </div>

        <!-- Library Resources -->
        <div class="mb-4">
            <h4 class="text-success">Library Resources</h4>
            <ul>
                <li>Books: 32,000</li>
                <li>Titles: 5,100</li>
                <li>Journals (Print): 54 National, 12 International</li>
                <li>Online Digital Libraries: 2</li>
                <li>Electronic Databases: 4</li>
                <li>CD ROMs: 720</li>
            </ul>
        </div>

        <!-- Reading Room -->
        <div class="mb-4">
            <h4 class="text-success">Reading Room Facilities</h4>
            <p>The library provides a reading room facility for <strong>120 students</strong> with an area of <strong>1200 sq.ft</strong>.</p>
        </div>

        <!-- Reference Section -->
        <div class="mb-4">
            <h4 class="text-success">Reference Section</h4>
            <p>Includes more than <strong>2000 books</strong> (foreign and Indian). Reference and rare books are for in-library use only.</p>
        </div>

        <!-- Internet Facility -->
        <div class="mb-4">
            <h4 class="text-success">Internet Facility</h4>
            <p>High-speed internet is available to access online resources via <strong>Institutional IP</strong>. No login required from campus-connected systems.</p>
        </div>

        <!-- Book Bank -->
        <div class="mb-4">
            <h4 class="text-success">Book Bank Collection</h4>
            <p>Provides full sets of textbooks each semester with a deposit of Rs.2500 and Rs.500 per semester. Students keep books for the full semester without overdue charges.</p>
        </div>

        <!-- Periodical Section -->
        <div class="mb-4">
            <h4 class="text-success">Periodical Section</h4>
            <p>More than <strong>70 print journals</strong> and <strong>200 bound archives</strong> with dedicated reading space.</p>
        </div>

        <!-- ISS -->
        <div class="mb-4">
            <h4 class="text-success">Information Search Service (ISS)</h4>
            <p>Available for final year students and faculty. Users must submit a form via staff advisor. Library staff will deliver results within 5 days in formats like PDF, HTML, DOC.</p>
        </div>

        <!-- Electronic Resources -->
        <div class="mb-4">
            <h4 class="text-success">Electronic Resources</h4>
            <p><strong>Full Text:</strong></p>
            <ul>
                <li><a href="http://enterprise.astm.org/" target="_blank">ASTM</a></li>
                <li><a href="http://www.springer.com/engineering/mechanical+engineering/journal/12206" target="_blank">Mechanical Engineering (Springer)</a></li>
                <li><a href="http://accessengineeringlibrary.com/" target="_blank">Engineering Digital Library</a></li>
                <li><a href="http://www.wileyonlinelibrary.com" target="_blank">Civil Engineering & Computer Science (Wiley)</a></li>
                <li><a href="http://ieeexplore.ieee.org/Xplore/home.jsp" target="_blank">IEEE All Society Periodicals</a></li>
                <li><a href="http://www.sciencedirect.com/science/journals/a/fulltext" target="_blank">Science Direct</a></li>
                <li><a href="http://j-gate.informindia.co.in/" target="_blank">J-Gate</a></li>
            </ul>
            <p><strong>Free Full Text:</strong></p>
            <ul>
                <li><a href="http://www.doaj.org/" target="_blank">Directory of Open Access Journals</a></li>
                <li><a href="http://www.oajse.com/" target="_blank">Open Access Journals Search Engine (OAJSE)</a></li>
                <li><a href="http://www.oajse.com/subjects/computer_science.html" target="_blank">Computer Science Journals</a></li>
                <li><a href="http://www.oajse.com/subjects/instrumentation.html" target="_blank">Instrumentation Journals</a></li>
                <li><a href="http://www.oajse.com/subjects/electrical_and_nuclear_engineering.html" target="_blank">Electrical & Nuclear Engineering Journals</a></li>
            </ul>
        </div>

        <h4>Photo Gallery</h4>
        <div class="container my-5">
            <div class="row g-4">
                <!-- Loop starts -->
                <!-- Repeat this block for each lab -->
                <div class="col-md-4">
                    <div class="lab-card shadow" data-bs-toggle="modal" data-bs-target="#imgModal" onclick="showImage('img/lib-1.jpg', 'Central Library')">
                        <img src="img/lib-1.jpg" class="lab-image" alt="Central Library">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="lab-card shadow" data-bs-toggle="modal" data-bs-target="#imgModal" onclick="showImage('img/lib-2.jpg', 'Central Library')">
                        <img src="img/lib-2.jpg" class="lab-image" alt="Central Library">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="lab-card shadow" data-bs-toggle="modal" data-bs-target="#imgModal" onclick="showImage('img/lib-3.jpg', 'Central Library')">
                        <img src="img/lib-3.jpg" class="lab-image" alt="Central Library">
                    </div>
                </div>
                <!-- Loop ends -->
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="imgModal" tabindex="-1" aria-labelledby="imgModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="imgModalLabel">Lab Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" id="modalImage" class="modal-img rounded-3" alt="Lab Image">
                </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>

<script>
    function showImage(imgPath, title) {
    document.getElementById('modalImage').src = imgPath;
    document.getElementById('imgModalLabel').innerText = title;
  }
</script>