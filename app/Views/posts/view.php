<!DOCTYPE html>
<html>

<head>
    <title><?= esc($post['title']) ?></title>
    <style>
    body {
        margin: 0;
        padding: 24px 24px 24px 24px;
        background-color: #fefcf6;
        display: flex;
        flex-direction: column;
        align-items: center;

    }

    main {
        background-color: #fefcf6;
        border: 1px solid #f3eede;
        padding: 40px 40px 40px 40px;
        width: 100%;
        border-radius: 2px;
        box-sizing: border-box;
    }

    .main-header {
        width: 100%;
        padding: 2px 6px;
        margin-bottom: 65px;

        display: flex;
        justify-content: center;
    }

    .logo {
        display: flex;
        align-items: center;
        color: #d84315;
        font-weight: 600;
        font-size: 28px;
        gap: 8px;
        position: relative;
        transform: none;
        left: auto;
        top: auto;
    }

    .logo-img {
        width: 30px;
        height: 30px;
        object-fit: contain;
    }

    h1 {
        font-weight: 700;
        font-size: 2rem;
        line-height: 1.2;
        color: #1a1a1a;
        margin: 0 0 8px 0;
    }

    h1.logo {
        color: #b33a0a;
    }

    .written {
        color: #b33a0a;
        font-weight: 600;
        margin-left: 4px;
    }

    p {
        font-size: 1rem;
        color: #1a1a1a;
        margin: 0 0 24px 0;
    }
    </style>
</head>

<body>

    <header class="main-header">
        <div class="logo">
            <img src="<?= base_url('assests/smile.png') ?>" class="logo-img" alt="Postify Logo" />
            <span>Postify</span>
        </div>
    </header>
    <main>
        <h1><?= esc($post['title']) ?></h1>
        <div style="font-size: x-small;color:#1a1a1a;">Published On : <?= esc($post['created_at']) ?>
            <span style="color:#b33a0a"> Written By : <?= esc($post['author']) ?> </span>
        </div>
        <div>
            <?= $post['content'] ?>
        </div>
    </main>
    <p><a href="<?= base_url('posts') ?>" style="font-size: small; text-decoration:none; color: #b33a0a;"> Back to
            Dashboard</a></p>
</body>

</html>