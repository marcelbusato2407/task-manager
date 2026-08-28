<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'title',
        'description',
        'status'
    ];

    protected $validationRules = [
        'title' => 'required',
        'description' => 'required',
        'status' => 'required|in_list[pendente,em andamento,concluída]'
    ];
}