<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    // Points the model to the specific table in your database [cite: 25]
    protected $table = 'students';

    // Sets the primary key for the table [cite: 14]
    protected $primaryKey = 'id';

    // Crucial: Defines which columns can be updated or inserted 
    // Note: 'id' and 'created_at' are excluded as per instructions 
    protected $allowedFields = [
        'student_number', 
        'first_name', 
        'last_name', 
        'email', 
        'course'
    ];

    // Optional: CI4 can handle the created_at timestamp automatically if set to true
    protected $useTimestamps = false; 
}