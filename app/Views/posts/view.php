<!DOCTYPE html>
<html>
<head>
    <title><?= esc($post['title']) ?></title>
    <style>
        body{
            margin: 0;
            padding: 24px 24px 24px 24px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            
        }
       
        main{
            background-color: #fefcf6;
            border: 1px solid #f3eede;
            padding: 40px 40px 40px 40px;
            max-width: 100%;
            border-radius: 2px;
            box-sizing: border-box;
        }
        h1{
            font-weight: 700;
            font-size: 2rem;
            line-height: 1.2;
            color: #1a1a1a;
            margin: 0 0 8px 0;
        }
        h1.logo{
            color: #b33a0a;
        }
        .written{ 
            color: #b33a0a;
            font-weight: 600;
            margin-left: 4px;
        }
        p{
            font-size: 1rem;
            color: #1a1a1a;
            margin: 0 0 24px 0;
        }
    </style>
</head>
<body>
    
    <h1 class="logo">Postify</h1>
    <main>
        <h1><?= esc($post['title']) ?></h1>
        <div style="font-size: x-small;color:#1a1a1a;">Published On : <?= esc($post['created_at']) ?>
       <span style="color:#b33a0a"> Written By :  <?= esc($post['author']) ?> </span> </div>
        <div>
         <p><?= nl2br(esc($post['content'])) ?></p>
         </div>
         <p><a href="<?= base_url('posts') ?>" style="font-size: small; text-decoration:none; color: #b33a0a;">← Back to Dashboard</a></p>
    </main>
</body>
</html>