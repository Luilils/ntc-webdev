<?php

namespace App\Controllers;

use App\Models\StudentModel; // Import the model we just made
use CodeIgniter\Controller;

class Student extends BaseController
{
    // 1. Index: Fetch all students and display them [cite: 28]
    public function index()
    {
        $model = new StudentModel();
        $data['students'] = $model->findAll();
        return view('students/index', $data);
    }

    // 2. Create: Show the form to add a student [cite: 29]
    public function create()
    {
        return view('students/create');
    }

    // Store: Handle the form submission with validation [cite: 29]
    public function store()
    {
        $model = new StudentModel();

        // Validation ensures all fields are filled 
        $rules = [
            'student_number' => 'required|is_unique[students.student_number]',
            'first_name'     => 'required',
            'last_name'      => 'required',
            'email'          => 'required|valid_email',
            'course'         => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->save($this->request->getPost());
        return redirect()->to('/student');
    }

    // 3. Edit: Retrieve a single student's data into a form [cite: 30]
    public function edit($id = null)
    {
        $model = new StudentModel();
        $data['student'] = $model->find($id);
        return view('students/edit', $data);
    }

    public function update($id = null)
    {
        $model = new StudentModel();
        $model->update($id, $this->request->getPost());
        return redirect()->to('/student');
    }

    // 4. Delete: Remove a record based on ID [cite: 31]
    public function delete($id = null)
    {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/student');
    }
}