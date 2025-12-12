<?php 	

require_once 'core.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$valid['success'] = array('success' => false, 'messages' => array());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brandName = trim($_POST['brandName']);
    $brandStatus = intval($_POST['brandStatus']);

    if ($brandName && $brandStatus) {
        $stmt = $connect->prepare("INSERT INTO brands (brand_name, brand_active, brand_status) VALUES (?, 1, ?)");
        $stmt->bind_param("si", $brandName, $brandStatus);

        if ($stmt->execute()) {
            header("Location: ../brand.php?msg=success");
            exit;
        } else {
            // Show MySQL error for debugging
            die("MySQL Error: " . $stmt->error);
        }
    } else {
        header("Location: ../add-brand.php?msg=invalid");
        exit;
    }
} else {
    header("Location: ../add-brand.php");
    exit;
}
?>