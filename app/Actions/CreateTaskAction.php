<?php

namespace App\Actions;

use App\Models\Task;

class CreateTaskAction
{
    public function execute(array $fields): Task
    {
        $fields['user_id'] = auth()->id();

        $task = new Task();
        $task->fill($fields);
        $task->save();

        return $task;
    }
}
