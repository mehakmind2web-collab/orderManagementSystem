<div class="sidebar">

    <h2>Mini Order</h2>
  <!-- extrcating route nam here  -->
    <a href="<?= base_url('dashboard') ?>"
     
       class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>">
        Dashboard
    </a>

    <a href="<?= base_url('products') ?>"
       class="<?= uri_string() == 'products' ? 'active' : '' ?>">
        Products
    </a>

    <a href="<?= base_url('orders') ?>"
       class="<?= uri_string() == 'orders' ? 'active' : '' ?>">
        Orders
    </a>

    <?php if (session()->get('user_type') == 2): ?>

        <a href="<?= base_url('clients') ?>"
           class="<?= uri_string() == 'clients' ? 'active' : '' ?>">
            Clients
        </a>

    <?php endif; ?>

    <a href="<?= base_url('settings') ?>"
       class="<?= uri_string() == 'settings' ? 'active' : '' ?>">
        Settings
    </a>

    <a href="<?= base_url('logout') ?>" class="logout">Logout</a>

</div>