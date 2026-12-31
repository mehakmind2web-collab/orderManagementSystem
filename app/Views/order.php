<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="order-details-url" content="<?= base_url('orders/fetchOrderDetails') ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Dashboard</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="dashboard-page">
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
                <th>View Order Details</th>

                <th>Action</th>
            </tr>
        </thead>

        <tbody>
    <?php if (isset($getOrderListing['error'])): ?>

        <!-- Error modal will be handled separately -->

    <?php elseif (empty($getOrderListing)): ?>

        <tr>
            <td colspan="7">Please Add Orders .</td>        
        </tr>

    <?php else: ?>

        <?php foreach ($getOrderListing as $order): ?>

            <tr>
                <!-- Display order details here -->
                 <td><?= esc($order['order_number']) ?></td>
                 <td><?= esc($order['customer_name']) ?></td>
                 <td><?= esc($order['amount']) ?></td>
                <td>
    <?php if ($order['is_cancelled'] == 1): ?>
        Cancelled
    <?php else: ?>
        <?php
        switch ($order['status']):
            case 1: ?>
                New
                <?php break; ?>

            <?php case 2: ?>
                Paid
                <?php break; ?>

            <?php case 3: ?>
                Shipped
                <?php break; ?>

            <?php case 4: ?>
                Delivered
                <?php break; ?>

            <?php default: ?>
                Unknown status
        <?php endswitch; ?>
    <?php endif; ?>
</td>
                 <td><?= esc($order['created_at']) ?></td>
                <td>
                <button type="button"
                    class="view-details-btn"
                    data-order-id="<?= esc($order['id'], 'attr') ?>">
                        View Details
                </button>
</td>
                 <td>
    <a href="<?= base_url('orders/edit/' . $order['id']) ?>" class="edit-btn">
        Edit
    </a>

    <button type="button"
            class="delete-btn"
            data-order-id="<?= esc($order['id'], 'attr') ?>">
        Delete
    </button>
</td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>
</tbody>

    </table>

</div>
</div>

<!-- Order Details Modal -->
<div class="modal" id="orderDetailsModal">

    <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h2>Order Details</h2>

            <button type="button" class="close-modal">
                &times;
            </button>
        </div>

        <!-- Order Number -->
        <div class="order-info">
            <strong>Order Number:</strong>
            <span id="modalOrderNumber"></span>
        </div>

        <!-- Product Details -->
        <div class="product-details">
            <h3>Ordered Products</h3>

            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody id="modalProductList">
                    <!-- Products will be added dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Total Amount -->
        <div class="modal-total">
            <strong>Total Amount:</strong>
            <span id="modalTotalAmount"></span>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
            <button type="button" class="close-modal">
                Close
            </button>
        </div>

    </div>

</div>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>
</html>