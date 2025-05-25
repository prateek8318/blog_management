<!DOCTYPE html>
<html>

<head>
    <title>Posts by <?= esc($author) ?></title>

    <style>
    body {
        margin: 0;
        padding: 32px 16px;
        background-color: #fefcf6;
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

    .logo-img {
        width: 32px;
        height: 32px;
        margin-right: 8px;
        user-select: none;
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
            <img src="<?= base_url('assests/smile.png')?>" class="logo-img" />
            <h1>Postify</h1>
        </div>
        <p class="author-label">Author</p>
        <p class="author-name"><?= esc($author) ?></p>
        <p class="post-count"><?= count($posts) ?> Posts</p>
    </header>

    <main>
        <?php foreach ($posts as $post) : ?>
        <article>
            <h2><?= esc($post['title']) ?></h2>
            <p><?= $post['content']?></p>
        </article>
        <?php endforeach; ?>
    </main>
    <p style="margin-top: 20px;">
        <a href="<?= base_url('/posts') ?>" style="text-decoration: none; color: #f14a1e; font-weight: bold;">
            Back to Dashboard
        </a>
    </p>
</body>

</html>