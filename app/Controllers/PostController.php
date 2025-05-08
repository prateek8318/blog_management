<?php

namespace App\Controllers;
use App\Models\PostModel;
use App\Models\UserModel;

class PostController extends BaseController
{
    public function homepage()
    {
        $postModel = new PostModel();
        $builder = $postModel->select('posts.*, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('created_at', 'DESC');
    
        $query = $builder->get();  // Run query manually
    
        if (!$query) {
            $db = \Config\Database::connect();
            $error = $db->error();
            log_message('error', 'Database error on homepage(): ' . $error['message']);
            $data['posts'] = []; // fallback empty array
        } else {
            $data['posts'] = $query->getResultArray();
        }
    
        return view('homepage', $data);
    }
    public function index()
    {
        return redirect()->to('/posts');
    }
    public function dashboard()
    {
        $postModel = new PostModel();
        $data['posts'] = $postModel->select('posts.*, users.username')
        ->join('users', 'users.id = posts.user_id', 'left')
        ->orderBy('posts.created_at', 'DESC')
        ->findAll();
        return view('posts/dashboard', $data);
    }

    public function create()
    {
        return view('posts/create');
    }

    public function store()
    {
        dd($this->request->getPost());
        $postModel = new PostModel();
        $postModel->save([
            'title' => $this->request->getPost('title'),
            'author'  => $this->request->getPost('author'),
            'content' => $this->request->getPost('content'),
            'user_id' => session()->get('user_id'),
            
        ]);
        return redirect()->to('/posts');
    }

    public function edit($id)
    {
        $postModel = new PostModel();
        $data['post'] = $postModel->find($id);
        return view('posts/edit', $data);
    }

    public function update($id)
{
    $postModel = new \App\Models\PostModel();

    $data = [
        'title'   => $this->request->getPost('title'),
        'content' => $this->request->getPost('content'),
        'author'  => $this->request->getPost('author'),
    ];

    $postModel->update($id, $data);

    return redirect()->to('/posts')->with('message', 'Post updated successfully!');
}
    public function delete($id)
    {
        $postModel = new PostModel();
        $postModel->delete($id);
        return redirect()->to('/posts');
    }
    public function view($id)
    {
        $postModel = new \App\Models\PostModel();
        $post = $postModel->find($id);
    
        if (!$post) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Post not found');
        }
    
        return view('posts/view', ['post' => $post]);
    }

    public function author($authorName)
    {
        $postModel = new PostModel();
        $data['posts'] = $postModel->where('author', urldecode($authorName))->findAll();
        $data['author'] = $authorName;

        return view('author', $data);
    }
}
