<?php

namespace App\Http\Controllers;

use App\Actions\CreateTaskAction;
use App\Actions\DeleteTaskAction;
use App\Actions\UpdateTaskAction;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TasksResource;
use App\Http\Support\Resources\EmptyResource;
use App\Models\Task;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Routing\Controller;

class TasksController extends Controller
{
    public function create(CreateTaskRequest $request, CreateTaskAction $action): Responsable
    {
        return TasksResource::make($action->execute($request->validated()));
    }

    public function update(int $id, UpdateTaskRequest $request, UpdateTaskAction $action): Responsable
    {
        return TasksResource::make($action->execute($id, $request->validated()));
    }

    public function delete(int $id, DeleteTaskAction $action): Responsable
    {
        $action->execute($id);

        return new EmptyResource();
    }

    public function get(int $id): Responsable
    {
        $task = Task::query()
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return TasksResource::make($task);
    }

    public function list(): Responsable
    {
        $tasks = Task::query()
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return TasksResource::collection($tasks);
    }
}
