<?php
// filepath: c:\xampp\htdocs\medistore\invoiceprint.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('constant/connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=80mm, initial-scale=1.0">
    <title>Invoice</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .invoice-box {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-size: 16px;
            line-height: 1.6;
        }
        .invoice-box h1 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #0056b3;
            text-align: center;
        }
        .company-info {
            text-align: center;
            margin-bottom: 30px;
        }
        .company-info p {
            margin: 5px 0;
            font-size: 16px;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .invoice-header .left, .invoice-header .right {
            font-size: 16px;
        }
        .invoice-header .right {
            text-align: right;
        }
        .invoice-box table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .invoice-box table th,
        .invoice-box table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .invoice-box table th {
            background-color: #0056b3;
            color: white;
            font-weight: bold;
        }
        .invoice-box table td {
            background-color: #f9f9f9;
        }
        .total-row {
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            margin-top: 30px;
            color: #777;
        }
        .footer .contact-info {
            font-size: 16px;
            color: #0056b3;
        }
        .blue-footer {
            background-color: #0056b3;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 14px;
            border-radius: 0 0 8px 8px;
        }
        .print-btn {
            display: block;
            margin: 20px auto 0 auto;
            padding: 10px 30px;
            background: #0056b3;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .print-btn:hover {
            background: #003d80;
        }
        @media print {
            body {
                background: #fff !important;
            }
            .print-btn {
                display: none !important;
            }
            .invoice-box {
                max-width: 80mm !important;
                width: 80mm !important;
                margin: 0 !important;
                padding: 10px !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                font-size: 12px !important;
            }
            .invoice-box h1 {
                font-size: 18px !important;
            }
            .company-info p,
            .invoice-header .left,
            .invoice-header .right,
            .footer,
            .footer .contact-info,
            .blue-footer {
                font-size: 10px !important;
            }
            .invoice-box table th,
            .invoice-box table td {
                padding: 4px !important;
                font-size: 10px !important;
            }
            .blue-footer {
                border-radius: 0 !important;
                padding: 6px !important;
            }
        }
    </style>
</head>
<body>
<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM orders WHERE delete_status = 0 AND id='$id'";
$result = $connect->query($sql);
foreach ($result as $row) { ?>

<button class="print-btn" onclick="window.print()">Print Invoice</button>

<div class="invoice-box">
    <h1>UMAR PHARMA</h1>
    <div class="company-info">
        <p>Canal Colony Depalpur</p>
        <p>Phone: +923241650955</p>
        <p>Email: umarpharma@gmail.com</p>
        <p>Website: umarpharma.com</p>
    </div>
    <div class="invoice-header">
        <div class="left">
            <p>Invoice #: <?php echo $row['uno']; ?></p>
            <p>Created: <?php echo $row['orderDate']; ?></p>
        </div>
        <div class="right">
            <p>Customer: <?php echo $row['clientName']; ?></p>
            <p>Phone No: <?php echo $row['clientContact']; ?></p>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Batch</th>
                <th>Exp Date</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql2 = "SELECT productName, total, rate, quantity FROM order_item WHERE lastid='$id'";
        $result2 = $connect->query($sql2);
        foreach ($result2 as $row2) {
            $stmt1 = "SELECT * FROM product WHERE product_id='" . $row2['productName'] . "'";
            $product_result = $connect->query($stmt1);
            foreach ($product_result as $product) {
        ?>
            <tr>
                <td><?php echo $product['product_name']; ?></td>
                <td><?php echo $product['bno']; ?></td>
                <td><?php echo $product['expdate']; ?></td>
                <td><?php echo $row2['quantity']; ?></td>
                <td><?php echo $row2['rate']; ?></td>
                <td><?php echo $row2['total']; ?></td>
            </tr>
        <?php 
            }
        }
        ?>
        </tbody>
    </table>
    <div class="total-row">
        <table class="total-table">
            <tr>
                <td><strong>Discount</strong></td>
                <td><strong><?php echo $row['discount']; ?></strong>%</td>
            </tr>
            <tr>
                <td><strong>GST (5%)</strong></td>
                <td><strong><?php echo $row['gstn']; ?></strong></td>
            </tr>
            <tr>
                <td><strong>Grand Total</strong></td>
                <td><strong><?php echo $row['grandTotalValue']; ?></strong></td>
            </tr>
            <tr>
                <td><strong>Payment Status</strong></td>
                <td>Paid</td>
            </tr>
        </table>
    </div>
    <div class="footer">
        <p>Software Created by Umar, Fahmeed, and Shahid</p>
        <p class="contact-info">Contact us: +923241650955</p>
    </div>
    <div class="blue-footer">
        <p>Thank you for shopping with us!</p>
    </div>
</div>
<?php } ?>
</body>
</html>
