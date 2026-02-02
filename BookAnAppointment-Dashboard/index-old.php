<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin</title>

    <link rel="stylesheet" href="assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
 
    <link rel="stylesheet" href="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="assets/js/select.dataTables.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="shortcut icon" href="assets/images/favicon.png" />
  </head>
  <body>
    <div class="container-scroller">
    
       <!-- partial:partials/_navbar.html -->
       <nav class="navbar col-lg-12 col-12 p-10 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
                <a class="navbar-brand brand-logo me-5" href="#"><img src="assets/images/img_2/Group-475.svg" class="me-2" alt="logo" /></a>
                <a class="navbar-brand brand-logo-mini" href="#"><img src="assets/images/img_2/BBit-logo-full-1.svg" alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class=""><img src="assets/images/img_2/Menu.svg" alt=""></span>
                </button>
                <div class="header_txt">
                    <h1>Dashboard</h1>
                </div>
                
                <?php include 'nav.php'; ?>
      
        <div class="main-panel">
          <div class="content-wrapper">


          <section class="sec_1" id="sec_1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                        <div class="cod_1">
                            <div class="co_grp">
                            <div class="cdr">
                                <img src="assets/images/img_2/Hospital.png" alt="">
                                <h3>25</h3>
                            </div>
                            <div class="cdr_1">
                                <img src="assets/images/img_2/Group_27.png" alt="">
                                <h4>+25%<span>15 Days</span></h4>
                            </div>
                            </div>
                            <div class="min_txt">
                                <h6>Total Hospitals</h6>
                            </div>
                        </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                        <div class="cod_2">
                        <div class="co_grp">

                            <div class="cdr">
                                <img src="assets/images/img_2/Stethoscope.png" alt="">
                                <h3>150</h3>
                            </div>
                            <div class="cdr_1">
                                <img src="assets/images/img_2/Group_27.png" alt="">
                                <h4>+25%<span>15 Days</span></h4>

                            </div>
                        </div>
                        <div class="min_txt">
                                <h6>Total Doctors</h6>
                            </div>
                        </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                        <div class="cod_3">
                        <div class="co_grp">
                            <div class="cdr">
                                <img src="assets/images/img_2/Calendar.png" alt="">
                                <h3>350</h3>
                            </div>
                            <div class="cdr_1">
                                <img src="assets/images/img_2/Group_26.png" alt="">
                                <h4>-5%<span>15 Days</span></h4>
                            </div>
                        </div>
                        <div class="min_txt">
                                <h6>Total Appointments</h6>
                            </div>
                        </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                        <div class="cod_4">

                        <div class="co_grp">
                            <div class="cdr">
                                <img src="assets/images/img_2/Revenue.png" alt="">
                                <h3>₹ 35.6L</h3>
                            </div>
                            <div class="cdr_1">
                                <img src="assets/images/img_2/Group_27.png" alt="">
                                <h4>+25%<span>15 Days</span></h4>
                            </div>
                            
                        </div>
                        <div class="min_txt">
                                <h6>Total Revenue</h6>
                            </div>

                        </div>
                        
                        </div>
                    </div>
                </div>
            </section>



            <section class="sec_01" id="sec_01">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card crd_01">
                                <div class="crd_body">
                                    <h4>Total Patients Visit</h4>
                                    <span>Male</span>
                                    <span>Female</span>
                                    <span>Children</span>

                                    <select name="select_1" id="select_1">
                                        <option value="2023">2023</option> 
                                    </select>
                                </div>
                            </div>
                        </div> 
                        <div class="col-lg-5">
                                <div class="card crd_01">
                                <div class="crd_body">
                                    <h4>Total Patients Visit</h4>
                                    
                                        <select name="select_2" id="select_2">
                                            <option value="Last 7 Days">Last 7 Days</option>
                                        </select>
                                </div>
                                </div>
                        </div>                    
                    </div>
                </div>
            </section>
          </div>
         
          <!-- <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
                <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023. Premium <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap admin template</a> from BootstrapDash. All rights reserved.</span>
                <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="ti-heart text-danger ms-1"></i></span>
            </div>
            </footer> -->
          
        </div>
        
      </div>
      
    </div>
    
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    
    <script src="assets/vendors/chart.js/chart.umd.js"></script>
    <script src="assets/vendors/datatables.net/jquery.dataTables.js"></script>
    
    <script src="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script>
    <script src="assets/js/dataTables.select.min.js"></script>
   
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/template.js"></script>
    <script src="assets/js/settings.js"></script>
    <script src="assets/js/todolist.js"></script>
    
    <script src="assets/js/jquery.cookie.js" type="text/javascript"></script>
    <script src="assets/js/dashboard.js"></script>
    
  </body>
</html>