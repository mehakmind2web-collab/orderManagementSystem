<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/addOrderForm.css') ?>">
</head>
<body>

<div class="form-container">

    <h2>Place Order</h2>

    <form action="<?= base_url('orders/placeOrder') ?>" method="post">


        <h3>Customer Details</h3>

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Delivery Address</label>
        <textarea name="address" required></textarea>

        <h3>Product Details</h3>

        <div id="product-container">

            <div class="product-row">




                <label>Select Product</label>


                <select name="product_id[]" id="product" required>

                <option value="">Select Product</option>

                <?php foreach ($productsNameAndPrice as $p): ?>

    

                <option value="<?= esc($p['id']) ?>" data-price="<?= esc($p['price']) ?>">
                         <?= esc($p['productName']) ?>
                </option>

                <?php endforeach; ?>

            </select>




                <label>Quantity</label>
                <input id="quantity"
                type="number"
                       name="quantity[]"
                       min="1"
                       value="1"
                       required>

                <label>Unit Price</label>
                <input type="text" class="price" readonly>
                <!-- <span id='unitPrice'> </span> -->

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
<script src="<?= base_url('assets/js/addOrderForm.js') ?>"></script>
</body>
</html>