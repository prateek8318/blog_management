<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Postify</title>
    <style>
      body {
            background-color: #e5e7eb; 
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 24px;
            box-sizing: border-box;
        }
        .container {
            border: 1px solid #F1D9D9;
            padding: 40px 40px 40px 40px;
            max-width: 400px;
            width: 100%;
        
        }
    .logo-container {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 24px;
    position: absolute; 
     top: 24px; 
     left: 50%;
     transform: translateX(-50%); 
     
  }
  .logo-img {
    width: 32px;
    height: 32px;
    margin-right: 8px;
    user-select: none;
  }
  .logo-text {
    color: #E94B1B;
    font-weight: 700;
    font-size: 32px;
    user-select: none;
  }
  h1 {
    text-align: center;
    font-weight: 700;
    font-size: 18px;
    color: #1A1A1A;
    margin: 0 0 8px 0;
  }
  p {
    text-align: center;
    font-size: 14px;
    color: #1A1A1A;
    margin: 0 0 32px 0;
  }
   input[type="email"],
   input[type="text"],
   input[type="password"] {
    width: 100%;
    background-color: #F1F1F1;
    border: none;
    border-radius: 6px;
    padding: 12px 16px;
    font-size: 14px;
    color: #9B9B9B;
    margin-bottom: 16px;
    box-sizing: border-box;
    font-family: 'Quicksand', Arial, Helvetica, sans-serif;
  }
  input::placeholder {
    color: #9B9B9B;
  }
  input:focus {
    outline: 2px solid #E94B1B;
    background-color: #fff;
    color: #000;
  }
  button {
    width: 100%;
    background-color: #FF5722;
    color: #000;
    font-weight: 600;
    font-size: 16px;
    padding: 12px 0;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-family: 'Quicksand', Arial, Helvetica, sans-serif;
    transition: background-color 0.3s ease;
  }
  button:hover {
    background-color: #E94B1B;
  }
  @media (max-width: 480px) {
    .container {
      padding: 32px 24px 32px 24px;
    }
  }
    </style>
</head>
<body>
<div class="logo-container">
      <img src="https://storage.googleapis.com/a1aa/image/a9592e7a-cccc-46a8-157c-3bdf2411c4e1.jpg" alt="Postify logo with a smiling face emoji in orange color" class="logo-img" />
      <span class="logo-text">Postify</span>
    </div>

    <div class="container">
            <h1>Register</h1>
            <p>Please enter your credentials to register.</p>

            <form action="<?= base_url('auth/register') ?>" method="POST">
                 <input type="text" name="name" placeholder="Name" required class="w-full border p-3 rounded mb-4">
                 <input type="email" name="email" placeholder="Email" required class="w-full border p-3 rounded mb-4">
                 <input type="password" name="password" placeholder="Password" required class="w-full border p-3 rounded mb-4">
                 <button type="submit" class="w-full bg-orange-600 text-white p-3 rounded">Register</button>
            </form>
            <div class="text-center">
                <br>
                <a href="<?= base_url('auth/login') ?>" class="text-link">Already have an account? Login</a>
            </div>
    
    </div>

</body>
</html>
