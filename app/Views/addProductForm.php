<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/addProduct.css') ?>">
</head>
<body>

<div class="form-container">

    <h2>Add Product</h2>

    <form action="products/addProduct" method="post" >

        <label for="productName">Product Name</label>
        <input type="text" id="productName" name="productName"
               placeholder="Enter product name" required>

        <label for="sku">SKU</label>
        <input type="text" 
                id="sku" 
                name="sku"
               placeholder="Enter SKU" required>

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
               placeholder="Enter price"  required>

        <label for="stock">Stock Quantity</label>
        <input type="number" id="stock" name="stock"
               placeholder="Enter stock quantity"  required>

        <label for="image">Product Image</label>
        <input type="file" id="image" name="image" 
   
        >
         <!-- accept="image/*"  -->

        <label for="status">Status</label>
        <select id="status" name="status" required>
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