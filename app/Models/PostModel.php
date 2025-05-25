<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table      = 'posts';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;  
    protected $createdField  = 'created_at';  
    protected $updatedField  = 'updated_at';  

    protected $allowedFields = ['user_id', 'title', 'content','author', 'created_at', 'updated_at'];
    protected $validationRules = [
        'title'   => 'required|max_length[255]',
        'content' => 'required',
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'Title is required',
            'max_length' => 'Title cannot be longer than 255 characters',
        ],
        'content' => [
            'required' => 'Content is required',
        ],
    ];
}
