<?php if (session()->get('isLoggedIn')): ?>
    <a href="<?= base_url('/posts') ?>" class="btn">Dashboard</a>
    <a href="<?= base_url('logout') ?>" class="btn red">Logout</a>
<?php else: ?>
    <a href="<?= base_url('auth/login') ?>" class="btn green">Login</a>
    <a href="<?= base_url('auth/register') ?>" class="btn yellow">Register</a>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Homepage</title>
    <link rel="stylesheet" href="<?= base_url('./output.css')?>">
</head>
<body class="bg-gray">

<div class="container">
    <header>
      <div class="logo">
        
        <span>Postify</span>
      </div>
    </header>
    <main>
    <article>
        <?php if (!empty($posts) && is_array($posts)) : ?>
            <div class="posts">
                <?php foreach ($posts as $post): ?>
                    <div class="post-card">
                      <div>
                      <h2 href="post-title" ><?= esc($post['title']); ?></h2>
                      <p><?= esc($post['content']); ?></p>

                      </div>
                        
                        <div style="font-size: x-small;">
                        <a href="<?= base_url('author/' . urlencode($post['author'])) ?>" style="font-size: x-small; text-decoration:none;color:#c63700;">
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
