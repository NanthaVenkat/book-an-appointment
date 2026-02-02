<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment</title>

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        .dflx {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
        }

        .color-circle {
            display: inline-block;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .bar.set-height {
            max-height: 365px;
            overflow: auto;
        }

        @media screen and (min-width: 1200px) and (max-width: 1289px) {
            .subsc p {
                font-size: 12px;
            }

            .pink-box h6 {
                font-size: 15px;
            }

            .green-box h6 {
                font-size: 15px;
            }

            .ylw-box h6 {
                font-size: 18px;
            }

            .section2 h3 {
                font-size: 15px;
            }

            .name {
                font-size: 12px;
            }

            .value {
                font-size: 12px;
            }

            #multiSeriesPieChart {
                margin-left: -40px;
            }

            .catsc {
                justify-content: space-evenly;
            }

            .subsc p {
                font-size: 11px;
            }

            .section3 h3 {
                font-size: 15px;
            }

            .dflx {
                font-size: 12px;
            }

            span.sp_one {
                font-size: 10px;
            }
        }

        .appointment-list {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 10px 0;

            .initial {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                color: #fff;
                font-size: 22px;
                margin-right: 15px;
            }

            .name-wrr {
                h4 {
                    color: #303030;
                    font-weight: 500;
                    font-size: 14px;
                }

                p {
                    color: #797979;
                    margin-bottom: 0;
                    font-size: 12px;
                }
            }

            &>p {
                color: #797979;
                margin-left: auto;
            }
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

        table.dataTable tbody th,
        table.dataTable tbody td {
            padding: 10px 10px;
            font-size: 13px;
            font-weight: 500;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            padding: 10px 10px;
            color: #303030;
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
                    <h1>Dashboard</h1>
                </div>

                <?php include 'nav.php'; ?>

                <div class="main-panel">
                    <div class="content-wrapper">

                        <section class="section1 mb-3 mt-3">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="appointments.php">
                                            <div class="blue-box">
                                                <div class="flx">
                                                    <div class="img_scr">
                                                        <img src="../assets/images/img_2/Hospital-1.svg" alt="">
                                                        <span>
                                                            <h6>25</h6>
                                                        </span>
                                                    </div>
                                                    <div class="img_scrs">
                                                        <img src="../assets/images/img_2/gp-26.svg" alt="">
                                                        <span class="sp_two">+25%</span>
                                                        <span class="sp_one">15 Days</span>
                                                    </div>
                                                </div>
                                                <h3>Total Hospitals</h3>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="patients.php">
                                            <div class="ylw-box">
                                                <div class="flx">
                                                    <div class="img_scr">
                                                        <img src="../assets/images/img_2/Stethoscope-1.svg" alt="">
                                                        <span>
                                                            <h6>150</h6>
                                                        </span>
                                                    </div>
                                                    <div class="img_scrs">
                                                        <img src="../assets/images/img_2/gp-26.svg" alt="">
                                                        <span class="sp_two">+25%</span>
                                                        <span class="sp_one">15 Days</span>
                                                    </div>
                                                </div>
                                                <h3>Total Doctors</h3>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="doctors.php">
                                            <div class="green-box">
                                                <div class="flx">
                                                    <div class="img_scr">
                                                        <img src="../assets/images/img_2/Calendar-2.svg" alt="">
                                                        <span>
                                                            <h6>350</h6>
                                                        </span>
                                                    </div>
                                                    <div class="img_scrs">
                                                        <img src="../assets/images/img_2/gp-26.svg" alt="">
                                                        <span class="sp_two">+25%</span>
                                                        <span class="sp_one">15 Days</span>
                                                    </div>
                                                </div>
                                                <h3>Total Appointments</h3>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="doctors.php">
                                            <div class="pink-box">
                                                <div class="flx">
                                                    <div class="img_scr">
                                                        <img src="../assets/images/img_2/Revenue.svg" alt="">
                                                        <span>
                                                            <h6>₹35.6L</h6>
                                                        </span>
                                                    </div>
                                                    <div class="img_scrs">
                                                        <img src="../assets/images/img_2/gp-26.svg" alt="">
                                                        <span class="sp_one">+25%</span>
                                                        <span class="sp_one">15 Days</span>
                                                    </div>
                                                </div>
                                                <h3>Total Revenue</h3>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="section2 mb-3 mt-3">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-5 mb-3">
                                        <div class="bar set-height mb-4">
                                            <div class="hd1">
                                                <div class="hd0">
                                                    <div class="hd2 d-flex align-items-center justify-content-between w-100 pt-0">
                                                        <h3 class="mb-0">Appointment List</h3>

                                                        <select name="cars" id="cars">
                                                            <option value="2023">Today</option>
                                                            <option value="2023">Yesterday</option>
                                                            <option value="2022">Last 15 days</option>
                                                            <option value="2021">This Month</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="appointment-list-wrr">
                                                    <div class="appointment-list">
                                                        <div class="initial" style="background-color: #66C3E5;">S</div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                        <p class="date">05/09/2024</p>
                                                    </div>

                                                    <div class="appointment-list">
                                                        <div class="initial" style="background-color: #24D2B5;">S</div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                        <p class="date">05/09/2024</p>
                                                    </div>

                                                    <div class="appointment-list">
                                                        <div class="initial" style="background-color: #FFA666;">S</div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                        <p class="date">05/09/2024</p>
                                                    </div>

                                                    <div class="appointment-list">
                                                        <div class="initial" style="background-color: #8892F4;">S</div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                        <p class="date">05/09/2024</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bar set-height">
                                            <div class="hd1">
                                                <div class="hd0">
                                                    <div class="hd2 d-flex align-items-center justify-content-between w-100 pt-0">
                                                        <h3 class="mb-0">Top Booking Doctors</h3>

                                                        <select name="cars" id="cars">
                                                            <option value="2023">Today</option>
                                                            <option value="2023">Yesterday</option>
                                                            <option value="2022">Last 15 days</option>
                                                            <option value="2021">This Month</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="appointment-list-wrr">
                                                    <div class="appointment-list">
                                                        <div class="doctor-imgaes me-3"><img src="../assets/images/img_2/Group14.png" alt="DR S Balaji"></div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                    </div>

                                                    <div class="appointment-list">
                                                        <div class="doctor-imgaes me-3"><img src="../assets/images/img_2/Group14.png" alt="DR S Balaji"></div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                    </div>

                                                    <div class="appointment-list">
                                                        <div class="doctor-imgaes me-3"><img src="../assets/images/img_2/Group14.png" alt="DR S Balaji"></div>
                                                        <div class="name-wrr">
                                                            <h4>Sunil Joshi</h4>
                                                            <p>Cardiology- Dr. Lorem Ipsum</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 mb-3">
                                        <div class="container h-100">
                                            <div class="bar">
                                                <div class="hd1">
                                                    <div class="hd0 flex-column w-100">
                                                        <div class="hd2 align-items-center w-100">
                                                            <h3 class="mb-0">Total Patients Visit</h3>
                                                            <select name="cars" id="cars">
                                                                <option value="2023">2024</option>
                                                                <option value="2023">2023</option>
                                                                <option value="2022">2022</option>
                                                                <option value="2021">2021</option>
                                                            </select>
                                                        </div>
                                                        <div class="hd4 w-100 justify-content-between">
                                                            <span class="dflx">
                                                                <span class="color-circle" style="background-color: #459E26;"></span>
                                                                Approved Appointment
                                                            </span>
                                                            <span class="dflx">
                                                                <span class="color-circle" style="background-color: #E3AC18;"></span>
                                                                Pending Appointment
                                                            </span>
                                                            <span class="dflx">
                                                                <span class="color-circle" style="background-color: #0361D0;"></span>
                                                                Total Appointment
                                                            </span>
                                                            <span class="dflx">
                                                                <span class="color-circle" style="background-color: #C935BA;"></span>
                                                                Revenue
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <canvas id="myChartAdmin" class="mt-4"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

        $(document).ready(function() {
            // Initialize the DataTable
            var table = $('#example').DataTable({
                searching: false, // Disable search
                lengthChange: false, // Enable "Show entries" dropdown
                paging: false, // Enable pagination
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

    <script>
        const barCtxTwo = document.getElementById('myChartAdmin').getContext('2d');
        const myChart = new Chart(barCtxTwo, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                        label: 'Dataset 1',
                        data: [60, 100, 90, 20, 60, 100, 90, 20, 49, 80, 110, 60],
                        backgroundColor: '#459E26',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    },
                    {
                        label: 'Dataset 2',
                        data: [49, 80, 110, 60, 50, 30, 60, 80, 110, 60, 50, 30],
                        backgroundColor: '#E3AC18',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    },
                    {
                        label: 'Dataset 3',
                        data: [50, 30, 60, 80, 49, 80, 110, 60, 80, 49, 80, 110],
                        backgroundColor: '#0361D0',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    },
                    {
                        label: 'Dataset 4',
                        data: [65, 70, 66, 120, 60, 100, 90, 20, 49, 80, 110, 60],
                        backgroundColor: '#C935BA',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 40,
                            callback: function(value) {
                                return value === 0 ? '' : value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <script>
        var options = {
            series: [44, 55, 67, 83],
            chart: {
                height: 350,
                type: 'radialBar',
                borderRadius: 10,
            },
            plotOptions: {
                radialBar: {
                    dataLabels: {
                        name: {
                            fontSize: '1px',
                        },
                        value: {
                            fontSize: '10px',
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            formatter: function(w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            }
                        }
                    },
                    track: {
                        strokeWidth: '90%',
                        margin: 8,
                        borderRadius: 10,
                    },
                    hollow: {
                        margin: 15,
                        size: '50%',
                        borderRadius: 10,
                    },
                    stroke: {
                        lineCap: 'round',
                        borderRadius: 10,
                    }
                }
            },
            labels: ['Cardiology', 'Orthopaedics', 'Neurology', 'General Medicine'],
        };

        var chart = new ApexCharts(document.querySelector("#multiSeriesPieChart"), options);
        chart.render();
    </script>

</body>

</html>