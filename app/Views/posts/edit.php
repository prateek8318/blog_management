<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Postify</title>
    <link rel="stylesheet" href="<?= base_url('./output.css')?>">
</head>
<body>

<div class="container" role="main" aria-label="Postify editor">
  <header>
    <div class="logo" aria-label="Postify logo">
      <h1>Postify</h1>
    </div>
  </header>
        <h2>Edit Post</h2>
        <form action="<?= base_url('posts/update/' . $post['id']) ?>" method="post">
    <?= csrf_field() ?>
    <label>Title</label>
    <input type="text" name="title" value="<?= esc($post['title']) ?>" required>

    <label>Content</label>
    <textarea name="content" required><?= esc($post['content']) ?></textarea>

    <label>Author</label>
    <input type="text" name="author" value="<?= esc($post['author']) ?>" required>

    <button type="submit">Update</button>
</form>
    </div>
    <script src="<?= base_url('./ckeditor5/build/ckeditor.js'); ?>"></script>
    <script>
        ClassicEditor.replace('content');
    </script>
</body>
</html>
