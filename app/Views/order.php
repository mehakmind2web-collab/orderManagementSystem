<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Dashboard</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/order.css') ?>">
</head>

<body>
<div class="dashboard-container">

    <!-- Sidebar -->
      <?= $this->include('sidebar') ?>
<div class="main-content">

    <div class="header">
        <h2>Orders Dashboard</h2>

        <a href="<?= base_url('orders/addOrder') ?>" class="add-btn">Add Order</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order Number</th>
                <th>Customer Name</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>
        </thead>

        

    </table>

</div>
</div>


</body>
</html>