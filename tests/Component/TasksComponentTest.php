<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\ComponentTestCase;

uses(ComponentTestCase::class, RefreshDatabase::class);

beforeEach(fn() => Carbon::setTestNow(now()));

afterEach(fn() => Carbon::setTestNow());

test('POST /tasks create success 201', function () {
    /** @var User $user */
    $user = User::factory()->create();
    $token = auth()->login($user);
    $headers = ['Authorization' => "Bearer $token"];

    $title = 'Title';
    $payload = [
        'title' => $title,
        'description' => 'description',
    ];

    $this->postJson('/api/tasks', $payload, $headers)
        ->assertStatus(201)
        ->assertJsonCount(1)
        ->assertJsonFragment(['title' => $title]);

    $this->assertDatabaseHas('tasks', ['title' => $title]);
});

test('POST /tasks create auth error 401', function () {
    $title = 'Title';
    $payload = [
        'title' => $title,
        'description' => 'description',
    ];

    $this->postJson('/api/tasks', $payload)
        ->assertStatus(401);
});

test('PATCH /tasks/{id} update success 200', function () {
    /** @var User $user */
    $user = User::factory()->create();
    $token = auth()->login($user);
    $headers = ['Authorization' => "Bearer $token"];

    $title = 'Title';
    $payload = [
        'title' => $title,
        'description' => 'description',
    ];

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->patchJson("/api/tasks/$task->id", $payload, $headers)
        ->assertStatus(200)
        ->assertJsonCount(1)
        ->assertJsonFragment(['title' => $title]);

    $this->assertDatabaseHas('tasks', ['title' => $title]);
});

test('PATCH /tasks/{id} update auth error 401', function () {
    /** @var User $user */
    $user = User::factory()->create();

    $title = 'Title';
    $payload = [
        'title' => $title,
        'description' => 'description',
    ];

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->patchJson("/api/tasks/$task->id", $payload)
        ->assertStatus(401);
});

test('DELETE /tasks/{id} delete success 200', function () {
    /** @var User $user */
    $user = User::factory()->create();
    $token = auth()->login($user);
    $headers = ['Authorization' => "Bearer $token"];

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->deleteJson("/api/tasks/$task->id", $headers)
        ->assertStatus(200);

    $this->assertDatabaseMissing('tasks', ['title' => $task->title]);
});

test('DELETE /tasks/{id} delete auth error 401', function () {
    /** @var User $user */
    $user = User::factory()->create();

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->deleteJson("/api/tasks/$task->id")
        ->assertStatus(401);

    $this->assertDatabaseHas('tasks', ['title' => $task->title]);
});

test('GET /tasks/{id} get task success 200', function () {
    /** @var User $user */
    $user = User::factory()->create();
    $token = auth()->login($user);
    $headers = ['Authorization' => "Bearer $token"];

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->getJson("/api/tasks/$task->id", $headers)
        ->assertStatus(200)
        ->assertJsonCount(1);
});

test('GET /tasks/{id} get task auth error 401', function () {
    /** @var User $user */
    $user = User::factory()->create();

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->getJson("/api/tasks/$task->id")
        ->assertStatus(401);
});

test('GET /tasks/{id} get task not found for wrong user 404', function () {
    /** @var User $user */
    $user = User::factory()->create();

    /** @var User $wrongUser */
    $wrongUser = User::factory()->create();
    $token = auth()->login($wrongUser);
    $headers = ['Authorization' => "Bearer $token"];

    /** @var Task $task */
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->getJson("/api/tasks/$task->id", $headers)
        ->assertStatus(404);
});

test('GET /tasks list of tasks success 200', function () {
    /** @var User $user */
    $user = User::factory()->create();
    $token = auth()->login($user);
    $headers = ['Authorization' => "Bearer $token"];

    Task::factory()->count(2)->create(['user_id' => $user->id]);

    $this->getJson("/api/tasks", $headers)
        ->assertStatus(200)
        ->assertJsonCount(2, 'data');
});

test('GET /tasks list of tasks auth error 401', function () {
    /** @var User $user */
    $user = User::factory()->create();

    Task::factory()->count(2)->create(['user_id' => $user->id]);

    $this->getJson("/api/tasks")
        ->assertStatus(401);
});

test('GET /tasks list of tasks success for wrong user 200', function () {
    /** @var User $user */
    $user = User::factory()->create();
    $token = auth()->login($user);
    $headers = ['Authorization' => "Bearer $token"];

    Task::factory()->count(2)->create();
    Task::factory()->count(2)->create(['user_id' => $user->id]);

    $this->getJson("/api/tasks", $headers)
        ->assertStatus(200)
        ->assertJsonCount(2, 'data');
});
