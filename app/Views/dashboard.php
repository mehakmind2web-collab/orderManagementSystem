<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard </title>
  

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="dashboard-page">

<div class="dashboard-container">

    <!-- Sidebar -->

        <?= $this->include('sidebar') ?>



    <!-- Main Dashboard -->
    <div class="main-content">

        <div class="header">

            <h2>Dashboard</h2>

            <?php if (session()->get('user_type') == 2): ?>

                <span class="role">Admin</span>

            <?php else: ?>

                <span class="role">Client</span>

            <?php endif; ?>

        </div>


        <!-- Client Dashboard -->
        <?php if (session()->get('user_type') == 1): ?>

            <div class="stats-container">

                <div class="stat-card">
                    <h3>Total Products</h3>
                    <p>0</p>
                </div>

                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <p>0</p>
                </div>

            </div>

            <div class="table-container">

                <h3>Top 5 Products by Orders</h3>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th>Orders</th>
                            <th>Qty Sold</th>
                            <th>Stock</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="7">No products found</td>
                        </tr>
                    </tbody>
                </table>

            </div>

        <?php endif; ?>


        <!-- Admin Dashboard -->
        <?php if (session()->get('user_type') == 2): ?>

            <div class="stats-container">

                <div class="stat-card">
                    <h3>Total Products Sold</h3>
                    <p>0</p>
                </div>

                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <p>0</p>
                </div>

                <div class="stat-card">
                    <h3>Total Clients</h3>
                    <p>0</p>
                </div>

            </div>

            <div class="table-container">

                <h3>Top 5 Clients by Orders</h3>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th>Products</th>
                            <th>Orders</th>
                            <th>Qty Sold</th>
                            <th>Sales</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="7">No clients found</td>
                        </tr>
                    </tbody>
                </table>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>