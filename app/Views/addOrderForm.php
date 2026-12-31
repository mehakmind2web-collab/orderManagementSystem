<?php
$errors = session()->getFlashdata('errors') ?? [];
$placedOrderData = session()->getFlashdata('placedOrderData') ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="order-form-page">
<div class="form-container">

    <h2>Place Order</h2>

    <form action="<?= base_url('orders/placeOrder') ?>" method="post">

        <h3>Customer Details</h3>

        <label>Customer Name</label>
        <input type="text" name="customerName" value="<?= esc($placedOrderData['customerName'] ?? '') ?>" >
        <?php if (isset($errors['customerName'])): ?>
                <span class="error"><?= esc($errors['customerName']) ?></span>
            <?php endif; ?>

        <label>Delivery Address</label>
        <input name="addressOfCustomer" value="<?= esc($placedOrderData['addressOfCustomer'] ?? '') ?>" >
        <?php if (isset($errors['addressOfCustomer'])): ?>
        <span class="error"><?= esc($errors['addressOfCustomer']) ?></span>
        <?php endif; ?>

        <h3>Product Details</h3>

        <div id="product-container">

            <div class="product-row">




                <label>Select Product</label>


                <select name="productId[]" class="product" >

                <option value="">Select Product</option>

                <?php foreach ($productsNameAndPrice as $p): ?>

    

               

                <option value="<?= esc($p['id']) ?>"
                        data-price="<?= esc($p['price']) ?>"
                        <?= ($placedOrderData['productId'][0] ?? '') == $p['id'] ? 'selected' : '' ?>>

                        <?= esc($p['productName']) ?>

                </option>

                <?php endforeach; ?>

            </select>
            <?php if (isset($errors['productId.0'])): ?>
            <span class="error"><?= esc($errors['productId.0']) ?></span>
            <?php endif; ?>
            




                <label>Quantity</label>
                <input class="quantity"
                type="number"
                       name="quantityOfProduct[]"
                       value="<?= esc($placedOrderData['quantityOfProduct'][0] ?? 1) ?>"
                       >
                        <?php if (isset($errors['quantityOfProduct.0'])): ?>
                            <span class="error"><?= esc($errors['quantityOfProduct.0']) ?></span>
                        <?php endif; ?>

                <label>Unit Price</label>
                <input type="text" class="price" readonly>

                <label>Subtotal</label>
                <input type="text" class="subtotal" readonly>

                <button type="button" class="remove-product">
                    Remove
                </button>

            </div>

        </div>

        <button type="button" id="addProduct">
            + Add Product
        </button>

        <h3>Total Amount</h3>

        <input type="text" id="totalAmount" readonly>

        <button type="submit">Place Order</button>

        <a href="<?= base_url('orders') ?>">Cancel</a>

    </form>

</div>
<script src="<?= base_url('assets/js/script.js') ?>"></script>

</body>
</html>