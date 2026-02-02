<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment | Add Hospital</title>

    <link rel="stylesheet" href="../assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">

    <link rel="stylesheet" href="../assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/js/select.dataTables.min.css">

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="shortcut icon" href="../assets/images/img_2/BBit-logo-full-1.svg" />

    <link rel="stylesheet" href="../assets/css/table.css">

    <style>
        .file {
            display: none;
        }

        .file-name {
            line-height: 30px;
            padding: 5px 15px;
            font-size: 15px;
            color: #303030;
            border-radius: 0;
            border: 0;
        }

        .cusfile-input {
            .btn {
                border: none;
                border-radius: 0;
                background-color: #D3E7FF;
                color: #0361D0;

                &:hover {
                    background: #2a64ad;
                    color: #fff;
                }
            }
        }

        .adi-btn,
        .adi-btn:hover {
            border: 1px solid #0361D0;
        }

        /* Hide the default date picker icon in WebKit browsers (Chrome, Safari, Edge) */
        input[type="date"]::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
        }

        input[type="date"]::placeholder {
            background: #ffffff !important;
        }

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

</head>

<body>
    <div class="container-scroller">

        <!-- partial:partials/_navbar.html -->
        <nav class="navbar col-lg-12 col-12 p-10 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
                <a class="navbar-brand brand-logo me-5" href="index.php"><img src="../assets/images/img_2/Group-475.svg" class="me-2" alt="logo" /></a>
                <a class="navbar-brand brand-logo-mini" href="index.php"><img src="../assets/images/img_2/BBit-logo-full-1.svg" alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class=""><img src="../assets/images/img_2/Menu.svg" alt=""></span>
                </button>
                <div class="header_txt">
                    <h1>Invoice</h1>
                </div>

                <?php include 'nav.php'; ?>

                <div class="main-panel">
                    <div class="content-wrapper">

                        <section class="sec_02" id="sec_02">
                            <div class="container">
                                <div class="justify-content-between row">
                                    <div class="col-lg-6 col-md-6 d-flex justify-content-start aton">
                                        <div class="img_lg">
                                            <img src="../assets/images/img_2/Arrow.svg" alt="">
                                            <h4 class="mb-0">Add New Invoice</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="mt-4">
                            <div class="container">
                                <form class="form_1" id="form_1">
                                    <div class="card p-4 pb-0 rounded-2 mb-3">
                                        <div class="row">
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="invoiceNumber" class="lbl">Invoice Number</label>
                                                    <input type="text" class="form-control" id="invoiceNumber" placeholder="Enter Invoice Number">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="Joining_Date" class="lbl">Date</label>
                                                    <input type="date" class="form-control d_icon" id="Joining_Date">
                                                </div>
                                            </div>
                                            <!-- <div class="col-12 col-md-4">
                                                    <div class="form-group">
                                                        <label for="hospitalLogo" class="lbl">Hospital Logo</label>
                                                        <input type="file" class="form-control" id="hospitalLogo" placeholder="Upload Image">
                                                    </div>
                                                </div> -->
                                            <div class="col-12 col-md-4 d-flex justify-content-center cusfile-input align-items-start flex-column">
                                                <div class="form-group">
                                                    <label for="hospitalLogo" class="lbl">Hospital Logo</label>
                                                    <input type="file" name="file" id="file" class="file">
                                                    <div class="d-flex w-100 form-control p-0 overflow-hidden">
                                                        <input type="text" name="file-name" id="file-name" class="file-name w-100" placeholder="Upload Image" readonly="readonly">
                                                        <input type="button" class="btn" value="Browse Now">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-8">
                                                <div class="form-group">
                                                    <label for="hospitalAddress" class="lbl">Hospital Address</label>
                                                    <input type="text" class="form-control" id="hospitalAddress" placeholder="Enter Hospital Address">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="patientName" class="lbl">Patient Name</label>
                                                    <input type="text" class="form-control" id="patientName" placeholder="Enter Patient Name">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-8">
                                                <div class="form-group">
                                                    <label for="patientAddress" class="lbl">Patient Address</label>
                                                    <input type="text" class="form-control" id="patientAddress" placeholder="Enter Patient Address">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="statusInput" class="lbl">Payment Status</label>
                                                    <select name="Status" id="statusInput" class="form-control py-3">
                                                        <option value="" disabled selected>Choose status</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card p-4 rounded-2 mb-4">
                                        <div class="row">
                                            <div class="col-12 col-md-8">
                                                <div class="form-group">
                                                    <label for="serviceDetails" class="lbl">Service Detail</label>
                                                    <input type="text" class="form-control" id="serviceDetails" placeholder="Enter Service Name">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="quantityInput" class="lbl">Quantity</label>
                                                    <input type="text" class="form-control" id="quantityInput" placeholder="Enter Quantity">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="taxInput" class="lbl">Tax </label>
                                                    <input type="text" class="form-control" id="taxInput" placeholder="Enter Tax">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="discountInput" class="lbl">Discount</label>
                                                    <input type="text" class="form-control" id="discountInput" placeholder="Enter Discount">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label for="totalInput" class="lbl">Total</label>
                                                    <input type="text" class="form-control" id="totalInput" placeholder="Enter Total Amount">
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <button class="btn adi-btn">+ Add New Item</button>
                                        </div>
                                    </div>
                                    <div class="btn_block">
                                        <button type="submit" class="btn btn-primary clas">Cancel</button>
                                        <button type="submit" class="btn btn-primary upds">Save</button>
                                    </div>
                                </form>
                            </div>
                        </section>

                        <footer class="mt-4">
                            <div class="pt-3 text-center">
                                <p>Copyright © Developed by <a href="#" class="text-info">Bright Bridge</a> 2024</p>
                            </div>
                        </footer>

                    </div>

                </div>
            </div>

    </div>

    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>

    <script src="../assets/vendors/chart.js/chart.umd.js"></script>
    <script src="../assets/vendors/datatables.net/jquery.dataTables.js"></script>

    <script src="../assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script>
    <script src="../assets/js/dataTables.select.min.js"></script>

    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/template.js"></script>
    <script src="../assets/js/settings.js"></script>
    <script src="../assets/js/todolist.js"></script>

    <script src="../assets/js/jquery.cookie.js" type="text/javascript"></script>
    <script src="../assets/js/dashboard.js"></script>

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

        // custom file 
        $(document).ready(function() {
            $('.btn').on('click', function() {
                $('.file').trigger('click');
            });

            $('.file').on('change', function() {
                var fileName = $(this)[0].files[0].name;
                $('#file-name').val(fileName);
            });
        })

        // <!-- JavaScript for DataTable -->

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

        document.getElementById("Joining_Date").addEventListener("click", function() {
            this.showPicker();
        });
    </script>

</body>

</html>