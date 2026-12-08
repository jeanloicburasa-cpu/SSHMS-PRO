<?php $page_title = "Login"; ?>
<?php require APP_PATH . "views/layouts/header.php"; ?>

<div style="
max-width:420px;
margin:80px auto;
background:#FFFFFF;
padding:35px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
">

    <div style="text-align:center;margin-bottom:25px;">

        <h1 style="color:#059669;">☀ SSHMS PRO</h1>

        <h3><?= COMPANY_NAME ?></h3>

        <p style="color:#6B7280;">Welcome back</p>

    </div>

    <?php if(isset($_SESSION['error'])): ?>

        <div style="
        background:#FEE2E2;
        color:#991B1B;
        padding:12px;
        border-radius:6px;
        margin-bottom:20px;
        ">

            <?= $_SESSION['error']; ?>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>index.php?action=authenticate">
        <?= csrf_field(); ?>

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
            style="
            width:100%;
            padding:12px;
            margin-top:6px;
            margin-bottom:18px;
            border:1px solid #D1D5DB;
            border-radius:6px;
            ">

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
            style="
            width:100%;
            padding:12px;
            margin-top:6px;
            margin-bottom:25px;
            border:1px solid #D1D5DB;
            border-radius:6px;
            ">

        <button type="submit" class="login-btn">
            <i class="fa-solid fa-right-to-bracket"></i>
            <span>Login</span>
        </button>

    </form>

</div>

<style>
.login-btn {
    width: 100%;
    height: 46px;
    border: 0;
    border-radius: 8px;
    background: #059669;
    color: #ffffff;
    font-size: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    cursor: pointer;
    transition: background-color .2s ease, transform .15s ease, box-shadow .2s ease;
    box-shadow: 0 4px 10px rgba(5, 150, 105, .20);
}

.login-btn:hover {
    background: #047857;
    box-shadow: 0 6px 14px rgba(5, 150, 105, .25);
}

.login-btn:active {
    transform: translateY(1px);
}

.login-btn:focus-visible {
    outline: 3px solid rgba(5, 150, 105, .25);
    outline-offset: 2px;
}
</style>

<?php require APP_PATH . "views/layouts/footer.php"; ?>