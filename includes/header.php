<?php $currentPage = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<header>
    <a class="brand" href="index.php"><?= auth_e($siteTitle) ?></a>
    <nav aria-label="Основная навигация">
        <a href="index.php"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Главная</a>
        <a href="catalog.php"<?= $currentPage === 'catalog.php' ? ' aria-current="page"' : '' ?>>Новости</a>
        <a href="contacts.php"<?= $currentPage === 'contacts.php' ? ' aria-current="page"' : '' ?>>Контакты</a>
        <a href="saved.php"<?= $currentPage === 'saved.php' ? ' aria-current="page"' : '' ?>>Избранное</a>
        <a href="login.php"<?= $currentPage === 'login.php' ? ' aria-current="page"' : '' ?>>Вход</a>
        <a href="admin.php"<?= $currentPage === 'admin.php' ? ' aria-current="page"' : '' ?>>Управление</a>
    </nav>
</header>
