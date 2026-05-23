<?php

namespace App\Services;

use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(private TaskRepositoryInterface $repository) {}

    public function getTasks($userId)
    {
        return $this->repository->getAll($userId);
    }

    public function createTask(array $data)
    {
        return $this->repository->create($data);
    }

    public function updateTask(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteTask(int $id)
    {
        return $this->repository->delete($id);
    }
}