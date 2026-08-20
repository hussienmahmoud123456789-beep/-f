
<header class="header">
    <div class="logo">Sakani</div>
    <div class="links">
        <a href="home.php">Home</a>
        <?php if (
    isset($_SESSION['user']['role']) &&
        ($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['role'] == 6)
        ) { ?>

            <a href="admin.php">Admin</a>

        <?php } ?>
        <a href="my-properties.php">My Properties</a>
        <a href="logout.php">Logout</a>
</div>
</header>