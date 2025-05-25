<?php if (session()->get('isLoggedIn')): ?>
<a href="<?= base_url('/posts') ?>" class="btn">Dashboard</a>
<a href="<?= base_url('logout') ?>" class="btn red">Logout</a>
<?php else: ?>
<a href="<?= base_url('auth/login') ?>" class="btn green">Login</a>
<a href="<?= base_url('auth/register') ?>" class="btn yellow">Register</a>
<?php endif; ?>

<html>

<head>
    <title>Blog Homepage</title>
    <link rel="stylesheet" href="<?= base_url('./output.css')?>">
</head>

<body>
    <main>

        <article>
            <header class="main-header">
                <div class="logo">
                    <img src="<?= base_url('assests/smile.png') ?>" class="logo-img" alt="Postify Logo" />
                    <span>Postify</span>
                </div>
            </header>
            <?php if (!empty($posts) && is_array($posts)) : ?>
            <div class="posts" style="display: flex; flex-direction: column; gap: 20px; padding: 10px 0;">
                <?php foreach ($posts as $post): ?>
                <div class="post-card"
                    style=" border: 1px solid #f3d9cc; border-radius: 8px; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); gap: 16px;">
                    <div>
                        <h2 href="post-title"><?= esc($post['title']); ?></h2>
                        <?= $post['content'] ?>
                    </div>

                    <div style="font-size: x-small;">
                        <a href="<?= base_url('author/' . urlencode($post['author'])) ?>"
                            style="font-size: x-small; text-decoration:none; color:#c63700;">
                            <?= esc($post['author']) ?>
                        </a>
                        <?= date('M d, Y', strtotime($post['created_at'])); ?>
                    </div>
                </div>

                <?php endforeach; ?>
            </div>
            <?php else : ?>
            <p class="no-posts">No posts found.</p>
            <?php endif; ?>
        </article>
    </main>
    </div>

</body>

</html>