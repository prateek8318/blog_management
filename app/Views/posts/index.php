<!DOCTYPE html>
<html>
<head>
    <title>Blog Homepage</title>
    <link rel="stylesheet" href="<?= base_url('./output.css')?>">
</head>
<body>
<header>
    <div class="logo">
      <i class="far fa-smile" aria-hidden="true"></i>
      <h1>Postify</h1>
    </div>
</header>
    <h1>All Blog Posts</h1>

    <div class="mb-4">
        <?php if (session()->get('isLoggedIn')): ?>
            <a href="<?= base_url('dashboard') ?>" >Dashboard</a>
            <a href="<?= base_url('logout') ?>" >Logout</a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>" >Login</a>
            <a href="<?= base_url('register') ?>" >Register</a>
        <?php endif; ?>
    </div>

    <main>
        <?php foreach ($posts as $post): ?>
            <article>
                <a href="<?= base_url('posts/' . $post['id']) ?>" class="text-xl font-semibold text-blue-600"><?= esc($post['title']) ?></a>
                <p class="text-gray-500">By <?= esc($post['author']) ?> - <?= esc($post['created_at']) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
