<?php include('./constant/layout/head.php'); ?>
<?php include('./constant/layout/header.php'); ?>
<?php include('./constant/layout/sidebar.php'); ?>

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-primary">Datewise Expiry Medicine Report Management</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item active">>Datewise Report</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8" style="margin-left: 10%;">
                <div class="card">
                    <div class="card-title"></div>
                    <div id="add-brand-messages"></div>
                    <div class="card-body">
                        <div class="input-states">
                            <form class="form-horizontal" action="getproductreport.php" method="post" id="getOrderReportForm">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-sm-3 control-label">Start Date</label>
                                        <div class="col-sm-9">
                                            <input type="date" class="form-control" id="startDate" name="startDate" placeholder="Start Date" />
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-sm-3 control-label">End Date</label>
                                        <div class="col-sm-9">
                                            <input type="date" class="form-control" id="endDate" name="endDate" placeholder="End Date" />
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" id="generateReportBtn" class="btn btn-primary btn-flat m-b-30 m-t-30">Generate Report</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize date pickers for start and end date
        $("#startDate").datepicker({
            dateFormat: "yy-mm-dd"
        });
        $("#endDate").datepicker({
            dateFormat: "yy-mm-dd"
        });

        // Form submission using AJAX
        $("#getOrderReportForm").unbind('submit').bind('submit', function() {
            var startDate = $("#startDate").val();
            var endDate = $("#endDate").val();

            // Validate the form inputs
            if (startDate == "" || endDate == "") {
                if (startDate == "") {
                    $("#startDate").closest('.form-group').addClass('has-error');
                    $("#startDate").after('<p class="text-danger">The Start Date is required</p>');
                } else {
                    $(".form-group").removeClass('has-error');
                    $(".text-danger").remove();
                }

                if (endDate == "") {
                    $("#endDate").closest('.form-group').addClass('has-error');
                    $("#endDate").after('<p class="text-danger">The End Date is required</p>');
                } else {
                    $(".form-group").removeClass('has-error');
                    $(".text-danger").remove();
                }
            } else {
                $(".form-group").removeClass('has-error');
                $(".text-danger").remove();

                var form = $(this);

                // AJAX request to generate the report
                $.ajax({
                    url: form.attr('action'),
                    type: form.attr('method'),
                    data: form.serialize(),
                    dataType: 'html', // Expecting HTML response
                    success: function(response) {
                        // Open the report in a new window
                        var mywindow = window.open('', 'Rupee Invoice System', 'height=400,width=600');
                        mywindow.document.write('<html><head><title>Order Report Slip</title>');
                        mywindow.document.write('</head><body>');
                        mywindow.document.write(response); // Assuming the server returns HTML content
                        mywindow.document.write('</body></html>');

                        mywindow.document.close(); // necessary for IE >= 10
                        mywindow.focus(); // necessary for IE >= 10

                        mywindow.print(); // Trigger the print dialog
                        mywindow.close(); // Close the window after printing
                    }, // /success
                    error: function(xhr, status, error) {
                        alert('An error occurred: ' + error);
                    }
                }); // /ajax
            }

            return false; // Prevent default form submission
        });
    });
</script>

<?php include('./constant/layout/footer.php'); ?>
