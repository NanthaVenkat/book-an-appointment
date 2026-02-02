<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book an appointment | Billing</title>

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

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        .invoice-table td,
        .invoice-table th {
            padding: 15px 15px;
        }

        .invoice-head {
            border-bottom: 1px solid #DEDEDE;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;

            h1,
            span {
                display: inline-block;
                font-size: 20px;
                color: #303030;
                font-weight: 500;
            }
        }

        .invoice-body {
            .hospital-details {
                margin-bottom: 20px;

                img {
                    max-width: 280px;
                    margin-bottom: 10px;
                }

                address {
                    color: #9D9D9D;
                    font-size: 14px;
                    line-height: 1.8;
                }
            }

            .recipients-details {
                margin-bottom: 20px;

                text-align: right;

                h3 {
                    margin-bottom: 15px;
                    font-size: 20px;
                }

                address {
                    color: #9D9D9D;
                    font-size: 14px;
                    line-height: 1.8;
                }

                .invoice-status {
                    display: inline-block;
                    padding: 5px 10px;
                    background-color: #CCFFD0;
                    border-radius: 50px;
                }
            }

            .invoice-table {
                thead th {
                    background-color: #F6F6F6;
                    font-size: 14px;
                }

                tbody {
                    tr {
                        border-bottom: 1px solid #C7C7C7;
                    }

                    td {
                        font-size: 14px;
                    }
                }


                tfoot td {
                    font-size: 14px;
                    padding: 10px;
                }

                tfoot tr:last-child {
                    td:not(:first-child) {
                        font-size: 20px;
                        font-weight: 500;
                        border-top: 1px solid #C7C7C7;
                    }
                }
            }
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
                        <section class="invoive-section">
                            <div class="invoice-wrr bg-white rounded-2">
                                <div class="invoice-head">
                                    <h1>Invoice No. BILL001</h1>
                                    <span class="invoice-date">05/09/2024</span>
                                </div>
                                <div class="invoice-body p-4">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="hospital-details">
                                            <img src="../assets/images/img_2/xyz-hospital.png" alt="X Y Z Hospital">
                                            <address>
                                                D 103, XYZ Health Hospital, Opp. Town Hall,<br>Sardar Patel Road, Coimbatore - 641001
                                            </address>
                                        </div>

                                        <div class="recipients-details">
                                            <h3>Bill To: <span>Anitha M</span></h3>
                                            <address>
                                                207, Prem Sagar Appt., Near Income Tax Office,<br>Ashram Road, Coimbatore - 641001
                                            </address>
                                            <span class="invoice-status">Completed</span>
                                        </div>
                                    </div>
                                    <div class="border rounded-1 overflow-hidden">
                                        <table class="invoice-table w-100">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Service Details</th>
                                                    <th>Quantity</th>
                                                    <th>Tax</th>
                                                    <th>Discount</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td>Sub-Total Amount :</td>
                                                    <td>Rs. 4450</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td>Discount (15%) :</td>
                                                    <td>Rs. 667.5</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td>GST: </td>
                                                    <td>Rs. 450</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td>Total :</td>
                                                    <td>Rs. 4232.5/-</td>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <tr>
                                                    <td>01</td>
                                                    <td>Visiting Charges</td>
                                                    <td>NA</td>
                                                    <td>NA</td>
                                                    <td>5%</td>
                                                    <td>Rs. 250</td>
                                                </tr>

                                                <tr>
                                                    <td>02</td>
                                                    <td>Medicines</td>
                                                    <td>15</td>
                                                    <td>8%</td>
                                                    <td>5%</td>
                                                    <td>Rs. 1400</td>
                                                </tr>

                                                <tr>
                                                    <td>03</td>
                                                    <td>X-Ray</td>
                                                    <td>NA</td>
                                                    <td>NA</td>
                                                    <td>NA</td>
                                                    <td>Rs. 2400</td>
                                                </tr>

                                                <tr>
                                                    <td>04</td>
                                                    <td>Other Charges</td>
                                                    <td>NA</td>
                                                    <td>8%</td>
                                                    <td>5%</td>
                                                    <td>Rs: 400</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <footer class="mt-4">
                            <div class="pt-3 text-center"><p>Copyright © Developed by <a href="#" class="text-info">Bright Bridge</a> 2024</p></div>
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

</body>

</html>