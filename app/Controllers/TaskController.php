<?php

namespace App\Controllers;

use App\Models\TaskModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class TaskController extends BaseController
{
    private TaskModel $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    public function index()
    {
        $tasks = $this->taskModel->findAll();
        return view('tasks/index', ['tasks' => $tasks]);
    }

    public function create()
    {
        return view('tasks/create');
    }

    public function edit($id)
    {
        $task = $this->taskModel->find($id);

        if ($task === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('tasks/edit', ['task' => $task]);
    }

    public function save()
    {
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status')
        ];

        if (!$this->taskModel->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->taskModel->errors());
        }

        return redirect()->to('tasks');
    }

    public function update($id)
    {
        if ($this->taskModel->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status')
        ];

        if (!$this->taskModel->update($id, $data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->taskModel->errors());
        }

        return redirect()->to('tasks');
    }

    public function delete($id)
    {
        if ($this->taskModel->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $this->taskModel->delete($id);

        return redirect()->to('tasks');
    }
}