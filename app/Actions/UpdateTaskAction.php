<?php

namespace App\Actions;

use App\Models\Task;
use Illuminate\Auth\Access\AuthorizationException;

class UpdateTaskAction
{
    public function execute(int $id, array $fields): Task
    {
        $task = Task::query()->findOrFail($id);

        if ($task->user_id !== auth()->id()) {
            throw new AuthorizationException();
        }

        $task->update($fields);
        return $task;
    }
}
