<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    public function getAll($userId)
    {
        return Task::where(
            'user_id',
            $userId
        )->latest()->get();
    }

    public function findById(int $id)
    {
        return Task::find($id);
    }

    public function create(array $data)
    {
        return Task::create($data);
    }

    public function update(int $id, array $data)
    {
        $task = Task::findOrFail($id);

        $task->update($data);

        return $task;
    }

    public function delete(int $id)
    {
        $task = Task::findOrFail($id);

        return $task->delete();
    }
}