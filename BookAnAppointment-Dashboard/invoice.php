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
          <h1>Invoice</h1>
        </div>

        <?php include 'nav.php'; ?>

        <div class="main-panel">
          <div class="content-wrapper">

            <section class="sct_001">
              <div class="container">
                <div class="invoic_1">
                  <h3>Invoice No. BILL001</h3>
                  <h3>05/09/2024</h3>
                </div>
                <div class="invoic_2">
                  <div class="invoic_logo">
                    <img src="assets/images/img_2/srh_logo-color-updated-2-1.webp" alt="">
                    <p class="H_addrss">D 103, XYZ Health Hospital, Opp. Town Hall,<br>Sardar Patel Road, Coimbatore - 641001</p>
                  </div>
                  <div class="invoic_name">
                    <h6>Bill To: Anitha M</h6>
                    <p class="H_addrss">
                      207, Prem Sagar Appt., Near Income Tax Office,<br>Ashram Road, Coimbatore - 641001
                    </p>
                    <div class="btn_compt">
                      <button class="invoic_btn">Completed</button>
                    </div>
                  </div>
                </div>
                <div class="invoic_table">
                  <table id="example" class="display responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                      <tr>
                        <th>S.No</th>
                        <th>Details</th>
                        <th>Quantity</th>
                        <th>Tax</th>
                        <th>Discount</th>
                        <th>Total</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr>
                        <td>01</td>
                        <td>Visiting Char</td>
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


                      <tr class="extra_cls">
                        <td>04</td>
                        <td>Other Charges</td>
                        <td>NA</td>
                        <td>8%</td>
                        <td>5%</td>
                        <td>Rs. 400</td>
                      </tr>



                    </tbody>

                  </table>
                  <hr class="tbl_hr">
                  <div class="total_cls">
                    <ul>
                      <li>Sub-Total Amount : <span>Rs. 4450</span></li>
                      <li>Discount (15%) : <span>Rs. 667.5</span></li>
                      <li>GST : <span>Rs. 450</span></li>
                    </ul>
                    <hr class="hr_01">
                    <h4>Total Amount : <span>Rs. 4232.5/-</span></h4>
                  </div>
                </div>
              </div>
              <div class="sc_btn">
                <button class="btn_1">
                  <img src="assets/images/img_2/Printer.svg" alt="Print">
                  <span>Print</span>
                </button>
                <button class="btn_2">
                  <img src="assets/images/img_2/Download.svg" alt="Download">
                  <span>Download</span>
                </button>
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

    .extra_cls {
      border-bottom: 1px solid #ddd;
    }

    #example_wrapper tr {
      background-color: #F6F6F6 !important;
    }
  </style>


  <!-- JavaScript for DataTable -->
  <script>
    $(document).ready(function() {
      // Initialize the DataTable
      var table = $('#example').DataTable({
        searching: false, // Disable search
        lengthChange: true, // Enable "Show entries" dropdown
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