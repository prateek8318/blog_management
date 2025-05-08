<!DOCTYPE html>
<html>
<head>
    <title>Blog Homepage</title>
    <style>

    body {
      margin: 0;
      padding: 32px 16px;
      background-color: white;
      color: #1a1a1a;
      font-family: 'Open Sans', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }
    header {
      text-align: center;
      margin-bottom: 48px;
    }
    .logo {
      color: #d9480f;
      font-weight: 600;
      font-size: 1.25rem;
      font-family: 'Open Sans', sans-serif;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
    }
    .logo i {
      font-style: normal;
      font-weight: 900;
      font-size: 1.25rem;
    }
    .author-label {
      font-size: 1rem;
      margin: 0;
    }
    .author-name {
      font-family: 'Merriweather', serif;
      font-weight: 700;
      font-size: 1.125rem;
      margin: 4px 0;
    }
    .post-count {
      font-size: 1rem;
      margin: 0;
    }
    main {
      width: 100%;
      max-width: 768px;
      display: flex;
      flex-direction: column;
      gap: 24px;
    }
    article {
      background-color: #fefbf5;
      border: 1px solid #f7f1db;
      padding: 24px;
      box-sizing: border-box;
    }
    article h2 {
      font-family: 'Merriweather', serif;
      font-weight: 700;
      font-size: 1.5rem;
      margin: 0 0 8px 0;
      line-height: 1.2;
    }
    article p {
      font-size: 1rem;
      margin: 0 0 16px 0;
      line-height: 1.4;
    }
    article time {
      font-size: 0.75rem;
      color: #6b7280;
    }
    @media (max-width: 480px) {
      body {
        padding: 24px 12px;
      }
      main {
        max-width: 100%;
      }
      article {
        padding: 16px;
      }
      article h2 {
        font-size: 1.25rem;
      }
    }
    </style>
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
