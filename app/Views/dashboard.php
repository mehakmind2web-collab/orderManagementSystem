<!DOCTYPE html>
<html lang="en">
<head>

<style>
    body {
        background-color: #000;
        font-family: Arial, sans-serif;
        padding: 30px;
    }

    .dashboard {
        background-color: #151515;
        padding: 25px;
        border-radius: 12px;
        max-width: 800px;
        margin: 50px auto;
    }

    h2 {
        color: #35E6A8;
        text-align: center;
    }

    a {
        display: inline-block;
        text-decoration: none;
        background-color: #35E6A8;
        color: #000;
        padding: 12px 18px;
        margin: 8px;
        border-radius: 6px;
        font-weight: bold;
    }

    a:hover {
        background-color: #20C98E;
    }
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 
<div class="dashboard">

    <h2>Welcome to Dashboard</h2>

    <?php if (session()->get('user_type') == 2): ?>

        <a href="<?= base_url('clients') ?>">View Clients</a>
        <a href="<?= base_url('stores') ?>">View Stores</a>
        <a href="<?= base_url('products') ?>">View Products</a>

    <?php endif; ?>


    <?php if (session()->get('user_type') == 1): ?>

        <a href="<?= base_url('addStores') ?>">Add Store</a>
        <a href="<?= base_url('addProduct') ?>">Add Product</a>

    <?php endif; ?>

</div>
 
 
 
 
 
 



</body>
</html>