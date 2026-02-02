<ul class="navbar-nav navbar-nav-right">


    <li class="nav-item nav-profile dropdown">
        <input type="search" class="form-control ad" placeholder="Search" aria-label="Search" aria-describedby="search">
    </li>


    <li class="nav-item dropdown">
        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
            <i class=""><img src="assets/images/img_2/Vector.svg" alt=""></i>
            <span class="count"></span>
        </a>


        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
            <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>

            <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                    <div class="preview-icon">
                        <i class=""><img src="assets/images/img_2/notification.png" alt=""></i>
                    </div>
                </div>
                <div class="preview-item-content">
                    <h6 class="preview-subject font-weight-normal">Application Error</h6>
                    <p class="font-weight-light small-text mb-0 text-muted"> Just now </p>
                </div>
            </a>

        </div>


    </li>
    <li class="nav-item nav-profile dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
            <img src="assets/images/img_2/Group14.png" alt="profile" />
        </a>

    </li>
    <li class="d-block nav-item nav-settings">
        <h4>Mr. Lorem Ipsum</h4>
        <p>Super Admin</p>
    </li>
</ul>
<button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
    <span class="icon-menu-q"><img src="assets/images/img_2/menu.png" alt=""></span>
</button>
</div>
</nav>
<!-- partial -->
<div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_sidebar.html -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class=""><img src="assets/images/img_2/Dashboard.svg" alt=""></i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
                    <i class=""><img src="assets/images/img_2/Hospital.svg" alt=""></i>
                    <span class="menu-title">Hospitals</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="form-elements">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="add-hospitals.php">Add Hospitals</a></li>
                        <li class="nav-item"><a class="nav-link" href="edit-hospitals.php">Edit Hospitals</a></li>
                    </ul>
                </div>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="doctors.php">
                    <i class=""><img src="assets/images/img_2/Stethoscope.svg" alt=""></i>
                    <span class="menu-title">Doctors</span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="patients.php">
                    <i class=""><img src="assets/images/img_2/Patient.svg" alt=""></i>
                    <span class="menu-title">Patients</span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="appointments.php">
                    <i class=""><img src="assets/images/img_2/Calendar.svg" alt=""></i>
                    <span class="menu-title">Appointments</span>
                </a>
            </li>



            <li class="nav-item">
                <a class="nav-link" href="billing.php">
                    <i class=""><img src="assets/images/img_2/Bill.svg" alt=""></i>
                    <span class="menu-title">Billing</span>
                </a>
            </li>


            <li class="nav-item logout">
                <a class="nav-link" href="">
                    <i class=""><img src="assets/images/img_2/Log-Out.svg" alt=""></i>
                    <span class="menu-title">Log Out</span>
                </a>
            </li>


        </ul>
    </nav>