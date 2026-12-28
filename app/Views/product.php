

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Products</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/product.css') ?>">
</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>Mini Order</h2>

        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
        <a href="<?= base_url('products') ?>" class="active">Products</a>
        <a href="<?= base_url('orders') ?>">Orders</a>
        <a href="<?= base_url('settings') ?>">Settings</a>
        <a href="<?= base_url('logout') ?>" class="logout">Logout</a>

    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="header">

            <h2>Products</h2>

           <a href="<?= base_url('products/addProduct') ?>" id="addProductBtn">
                + Add Product
            </a>

        </div>

        <!-- Filters -->
        <div class="filter-container">

            <div class="filter-group">
                <label for="search">Search</label>

                <input type="text"
                       id="search"
                       name="search"
                       placeholder="Product name or SKU">
            </div>

            <div class="filter-group">
                <label for="product_type">Product Type</label>

                <select id="product_type" name="product_type">
                    <option value="">All Types</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="status">Status</label>

                <select id="status" name="status">
                    <option value="">All</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="has_order">Has Order</label>

                <select id="has_order" name="has_order">
                    <option value="">All</option>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="filter-buttons">

                <button type="button" id="searchBtn">Search</button>

                <button type="button" id="resetBtn">Reset</button>

            </div>

        </div>

        <!-- Product Table -->
        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>SKU</th>
                        <th>Stock Qty</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

            <tbody id="productTableBody">

    <?php if (!empty($allProducts)): ?>

        <?php foreach ($allProducts as $product): ?>

            <tr>
                <td>
                    <img src="<?= base_url('uploads/products/' . $product['image']) ?>"
                         alt="Product Image"
                         width="60">
                </td>

                <td><?= esc($product['productName']) ?></td>

                <td><?= esc($product['sku']) ?></td>

                <td><?= esc($product['stock']) ?></td>

                <td><?= esc($product['price']) ?></td>

                <td>
                    <?= $product['status'] == 1 ? 'Active' : 'Inactive' ?>
                </td>

                <!-- <td>
                </td> -->
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">No products found</td>
        </tr>

    <?php endif; ?>

</tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="pagination-container">

            <span>Showing 0 products</span>

            <div class="pagination">

                <button type="button" disabled>Previous</button>

                <button type="button" class="active">1</button>

                <button type="button" disabled>Next</button>

            </div>

        </div>

    </div>

</div>

</body>
</html>