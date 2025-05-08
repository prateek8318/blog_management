<?php

namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function loginPost()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
    
        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $email)->first();

if ($user && password_verify($password, $user['password'])) {
    session()->set([
        'user_id' => $user['id'],
        'email'   => $user['email'],
        'isLoggedIn' => true,
    ]);
    return redirect()->to('/posts');
} else {
    return redirect()->back()->with('error', 'Invalid credentials');
}
    }

    public function register()
    {
        return view('auth/register');
    }

    public function registerPost()
    {
        $userModel = new \App\Models\UserModel();
    
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];
    
        if ($userModel->insert($data)) {
            return redirect()->to('auth/login')->with('success', 'Registration successful!');
        } else {
            // Debug errors
            $errors = $userModel->errors();
            log_message('error', 'Registration failed: ' . json_encode($errors));
            return redirect()->back()->with('error', 'Registration failed. Please try again.');
        }
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
    
}
