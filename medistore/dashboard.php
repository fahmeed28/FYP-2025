<?php //error_reporting(1); ?>
<?php
include('./constant/layout/head.php');
include('./constant/layout/header.php');
include('./constant/layout/sidebar.php');

// Fetch counts for dashboard cards
$lowStockSql = "SELECT * FROM product WHERE status = 1";
$lowStockQuery = $connect->query($lowStockSql);
$countLowStock = $lowStockQuery->num_rows;

$lowStockSql1 = "SELECT * FROM brands WHERE brand_status = 1";
$lowStockQuery1 = $connect->query($lowStockSql1);
$countLowStock1 = $lowStockQuery1->num_rows;

$date = date('Y-m-d');
$lowStockSql3 = "SELECT * FROM product WHERE expdate < '$date' AND status = 1";
$lowStockQuery3 = $connect->query($lowStockSql3);
$countLowStock3 = $lowStockQuery3->num_rows;

$lowStockSql2 = "SELECT * FROM orders WHERE delete_status = 0";
$lowStockQuery2 = $connect->query($lowStockSql2);
$countLowStock2 = $lowStockQuery2->num_rows;
?>

<style type="text/css">
    .ui-datepicker-calendar {
        display: none;
    }
</style>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <!-- Total Medicine Card -->
            <div class="col-md-6 dashboard">
                <div class="card" style="background: #2BC155 ">
                    <div class="media widget-ten">
                        <div class="media-left meida media-middle">
                            <span><i class="ti-agenda"></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2 class="color-white"><?php echo $countLowStock; ?></h2>
                            <a href="product.php"><p class="m-b-0">Total Medicine</p></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Total Manufacturer Card -->
            <div class="col-md-6 dashboard">
                <div class="card" style="background:#A02CFA ">
                    <div class="media widget-ten">
                        <div class="media-left meida media-middle">
                            <span><i class="ti-widget"></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2 class="color-white"><?php echo $countLowStock1; ?></h2>
                            <a href="brand.php"><p class="m-b-0">Total Manufacturer</p></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Total Invoices Card -->
            <div class="col-md-6 dashboard">
                <div class="card" style="background-color: #F94687 ">
                    <div class="media widget-ten">
                        <div class="media-left meida media-middle">
                            <span><i class="ti-vector"></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2 class="color-white"><?php echo $countLowStock2; ?></h2>
                            <a href="Order.php"><p class="m-b-0">Total Invoices</p></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Total Expired Medicine Card -->
            <div class="col-md-6 dashboard">
                <div class="card" style="background-color: #FFBC11 ">
                    <div class="media widget-ten">
                        <div class="media-left meida media-middle">
                            <span><i class="ti-agenda"></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2 class="color-white"><?php echo $countLowStock3; ?></h2>
                            <a href="product.php"><p class="m-b-0">Total Expired Medicine</p></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Wise Invoice Table -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <strong class="card-title">User Wise Invoice</strong>
                    <div class="table-responsive m-t-40">
                        <table id="myTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Utilization Date</th>
                                    <th>Client Name</th>
                                    <th>Contact</th>
                                    <th>Invoice Print</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT uno, orderDate, clientName, clientContact, paymentStatus, id FROM orders WHERE delete_status = 0";
                                $result = $connect->query($sql);
                                $no = 0;
                                foreach ($result as $row) {
                                    $no += 1;
                                    ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?php echo $row['orderDate'] ?></td>
                                        <td><?php echo $row['clientName'] ?></td>
                                        <td><?php echo $row['clientContact'] ?></td>
                                        <td>
                                            <!-- <?php
                                            // if ($row['paymentStatus'] == 1) {
                                            //     echo "<label class='label label-success'><h4>Full Payment</h4></label>";
                                            // } else if ($row['paymentStatus'] == 2) {
                                            //     echo "<label class='label label-danger'><h4>Advance Payment</h4></label>";
                                            // } else {
                                            //     echo "<label class='label label-warning'><h4>No Payment</h4></label>";
                                            // }
                                            ?> -->
                                            <a href="invoiceprint.php?id=<?php echo $row['id']?>" ><button type="button" class="btn btn-xs btn-success" ><i class="fa fa-print"></i></button></a>
                                        </td>
                                        
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <div class="col-md-6">
                <div id="myChart" style="width:100%; max-width:600px; height:500px;"></div>
            </div>
            <div class="col-md-6">
                <div id="myChart1" style="width:100%; max-width:600px; height:500px;"></div>
            </div>
        </div>

        <?php
        // Prepare data for charts
        $qqq = "SELECT * FROM product WHERE status ='1'";
        $result = $connect->query($qqq);
        $a = $b = '';
        foreach ($result as $row) {
            $a .= $row["product_name"] . ',';
            $b .= $row["quantity"] . ',';
        }
        $am = explode(",", $a, -1);
        $amm = explode(",", $b, -1);
        $cnt = count($am);
        $datavalue1 = '';
        for ($i = 0; $i < $cnt; $i++) {
            $datavalue1 .= "['" . $am[$i] . "'," . $amm[$i] . "],";
        }
        ?>

        <script>
            google.charts.load('current', {'packages':['corechart']});
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                var data = google.visualization.arrayToDataTable([ ['Medicine', 'Quantity'],<?php echo $datavalue1;?>]);
                var options = {
                    title:'Medicine Stock',
                    is3D:true
                };
                var chart = new google.visualization.PieChart(document.getElementById('myChart'));
                chart.draw(data, options);

                var chart1 = new google.visualization.BarChart(document.getElementById('myChart1'));
                chart1.draw(data, options);
            }
        </script>
    </div>
</div>

<?php include ('./constant/layout/footer.php'); ?>
<script>
    $(function(){
        $(".preloader").fadeOut();
    })
</script>