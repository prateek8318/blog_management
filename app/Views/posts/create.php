<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create a New Post</title>
  <style>
    body {
      margin: 0;
      background: #fff;
      font-family: 'Inter', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 24px;
    }
    .container {
      border: 1px solid #E06A4F;
      width: 100%;
      max-width: 1200px;
      aspect-ratio: 16 / 9;
      padding: 32px;
      display: flex;
      flex-direction: column;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 32px;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #E03E00;
      font-weight: 600;
      font-size: 1.25rem;
      user-select: none;
    }
    .logo .icon {
      font-size: 1.875rem;
      line-height: 1;
    }
    nav {
      display: flex;
      gap: 24px;
      font-size: 0.875rem;
      font-weight: 600;
      color: #E06A4F;
      user-select: none;
    }
    nav a{background: none;
      border: none;
      color: #E06A4F;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      padding: 0;
      transition: color 0.2s ease;

    }
    nav button {
      background: none;
      border: none;
      color: #E06A4F;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      padding: 0;
      transition: color 0.2s ease;
    }
    nav button:hover {
      text-decoration: underline;
    }
    nav .save-btn {
      background-color: #E03E00;
      color: black;
      border-radius: 9999px;
      padding: 8px 20px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: background-color 0.2s ease;
    }
    nav .save-btn:hover {
      background-color: #c63700;
    }
    label {
      display: block;
      font-size: 0.75rem;
      font-weight: 600;
      margin-bottom: 4px;
      user-select: none;
    }
    input[type="text"] {
      width: 100%;
      background-color: #E9E9E6;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: 1rem;
      color: black;
      font-family: 'Inter', sans-serif;
    }
    input[type="text"]:focus {
      outline: none;
    }
    .editor-wrapper {
  margin-top: 24px;
  border: 1px solid #D9D9D9;
  border-radius: 4px;
  display: flex;
  flex-direction: column;
  height: 100%;
}

#content-container {
  width: 100%;
 /* You can change this value to adjust height */
}

#content {
  width: 100%;
  height: 100%;
  box-sizing: border-box; /* Ensure padding and border are included in size */
  padding: 16px;
  font-size: 0.875rem;
  color: #4A4A4A;
  border: none;
  font-family: 'Inter', sans-serif;
  outline: none;
  overflow-y: auto;
}
    .toolbar-icons {
      display: flex;
      flex-wrap: wrap;
      gap: 4px;
      background: white;
      border-bottom: 1px solid #D9D9D9;
      padding: 4px 8px;
      font-size: 14px;
      color: black;
    }
    .toolbar-icons button {
      background: none;
      border: none;
      cursor: pointer;
      font-family: 'Inter', monospace;
      font-size: 14px;
      color: black;
      padding: 0 4px;
      user-select: none;
    }
    .toolbar-icons button:hover {
      background-color: #f0f0f0;
      border-radius: 2px;
    }
    #editor {
      flex-grow: 1;
      padding: 16px;
      font-size: 0.875rem;
      color: #4A4A4A;
      border: none;
      resize: none;
      font-family: 'Inter', sans-serif;
      outline: none;
      overflow-y: auto;
    }
    .status-bar {
      font-size: 0.75rem;
      color: #0B1D3F;
      text-align: right;
      padding: 4px 8px;
      user-select: none;
    }
  </style>
</head>
<body>
<div class="container" role="main" aria-label="Postify editor">
  <header>
    <div class="logo" aria-label="Postify logo">
      <div>Postify</div>
    </div>
    <nav aria-label="Post actions">
      <a href="<?= base_url('posts') ?>">View Post</a>
      <button type="button">Delete</button>
      <button type="submit" form="postForm" class="save-btn">Save Post</button>
    </nav>
  </header>

  <form action="<?= base_url('posts/store'); ?>" method="POST" id="postForm">
  <label for="title">Post Title</label>
  <input type="text" name="title" id="title" required />
  <label for="author">Author</label>
<input type="text" name="author" required />

  <label for="editor">Content</label>
  <div id="content-container">
    <div id="editor"></div>
  </div>
  <textarea name="content" id="content-hidden" hidden></textarea>
</form>
  
  <script src="<?= base_url('./ckeditor5/build/ckeditor.js'); ?>"></script>

  <script>
  ClassicEditor
    .create(document.querySelector('#editor'))
    .then(editor => {
      document.getElementById('postForm').addEventListener('submit', function () {
        let content = editor.getData();
        content=content.replace(/^<p>|<\/p>$/g,'');
        document.getElementById('content-hidden').value = content;
      });
    })
    .catch(error => {
      console.error(error);
    });
    
</script>


</body>
</html>
