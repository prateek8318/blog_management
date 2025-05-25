<html>

<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('./assests/css/all.min.css') ?>">

    <style>
    body {
        margin: 0;
        background-color: #fefcf6;
    }

    .container {
        width: 100%;
        margin: 24px auto;
        border: 1px solid #f1c9bc;
        border-radius: 6px;
        padding: 24px;
        box-sizing: border-box;
    }

    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #f14a1e;
        font-weight: 800;
        font-size: 20px;
        user-select: none;
    }

    .logo-img {
        width: 30px;
        height: 30px;
        margin-right: 8px;
        user-select: none;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #f14a1e;
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        border-radius: 9999px;
        padding: 8px 20px;
        border: none;
        cursor: pointer;
        user-select: none;
        transition: filter 0.2s ease;
    }

    .btn:hover {
        filter: brightness(1.1);
    }

    .abc {
        color: #1a1a1a;
    }

    h1 {
        font-weight: 800;
        font-size: 28px;
        color: #1a1a1a;
        margin: 0 0 24px 0;
        user-select: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        color: #3a2f22;
        font-size: 14px;
    }

    thead tr {
        border-bottom: 1px solid #e6e1d9;
        user-select: none;
    }

    thead th {
        text-align: left;
        padding-bottom: 8px;
        cursor: pointer;
        font-weight: normal;
    }

    thead th i {
        font-size: 10px;
        margin-left: 4px;
    }

    tbody tr {
        border-bottom: 1px solid #e6e1d9;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    tbody td {
        padding: 12px 0;
    }

    tbody td.actions {
        white-space: nowrap;
    }

    tbody td.actions span {
        margin-right: 16px;
        cursor: pointer;
        user-select: none;
    }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">
                <img src="<?= base_url('assests/smile.png')?>" class="logo-img" />
                <span>Postify</span>
            </div>
            <a href="<?= base_url('posts/create') ?>" class="btn">Create New Post</a>
        </header>
        <h1>All Post</h1>
        <table>
            <thead>
                <tr>
                    <th>Title <i class="fa-solid fa-caret-down"></i></th>
                    <th>Author <i class="fas fa-caret-down"></i></th>
                    <th>Date & Time <i class="fas fa-caret-down"></i></th>
                    <th>Actions <i class="fas fa-caret-down"></i></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= esc($post['title']) ?></td>
                    <td>
                        <a href="<?= base_url('author/' . urlencode($post['author'])) ?>">
                            <?= esc($post['author']) ?>
                        </a>
                    </td>
                    <td><?= esc($post['created_at']) ?></td>
                    <td class="actions">
                        <a href="<?= base_url('posts/view/' . $post['id']) ?>" class="abc">View</a>
                        <a href="<?= base_url('posts/edit/' . $post['id']) ?>" class="abc">Edit</a>
                        <a href="<?= base_url('posts/delete/' . $post['id']) ?>"
                            onclick="return confirm('Are you sure?')" class="abc">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="margin-top: 20px;">
            <a href="<?= base_url('/') ?>" style="text-decoration: none; color: #f14a1e; font-weight: bold;">
                Back to Homepage
            </a>
        </p>
    </div>

</body>

</html>