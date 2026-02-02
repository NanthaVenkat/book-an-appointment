<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment | Hospitals</title>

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

    <!-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> -->

    <style>
        .pikr {
            display: flex;
            align-items: center;
            gap: 0px;
            background: #ffffff;
        }

        .select2-container--default .select2-selection--single {
            min-width: 190px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            left: 230px !important;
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

        input[type="date"]::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
        }
        @media screen and (max-width: 991px) { 
            .sec_02 {
                margin-top: 25px;
                overflow: auto;
                width: 98%;
            }
            .aton_1 {
                margin-left: 76%;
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
                <a class="navbar-brand brand-logo me-5" href=""><img src="assets/images/img_2/Group-475.svg" class="me-2" alt="logo" /></a>
                <a class="navbar-brand brand-logo-mini" href=""><img src="assets/images/img_2/BBit-logo-full-1.svg" alt="logo" /></a>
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

                                                <select id="single" class="js-states form-control">
                                                    <option>All Hospitals</option>

                                                </select>

                                            </div>

                                            <div class="col-lg-6 col-md-6 d-flex justify-content-end aton_1">

                                                <div class="d-flex dbtn gap-3">
                                                    <button type="button" class="btn btn-primary btn_primary"><img src="assets/images/img_2/Add.svg" alt="">Add Hospital</button>
                                                    <button class="xl_btn"><img class="xl" src="assets/images/img_2/Excel_App.svg" alt=""></button>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </section>



                                <section class="sct_1">
                                    <div class="row">

                                        <div class="">
                                            <table id="example" class="display responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Hospital ID</th>
                                                        <th>Hospital Name</th>
                                                        <th>City</th>
                                                        <th>Address</th>
                                                        <th>Speciality</th>
                                                        <th>Patients</th>
                                                        <th>Doctors</th>
                                                        <th>Joining Date </th>
                                                        <th>Mobile Number</th>
                                                        <th>Action</th>

                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr>
                                                        <td>01</td>
                                                        <td><a href="">HSP001</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>02</td>
                                                        <td><a href="">HSP002</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>03</td>
                                                        <td><a href="">HSP002</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>04</td>
                                                        <td><a href="">HSP003</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>05</td>
                                                        <td><a href="">HSP004</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>06</td>
                                                        <td><a href="">HSP005</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>07</td>
                                                        <td><a href="">HSP006</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>08</td>
                                                        <td><a href="">HSP007</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>09</td>
                                                        <td><a href="">HSP008</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
                                                            </div>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <td>10</td>
                                                        <td><a href="">HSP009</a></td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>Coimbatore</td>
                                                        <td>Lorem Ipsum, 5th street</td>
                                                        <td>25</td>
                                                        <td>350</td>
                                                        <td>85</td>
                                                        <td>05/09/2024</td>
                                                        <td>9876543210</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <img src="assets/images/img_2/trash_bin_trash.svg" alt="">
                                                                <img src="assets/images/img_2/Edit.svg" alt="">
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

            <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> -->

            <script src="https://cdn.datatables.net/1.10.9/js/jquery.dataTables.min.js"></script>

            <script>
                $("#single").select2({
                    placeholder: "All Hospitals",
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

</body>

</html>