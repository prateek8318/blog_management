<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table      = 'posts';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;  // Enable automatic timestamp management
    protected $createdField  = 'created_at';  // Custom created_at field
    protected $updatedField  = 'updated_at';  // Custom updated_at field

    protected $allowedFields = ['user_id', 'title', 'content','author', 'created_at', 'updated_at'];

    // Define validation rules
    protected $validationRules = [
        'title'   => 'required|max_length[255]',
        'content' => 'required',
    ];

    // Optionally: Define error messages if validation fails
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
