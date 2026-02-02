<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment</title>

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        .dflx {
            display: flex;
            align-items: center;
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
                    <h1>Dashboard</h1>
                </div>
                
                <?php include 'nav.php'; ?>

            <div class="main-panel">
                <div class="content-wrapper">

                    <section class="section1 mb-3 mt-3">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="hospital.php"><div class="blue-box">
                                        <div class="flx">
                                            <div class="img_scr">
                                                <img src="assets/images/img_2/Hospital-1.svg" alt="">
                                                <span>
                                                    <h6>25</h6>
                                                </span>
                                            </div>
                                            <div class="img_scrs">
                                                <img src="assets/images/img_2/gp-26.svg" alt="">
                                                <span class="sp_two">+25%</span>
                                                <span class="sp_one">15 Days</span>
                                            </div>
                                        </div>
                                        <h3>Total Hospitals</h3>
                                    </div></a>
                                </div>

                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="doctors.php"><div class="ylw-box">
                                        <div class="flx">
                                            <div class="img_scr">
                                                <img src="assets/images/img_2/Stethoscope-1.svg" alt="">
                                                <span>
                                                    <h6>150</h6>
                                                </span>
                                            </div>
                                            <div class="img_scrs">
                                                <img src="assets/images/img_2/gp-26.svg" alt="">
                                                <span class="sp_two">+25%</span>
                                                <span class="sp_one">15 Days</span>
                                            </div>
                                        </div>
                                        <h3>Total Doctors</h3>
                                    </div></a>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="appointments.php"><div class="green-box">
                                        <div class="flx">
                                            <div class="img_scr">
                                                <img src="assets/images/img_2/Calendar-2.svg" alt="">
                                                <span>
                                                    <h6>350</h6>
                                                </span>
                                            </div>
                                            <div class="img_scrs">
                                                <img src="assets/images/img_2/gp-26.svg" alt="">
                                                <span class="sp_two">+25%</span>
                                                <span class="sp_one">15 Days</span>
                                            </div>
                                        </div>
                                        <h3>Total Appointments</h3>
                                    </div></a>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="billing.php"><div class="pink-box">
                                        <div class="flx">
                                            <div class="img_scr">
                                                <img src="assets/images/img_2/Revenue.svg" alt="">
                                                <span>
                                                    <h6>₹35.6L</h6>
                                                </span>
                                            </div>
                                            <div class="img_scrs">
                                                <img src="assets/images/img_2/gp-26.svg" alt="">
                                                <span class="sp_one">+25%</span>
                                                <span class="sp_one">15 Days</span>
                                            </div>
                                        </div>
                                        <h3>Total Revenue</h3>
                                    </div></a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="section2 mb-3 mt-3">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-7 mb-3">
                                    <div class="bar">
                                        <div class="hd1">
                                            <div class="hd0">
                                                <div class="hd2">
                                                    <h3>Total Patients Visit</h3>
                                                </div>
                                                <div class="hd4">
                                                    <span class="dflx">
                                                        <img src="assets/images/img_2/Ellipse1213.svg" alt="">&nbsp; 
                                                        Male
                                                    </span>
                                                    <span class="dflx">
                                                        <img src="assets/images/img_2/Ellipse121.svg" alt="">&nbsp;
                                                        Female
                                                    </span>
                                                    <span class="dflx">
                                                        <img src="assets/images/img_2/Ellips11.svg" alt="">&nbsp;
                                                        Other
                                                    </span>
                                                    <select name="cars" id="cars">
                                                        <option value="2023">2024</option>
                                                        <option value="2023">2023</option>
                                                        <option value="2022">2022</option>
                                                        <option value="2021">2021</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <canvas id="myChart" style="height: 200px;"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 mb-3">
                                    <div class="container">
                                        <div class="bar">
                                            <div class="h2d">
                                                <h3>Revenue Details</h3>
                                                <select name="cars" id="cars">
                                                    <option value="2023">Last 7 Days</option>
                                                    <option value="2023">Last 7 Days</option>
                                                    <option value="2023">Last 7 Days</option>
                                                    <option value="2023">Last 7 Days</option>
                                                </select>
                                            </div>
                                            <div class="h1d">
                                                <div class="hospital">
                                                    <div class="name">ABC Lorem Hospital</div>
                                                    <div class="progress-container">
                                                        <div class="progress-bar" style="width: 80%; background: #5cbf97;"></div>
                                                    </div>
                                                    <div class="value">25.33K</div>
                                                </div>
                                                <div class="hospital">
                                                    <div class="name">XYZ Health Hospital</div>
                                                    <div class="progress-container">
                                                        <div class="progress-bar" style="width: 70%; background: #3b68f0;"></div>
                                                    </div>
                                                    <div class="value">22.50K</div>
                                                </div>
                                                <div class="hospital">
                                                    <div class="name">Lorem Health Hospital</div>
                                                    <div class="progress-container">
                                                        <div class="progress-bar" style="width: 30%; background: #e0a03b;"></div>
                                                    </div>
                                                    <div class="value">9.50K</div>
                                                </div>
                                                <div class="hospital">
                                                    <div class="name">XX Health Hospital</div>
                                                    <div class="progress-container">
                                                        <div class="progress-bar" style="width: 28%; background: #f58ef5;"></div>
                                                    </div>
                                                    <div class="value">9.08K</div>
                                                </div>
                                                <div class="hospital">
                                                    <div class="name">Lorem Ipsum Hospital</div>
                                                    <div class="progress-container">
                                                        <div class="progress-bar" style="width: 25%; background: #f46e52;"></div>
                                                    </div>
                                                    <div class="value">8.15K</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </section>



                    <section class="section3 mb-3 mt-3">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-5 mb-3">
                                    <div class="bar">
                                        <div class="hd0">
                                            <div class="hd2">
                                                <h3>Patients by Department</h3>
                                            </div>
                                            <div class="hd4">
                                                <select name="cars" id="cars">
                                                    <option value="2023">2024</option>
                                                    <option value="2023">2023</option>
                                                    <option value="2022">2022</option>
                                                    <option value="2021">2021</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="catsc">
                                            <div id="multiSeriesPieChart"></div>
                                            <div class="subsc">
                                                <p><span class="sp1">&#x2022;</span> Cardiology - 75</p>
                                                <p><span class="sp2">&#x2022;</span> Orthopaedics - 30 </p>
                                                <p><span class="sp3">&#x2022;</span> Neurology - 10</p>
                                                <p><span class="sp4">&#x2022;</span> General Medicine - 125</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-7 mb-3">
                                    <div class="bar">
                                        <div class="hd0">
                                            <div class="hd2">
                                                <h3>Highest Appointments List</h3>
                                            </div>
                                            <div class="hd4">
                                                <select name="cars" id="cars">
                                                    <option value="2023">Last 7 Days</option>
                                                    <option value="2023">Last 7 Days</option>
                                                    <option value="2022">Last 7 Days</option>
                                                    <option value="2021">Last 7 Days</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="example" class="display responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Hospital ID</th>
                                                        <th>Hospital Name</th>
                                                        <th>Total Patients</th>
                                                        <th>Total Appointments</th>
                                                        <th>Revenue</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td>HSP001</td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>288</td>
                                                        <td>4500</td>
                                                        <td>22.50K</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>HSP002</td>
                                                        <td>ABC Lorem Hospital</td>
                                                        <td>300</td>
                                                        <td>4200</td>
                                                        <td>25.33K</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>HSP001</td>
                                                        <td>Lorem Ipsum Hospital</td>
                                                        <td>188</td>
                                                        <td>3800</td>
                                                        <td>8.15K</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>HSP004</td>
                                                        <td>Lorem Health Hospital</td>
                                                        <td>150</td>
                                                        <td>3400</td>
                                                        <td>9.08K</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>HSP005</td>
                                                        <td>XYZ Health Hospital</td>
                                                        <td>288</td>
                                                        <td>4500</td>
                                                        <td>22.50K</td>
                                                    </tr>
                                                    <!-- Add more rows as needed -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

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


    <!-- JavaScript for DataTable -->
    <script>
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
        const barCtx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                        label: 'Dataset 1',
                        data: [450, 870, 300, 700, 480, 880, 290, 650, 910, 320, 500, 780],
                        backgroundColor: 'blue',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    },
                    {
                        label: 'Dataset 2',
                        data: [600, 500, 550, 600, 540, 560, 490, 780, 870, 460, 580, 490],
                        backgroundColor: 'pink',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    },
                    {
                        label: 'Dataset 3',
                        data: [300, 600, 250, 1000, 320, 600, 320, 400, 600, 280, 620, 300],
                        backgroundColor: 'orange',
                        borderRadius: 10,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 400,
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