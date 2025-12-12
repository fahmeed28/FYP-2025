<?php 
 require_once('./constant/connect.php');
?>

<div class="left-sidebar">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-devider"></li>
                <li class="nav-label">Home</li>
                <li>
                    <a href="dashboard.php" aria-expanded="false">
                        <i class="fa fa-tachometer"></i>Dashboard
                    </a>
                </li>

                <!-- Manufacturer -->
                <li>
                    <a class="has-arrow" href="#" aria-expanded="false">
                        <i class="fa fa-industry"></i>
                        <span class="hide-menu">Manufacturer</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="add-brand.php">Add Manufacturer</a></li>
                        <li><a href="brand.php">Manage Manufacturer</a></li>
                    </ul>
                </li>

                <!-- Categories -->
                <li>
                    <a class="has-arrow" href="#" aria-expanded="false">
                        <i class="fa fa-list"></i>
                        <span class="hide-menu">Categories</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="add-category.php">Add Category</a></li>
                        <li><a href="categories.php">Manage Categories</a></li>
                    </ul>
                </li>

                <!-- Medicine -->
                <li>
                    <a class="has-arrow" href="#" aria-expanded="false">
                        <i class="fa fa-medkit"></i>
                        <span class="hide-menu">Medicine</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="add-product.php">Add Medicine</a></li>
                        <li><a href="product.php">Manage Medicine</a></li>
                    </ul>
                </li>

                <!-- Invoices -->
                <li>
                    <a class="has-arrow" href="#" aria-expanded="false">
                        <i class="fa fa-file"></i>
                        <span class="hide-menu">Invoices</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="add-order.php">Add Invoice</a></li>
                        <li><a href="Order.php">Manage Invoices</a></li>
                    </ul>
                </li>

                <!-- Reports -->
                <li>
                    <a class="has-arrow" href="#" aria-expanded="false">
                        <i class="fa fa-flag"></i>
                        <span class="hide-menu">Reports</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="sales_report.php">Sales Report</a></li>
                    </ul>
                </li>

                <!-- AI Chatbot -->
                <li>
                    <a href="chatbot.php" aria-expanded="false">
                        <i class="fa fa-comments"></i>Ai Chatbot
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>