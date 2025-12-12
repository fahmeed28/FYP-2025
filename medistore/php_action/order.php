<?php 	

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {	
    $uno = $_POST['uno'];
    $orderDate = $_POST['orderDate'];
    $clientName = $_POST['clientName'];
    $clientContact = $_POST['clientContact'];
    $subTotal = $_POST['subTotalValue'];
    $totalAmount = $_POST['totalAmountValue'];
    $discount = $_POST['discount'];
    $grandTotalValue = $_POST['grandTotalValue'];
    $gstn = $_POST['gstn'];
    $paid = $_POST['paid'];
    $dueValue = $_POST['dueValue'];
    $paymentType = $_POST['paymentType'];
    $paymentStatus = $_POST['paymentStatus'];
    $paymentPlace = $_POST['paymentPlace'];

    $sql = "INSERT INTO orders (uno, orderDate, clientName, gstn, clientContact, subTotal, totalAmount, discount, grandTotalValue, paid, dueValue, paymentType, paymentStatus, paymentPlace) 
            VALUES ('$uno', '$orderDate', '$clientName', '$gstn', '$clientContact', '$subTotal', '$totalAmount', '$discount', '$grandTotalValue', '$paid', '$dueValue', '$paymentType', '$paymentStatus', '$paymentPlace')";

    if($connect->query($sql) === TRUE) {
        $lastid = mysqli_insert_id($connect);
        $productCount = count($_POST['productName']);
        for ($i = 0; $i < $productCount; $i++) {
            $added_date = date('Y-m-d');
            $productName = $_POST['productName'][$i];
            $quantity = $_POST['quantity'][$i];
            $rateValue = $_POST['rateValue'][$i];
            $totalValue = $_POST['totalValue'][$i];

            $sql1 = "INSERT INTO order_item (productName, quantity, rate, total, lastid, added_date) 
                     VALUES ('$productName', '$quantity', '$rateValue', '$totalValue', '$lastid', '$added_date')";
            $connect->query($sql1);
        }
        $valid['success'] = true;
        $valid['messages'] = "Successfully Added";
        header('Location: ../invoiceprint.php?id=' . $lastid);	
        exit;
    } else {
        $valid['success'] = false;
        $valid['messages'] = "Error while adding the members";
        header('location:../add-order.php');
        exit;
    }

    $connect->close();
    echo json_encode($valid);
} // /if $_POST