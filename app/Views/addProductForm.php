<?php
$errors = session()->getFlashdata('errors') ?? [];
$productDetails = session()->getFlashdata('productDetails') ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="product-form-page">
<div class="form-container">

    <h2>Add Product</h2>

    <form action="<?= base_url('products/addProduct') ?>" method="post" enctype="multipart/form-data" >

    <label for="productName">Product Name</label>
   <input type="text" id="productName" name="productName"
       placeholder="Enter product name"
       value="<?= esc($productDetails['productName'] ?? '') ?>">

<span class="error"><?= esc($errors['productName'] ?? '') ?></span>

        <label for="sku">SKU</label>
      <input type="text" id="sku" name="sku"
       placeholder="Enter SKU"
       value="<?= esc($productDetails['sku'] ?? '') ?>">

<span class="error"><?= esc($errors['sku'] ?? '') ?></span>

        <label for="category_id">Product Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($ProductCategoryData as $category): ?>
                <option value="<?= esc($category['id']) ?>">
                    <?= esc($category['categoryName']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="price">Price</label>
      <input type="text" id="price" name="price"
       placeholder="Enter price"
       value="<?= esc($productDetails['price'] ?? '') ?>">

<span class="error"><?= esc($errors['price'] ?? '') ?></span>

        <label for="stock">Stock Quantity</label>
        <input type="number" id="stock" name="stock"
       placeholder="Enter stock quantity"
       value="<?= esc($productDetails['stock'] ?? '') ?>">

<span class="error"><?= esc($errors['stock'] ?? '') ?></span>
        <label for="image">Product Image</label>
        <input type="file" id="image" name="image" 
   
        >
         <!-- accept="image/*"  -->

        <label for="status">Status</label>
        <select id="status" name="status" >
            <option value="">Select Status</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>

        <div class="form-buttons">
            <button type="submit">Add Product</button>
            <a href="<?= base_url('products') ?>">Back</a>
        </div>

    </form>

</div>

</body>
</html>