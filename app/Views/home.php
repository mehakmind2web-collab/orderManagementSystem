<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OrderHub | Home</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="home-page">

    <header class="navbar">

        <div class="logo">
            <span class="logo-icon">O</span>
            OrderHub
        </div>

        <div class="nav-buttons">

            <a href="<?= base_url('logIn') ?>" class="login-btn">
                Login
            </a>

            <a href="<?= base_url('signUp') ?>" class="signup-btn">
                Sign Up
            </a>

        </div>

    </header>

    <main class="hero">

        <div class="tag">
            MINI ORDER MANAGEMENT SYSTEM
        </div>

        <h1>
            Manage Your Business
            <br>
            <span>Smarter & Faster.</span>
        </h1>

        <p>
            Welcome to OrderHub, a centralized platform for managing
            stores, products and customer orders. Our system helps
            clients and administrators simplify business operations,
            organize inventory and track orders efficiently.
        </p>

    </main>

    <footer>
        &copy; <?= date('Y') ?> OrderHub. All rights reserved.
    </footer>

</body>
</html>