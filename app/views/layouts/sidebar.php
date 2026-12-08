<?php
$current = $_GET['action'] ?? 'home';
$isAdmin = (($_SESSION['user']['role'] ?? 'Staff') === 'Admin');
?>

<div class="sidebar">
    <div class="logo">
        <div class="logo-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
        <h2>SSHMS PRO</h2>
        <small>Sunlight Supply Hardware LTD</small>
    </div>

    <nav class="sidebar-nav">
        <div class="menu-section-title"><span><?= t('Main'); ?></span></div>
        <ul class="menu">
            <li><a href="<?= BASE_URL ?>index.php?action=home" class="<?= $current == 'home' ? 'active' : ''; ?>"><i class="fa-solid fa-house"></i><span><?= t('Dashboard'); ?></span></a></li>
        </ul>

        <div class="menu-section-title inventory"><span><?= t('Inventory'); ?></span></div>
        <ul class="menu">
            <li><a href="<?= BASE_URL ?>index.php?action=products" class="<?= $current == 'products' ? 'active' : ''; ?>"><i class="fa-solid fa-box"></i><span><?= t('Products'); ?></span></a></li>
            <li><a href="<?= BASE_URL ?>index.php?action=categories" class="<?= $current == 'categories' ? 'active' : ''; ?>"><i class="fa-solid fa-layer-group"></i><span><?= t('Categories'); ?></span></a></li>
        </ul>

        <div class="menu-section-title purchasing"><span><?= t('Purchasing'); ?></span></div>
        <ul class="menu">
            <li><a href="<?= BASE_URL ?>index.php?action=suppliers" class="<?= $current == 'suppliers' ? 'active' : ''; ?>"><i class="fa-solid fa-truck"></i><span><?= t('Suppliers'); ?></span></a></li>
            <li><a href="<?= BASE_URL ?>index.php?action=purchases" class="<?= $current == 'purchases' ? 'active' : ''; ?>"><i class="fa-solid fa-cart-shopping"></i><span><?= t('Purchases'); ?></span></a></li>
        </ul>

        <div class="menu-section-title sales"><span><?= t('Sales'); ?></span></div>
        <ul class="menu">
            <li><a href="<?= BASE_URL ?>index.php?action=customers" class="<?= $current == 'customers' ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i><span><?= t('Customers'); ?></span></a></li>
            <li><a href="<?= BASE_URL ?>index.php?action=sales" class="<?= $current == 'sales' ? 'active' : ''; ?>"><i class="fa-solid fa-cash-register"></i><span><?= t('Sales'); ?></span></a></li>
        </ul>

        <div class="menu-section-title system"><span><?= t('System'); ?></span></div>
        <ul class="menu">
            <li><a href="<?= BASE_URL ?>index.php?action=reports" class="<?= $current == 'reports' ? 'active' : ''; ?>"><i class="fa-solid fa-chart-column"></i><span><?= t('Reports'); ?></span></a></li>
            <?php if ($isAdmin): ?>
                <li><a href="<?= BASE_URL ?>index.php?action=users" class="<?= $current == 'users' ? 'active' : ''; ?>"><i class="fa-solid fa-user-gear"></i><span><?= t('Users'); ?></span></a></li>
                <li><a href="<?= BASE_URL ?>index.php?action=settings" class="<?= $current == 'settings' ? 'active' : ''; ?>"><i class="fa-solid fa-gear"></i><span><?= t('Settings'); ?></span></a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-name"><i class="fa-solid fa-circle-user"></i><span><?= htmlspecialchars($_SESSION['user']['full_name'] ?? 'User'); ?></span></div>
        <div class="user-role"><span class="status-dot"></span><?= htmlspecialchars($_SESSION['user']['role'] ?? 'Staff'); ?></div>
        <a class="logout-btn" href="<?= BASE_URL ?>index.php?action=logout"><i class="fa-solid fa-right-from-bracket"></i><span><?= t('Logout'); ?></span></a>
    </div>
</div>
