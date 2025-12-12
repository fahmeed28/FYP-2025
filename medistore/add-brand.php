<?php include('./constant/layout/head.php');?>
<?php include('./constant/layout/header.php');?>
<?php include('./constant/layout/sidebar.php');?>

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-primary">Add Manufacturer Management</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb"></ol>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8" style="margin-left: 10%;">
                <div class="card">
                    <div class="card-title">
                        <h4>Add Manufacturer</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
                            echo '<div class="alert alert-success">Brand added successfully!</div>';
                        } elseif (isset($_GET['msg']) && $_GET['msg'] == 'error') {
                            echo '<div class="alert alert-danger">Error adding brand!</div>';
                        } elseif (isset($_GET['msg']) && $_GET['msg'] == 'invalid') {
                            echo '<div class="alert alert-warning">Please fill all fields!</div>';
                        }
                        ?>
                        <form class="form-horizontal" method="POST" action="php_action/createBrand.php">
                            <div class="form-group">
                                <label>Brand Name</label>
                                <input type="text" name="brandName" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="brandStatus" class="form-control" required>
                                    <option value="">~~SELECT~~</option>
                                    <option value="1">Available</option>
                                    <option value="2">Not Available</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Brand</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./constant/layout/footer.php');?>



