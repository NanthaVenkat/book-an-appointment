<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment | Edit Hospital</title>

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
                    <h1>Hospitals</h1>
                </div>

                <?php include 'nav.php'; ?>

                <div class="main-panel">
                    <div class="content-wrapper">


                        <section class="sec_02" id="sec_02">
                            <div class="container">
                                <div class="justify-content-between row">
                                    <div class="col-lg-6 col-md-6 d-flex justify-content-start aton">
                                        <div class="img_lg">
                                            <img src="assets/images/img_2/Arrow.svg" alt="">
                                            <h4 class="mb-0">Edit Hospital</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>



                        <section class="sct_001">
                            <div class="container">
                                <div class="card p-4">
                                    <form class="form_1" id="form_1">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Hospital ID" class="lbl">Hospital ID</label>
                                                    <input type="text" class="form-control" id="Hospital_ID" placeholder="Hospital ID">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Hospital_Name" class="lbl">Hospital Name</label>
                                                    <input type="text" class="form-control" id="Hospital_Name" placeholder="Hospital Name">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Hospital_City" class="lbl">City</label>
                                                    <input type="text" class="form-control" id="Hospital_City" placeholder="City">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Hospital_Address" class="lbl">Address</label>
                                                    <input type="text" class="form-control" id="Hospital_Address" placeholder="Address">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Total_Speciality" class="lbl">Total Speciality</label>
                                                    <input type="text" class="form-control" id="Total_Speciality" placeholder="Total Speciality">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Total_Patients" class="lbl">Total Patients</label>
                                                    <input type="text" class="form-control" id="Total_Patients" placeholder="Total Patients">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Total_Doctors" class="lbl">Total Doctors</label>
                                                    <input type="number" class="form-control" id="Total_Doctors" placeholder="Total Doctors">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Joining_Date" class="lbl">Joining Date</label>
                                                    <input type="date" class="form-control d_icon" id="Joining_Date" placeholder="Joining Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Mobile_Number" class="lbl">Mobile Number</label>
                                                    <input type="phone" class="form-control" id="Mobile_Number" placeholder="Mobile Number">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Username" class="lbl">Username</label>
                                                    <input type="phone" class="form-control" id="Username" placeholder="Username">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Password" class="lbl">Password</label>
                                                    <input type="Password" class="form-control password_icon" id="Password" placeholder="Password">
                                                    <i class="toggle-password"><img src="assets/images/img_2/Group (3).svg" alt=""></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                    <label for="Confirm Password" class="lbl">Confirm Password</label>
                                                    <input type="Password" class="form-control password_icon" id="Confirm_Password" placeholder="Confirm Password">
                                                    <i class="toggle-password"><img src="assets/images/img_2/Group (3).svg" alt=""></i>
                                                </div>
                                            </div>
                                    </form>
                                    <div class="btn_block">
                                        <button type="submit" class="btn btn-primary clas">Cancel</button>
                                        <button type="submit" class="btn btn-primary upds">Update Hospital Details</button>
                                    </div>
                                </div>
                            </div>
                    </div>

                </div>
                </section>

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

    <script>
        $("#single").select2({
            placeholder: "Select a programming language",
            allowClear: true
        });
        $("#multiple").select2({
            placeholder: "Select a programming language",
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

        $(".toggle-password").click(function() {
            $(this).toggleClass("img");
            input = $(this).parent().find("input");
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    </script>

    <script>
        document.getElementById("Joining_Date").addEventListener("click", function() {
            this.showPicker();
        });
    </script>

    <style>
        /* Hide the default date picker icon in WebKit browsers (Chrome, Safari, Edge) */
        input[type="date"]::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
        }

        input[type="date"]::placeholder {
            background: #ffffff !important;
        }
    </style>

</body>

</html>