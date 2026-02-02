<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment | Patients</title>

    <link rel="stylesheet" href="assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">

    <link rel="stylesheet" href="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="assets/js/select.dataTables.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="shortcut icon" href="assets/images/img_2/BBit-logo-full-1.svg" />

    <link rel="stylesheet" href="assets/css/table.css">
    <link rel="stylesheet" href="assets/css/bootrap.css">

    <link rel="stylesheet" href="assets/css/modal.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .pikr {
            display: flex;
            align-items: center;
            gap: 0px;
            background: #ffffff;
        }

        .select2-container--open .select2-dropdown {
            min-width: 189px;
            margin-top: 3px;
        }

        .select2-container--default .select2-selection--single {
            min-width: 190px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            left: 150px !important;
        }

        #start-date {
            border: 0px;
            padding: 15px;
            border-radius: 5px;
        }

        #end-date {
            border: 0px;
            padding: 15px;
            border-radius: 5px;
        }

        .fade:not(.show) {
            opacity: 1;
            background: #01010136;
        }

        #start-date::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
        }

        #start-date::-moz-calendar-picker-indicator {
            display: none;
        }

        @media screen and (max-width: 991px) { 
            .sec_02 {
                margin-top: 25px;
                overflow: auto;
                width: 98%;
            }
            .aton_1 {
                margin-left: 119%;
                margin-top: -48px;
            }
         }
    </style>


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
                    <h1>Patients</h1>
                </div>

                <?php include 'nav.php'; ?>

                <div class="main-panel">
                    <div class="content-wrapper">


                        <section class="sec_02" id="sec_02">
                            <div class="container">
                                <div class="justify-content-between row">
                                    <div class="col-lg-6 col-md-6 d-flex justify-content-start aton">

                                        <select id="single" class="js-states form-control">
                                            <option>All Hospitals</option>
                                        </select>


                                        <select id="single1" class="js-states form-control">
                                            <option>All Hospitals</option>
                                        </select>


                                        <select id="single2" class="js-states form-control">
                                            <option>All Hospitals</option>
                                        </select>


                                        <div class="date-range-picker pikr">
                                        <input type="text" id="dateRange" class="date-picker" placeholder="Select Date">
                                        </div>


                                    </div>

                                    <div class="col-lg-1 col-md-1 d-flex justify-content-end aton_1">

                                        <div class="d-flex dbtn gap-3">
                                            <!-- <button type="button" class="btn btn-primary btn_primary"><img src="assets/images/img_2/Add.svg" alt="">Add Hospital</button> -->
                                            <button class="xl_btn"><img class="xl" src="assets/images/img_2/Excel_App.svg" alt=""></button>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </section>



                        <script>
                            function openDatePicker() {
                                document.getElementById('start-date').showPicker();
                            }
                        </script>






                        <style>
                            #example tr td:nth-of-type(8) {
                                color: #05B714;
                            }

                            #example tr td:nth-of-type(9) {
                                color: #EF2626;
                            }
                        </style>


                        <section class="sct_1">
                            <div class="row">

                                <div class="">
                                    <table id="example" class="display responsive nowrap" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Patient ID</th>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th>Age</th>
                                                <th>Complaint</th>
                                                <th>City</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Type</th>
                                                <th>Mobile Number</th>
                                                <th>Status</th>
                                                <th>Action</th>


                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                <td>01</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="New_Patient_btn">New Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>02</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="Old_Patient_btn">Old Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>04</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="New_Patient_btn">New Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>04</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="New_Patient_btn">New Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>05</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="Old_Patient_btn">Old Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Cancelled_btn">Cancelled</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>06</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="Old_Patient_btn">Old Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>07</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="Old_Patient_btn">Old Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>08</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="New_Patient_btn">New Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Completed_btn">Completed</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>09</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="New_Patient_btn">New Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Upcoming_btn">Upcoming</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>10</td>
                                                <td><a href="">PAT0045</a></td>
                                                <td>Anitha M</td>
                                                <td>Female</td>
                                                <td>58</td>
                                                <td>Hypertension</td>
                                                <td>Coimbatore</td>
                                                <td>05/09/2024</td>
                                                <td>07:15 AM</td>
                                                <td><button class="New_Patient_btn">New Patient</button></td>
                                                <td>9876543210</td>
                                                <td><button class="Upcoming_btn">Upcoming</button></td>
                                                <td>
                                                    <div class="d-flex gap-3">
                                                        <img data-toggle="modal" data-target="#exampleModalCenter" src="assets/images/img_2/view.svg" alt="">
                                                        <img src="assets/images/img_2/tras.svg" alt="">
                                                        <img src="assets/images/img_2/Edits.svg" alt="">
                                                    </div>
                                                </td>
                                            </tr>


                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </section>

                    </div>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

    <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script> -->
    <script src="https://cdn.datatables.net/1.10.9/js/jquery.dataTables.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap/3.3.5/js/bootstrap.js"></script>

    <script>
        $("#single").select2({
            placeholder: "",
            allowClear: true
        });
        $("#multiple").select2({
            placeholder: "",
            allowClear: true
        });
    </script>

    <script>
        $("#single1").select2({
            placeholder: "",
            allowClear: true
        });
        $("#multiple").select2({
            placeholder: "",
            allowClear: true
        });
    </script>

<script>
    flatpickr("#dateRange", {
      mode: "range",
      dateFormat: "d/m/Y",  // dd/mm/yyyy format
      minDate: "today"      // Optional: prevent past date selection
    });
  </script>

    <script>
        $("#single2").select2({
            placeholder: "",
            allowClear: true
        });
        $("#multiple").select2({
            placeholder: "",
            allowClear: true
        });
    </script>


    <style>
        table {
            width: 100%;
        }

        .dataTables_wrapper .dataTables_paginate {
            float: right;
        }

        .arrow {
            color: red;
            font-size: 20px;
            font-weight: bold;
            margin: 0 8px;
        }
    </style>


    <!-- JavaScript for DataTable -->
    <script>
        $(document).ready(function() {
            // Initialize the DataTable
            var table = $('#example').DataTable({
                searching: false, // Disable search
                lengthChange: true, // Enable "Show entries" dropdown
                paging: true, // Enable pagination
                pageLength: 10, // Default page length
                lengthMenu: [3, 5, 10], // Dropdown options for page counts
                dom: '<"top"f>rt<"bottom"lp><"clear">', // Move dropdown to the bottom
                language: {
                    lengthMenu: '<label class="custom-dropdown">Show _MENU_ entries</label>',
                },
                ordering: false,
                columnDefs: [{
                    targets: 0, // S.No column
                    searchable: false,
                    orderable: false,
                    className: 'dt-body-center',
                    render: function(data, type, row, meta) {
                        return meta.row + 1; // Dynamically add serial numbers
                    },
                }, ],
            });

            // Function to add arrows to pagination buttons
            function addArrowsToPagination() {
                $(".dataTables_paginate .previous").html('<span class="arrow">←</span> Prev');
                $(".dataTables_paginate .next").html('Next <span class="arrow">→</span>');
            }

            // Apply pagination arrows
            addArrowsToPagination();

            // Row click event
            $('#example tbody').on('click', 'tr', function() {
                var rowData = table.row(this).data();
                console.log('Row data:', rowData);
                // alert('You clicked on ' + rowData[1] + '\'s row.');
            });
        });
    </script>


    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Patient Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">

                            <div class="col-lg-6 col-md-6 col-sm-1 modal_form">
                                <label for="PatientName">Patient Name</label>
                                <input type="text" class="w-100 comments" placeholder="Patient Name" name="Patient Name">
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-1 modal_form">
                                <label for="comments">Patient ID</label>
                                <input type="text" class="w-100 comments" placeholder="Enter Patient ID" name="comments">
                            </div>


                            <div class="col-lg-4 col-md-6 col-sm-1 modal_form">
                                <label for="comments">Gender</label>
                                <input type="text" class="w-100 comments" placeholder="Gender" name="comments">
                            </div>


                            <div class="col-lg-4 col-md-6 col-sm-1 modal_form">
                                <label for="comments">Age</label>
                                <input type="number" class="w-100 comments" placeholder="Age" name="Age">
                            </div>



                            <div class="col-lg-4 col-md-6 col-sm-1 modal_form">
                                <label for="comments">City</label>
                                <input type="text" class="w-100 comments" placeholder="City" name="City">
                            </div>


                            <div class="col-lg-12 col-md-6 col-sm-1 modal_form">
                                <label for="comments">Complaint</label>
                                <input type="text" class="w-100 comments" placeholder="Complaint" name="Complaint">
                            </div>


                            <div class="col-lg-6 col-md-6 col-sm-1 modal_form">
                                <label for="Date">Complaint</label>
                                <input type="date" class="w-100 comments" placeholder="Enter Patient ID" name="date">
                            </div>


                            <div class="col-lg-6 col-md-6 col-sm-1 modal_form">
                                <label for="Time">Time</label>
                                <input type="time" class="w-100 comments" placeholder="Enter Time" name="Time">
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-1 modal_form">
                                <label for="Patient Type">Patient Type</label>
                                <input type="text" class="w-100 comments" placeholder="Enter Patient Type" name="Time">
                            </div>


                            <div class="col-lg-6 col-md-6 col-sm-1 modal_form">
                                <label for="Patient Type">Mobile Number</label>
                                <input type="phone" class="w-100 comments" placeholder="Enter Mobile Number" name="Time">
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-1 modal_form">
                                <label for="Patient Type">Appointment Status</label>
                                <input type="text" class="w-100 comments" placeholder="Appointment Status" name="Time">
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modal_btn" data-dismiss="modal">Close</button>
                    <!-- <button type="button" class="btn btn-primary">Close</button> -->
                </div>
            </div>
        </div>
    </div>


</body>

</html>