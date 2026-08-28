<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TaskModel;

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
        return $this->response->setJSON($tasks);
    }

    public function show($id)
    {
        $task = $this->taskModel->find($id);

        if($task === null)
        {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Task não encontrada']);
        }

        return $this->response->setJSON($task);
    }

    public function create()
    {
        $task = $this->request->getJSON(true);

        if(!$this->taskModel->insert($task))
        {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['errors' => $this->taskModel->errors()]);
        }

        return $this->response
            ->setStatusCode(201)
            ->setJSON($task);
    }

    public function update($id)
    {
        $task = $this->taskModel->find($id);

        if($task === null)
        {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Task não encontrada']);
        }

        $data = $this->request->getJSON(true);

        if(!$this->taskModel->update($id, $data))
        {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['errors' => $this->taskModel->errors()]);
        }

        $updatedTask = $this->taskModel->find($id);

        return $this->response->setJSON($updatedTask);
    }

    public function delete($id)
    {
        $task = $this->taskModel->find($id);

        if($task === null)
        {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Task não encontrada']);
        }

        $this->taskModel->delete($id);

        return $this->response->setStatusCode(204);
    }
}