<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Task;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task(): void
    {
        $response = $this->post('/tasks', [
            'title' => 'Belajar Laravel',
            'description' => 'Persiapan UTS',
            'due_date' => '2026-06-20'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Belajar Laravel'
        ]);
    }

    public function test_user_can_view_tasks(): void
    {
        Task::create([
            'title' => 'Belajar Laravel',
            'description' => 'Persiapan UTS',
            'due_date' => '2026-06-20'
        ]);

        $response = $this->get('/tasks');

        $response->assertStatus(200);

        $response->assertSee('Belajar Laravel');
    }

    public function test_user_can_complete_task(): void
    {
        $task = Task::create([
            'title' => 'Belajar Laravel',
            'description' => 'Persiapan UTS',
            'due_date' => '2026-06-20'
        ]);

        $response = $this->patch("/tasks/{$task->id}/complete");

        $response->assertStatus(302);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'completed' => true
        ]);
    }

    public function test_user_can_update_task(): void
    {
        $task = Task::create([
            'title' => 'Tugas Lama',
            'description' => 'Deskripsi Lama',
            'due_date' => '2026-06-20'
        ]);

        $response = $this->put("/tasks/{$task->id}", [
            'title' => 'Tugas Baru',
            'description' => 'Deskripsi Baru',
            'due_date' => '2026-06-25'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Tugas Baru'
        ]);
    }

    public function test_user_can_delete_task(): void
    {
        $task = Task::create([
            'title' => 'Tugas Hapus',
            'description' => 'Akan Dihapus',
            'due_date' => '2026-06-20'
        ]);

        $response = $this->delete("/tasks/{$task->id}");

        $response->assertStatus(302);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id
        ]);
    }

    public function test_user_can_view_completed_tasks(): void
    {
        Task::create([
            'title' => 'Tugas Selesai',
            'description' => 'Sudah Selesai',
            'due_date' => '2026-06-20',
            'completed' => true,
            'completed_at' => now()
        ]);

        $response = $this->get('/tasks/completed');

        $response->assertStatus(200);

        $response->assertSee('Tugas Selesai');
    }

    public function test_user_can_view_task_report(): void
    {
        Task::create([
            'title' => 'Tugas 1',
            'description' => 'Laporan',
            'due_date' => '2026-06-25'
        ]);

        Task::create([
            'title' => 'Tugas 2',
            'description' => 'Laporan',
            'due_date' => '2026-06-25'
        ]);

        $response = $this->get('/tasks/report');

        $response->assertStatus(200);
    }

    public function test_completed_task_cannot_be_updated(): void
    {
        $task = Task::create([
            'title' => 'Tugas Selesai',
            'description' => 'Sudah selesai',
            'due_date' => '2026-06-20',
            'completed' => true,
            'completed_at' => now()
        ]);

        $response = $this->put("/tasks/{$task->id}", [
            'title' => 'Tidak Boleh Diubah',
            'description' => 'Test',
            'due_date' => '2026-06-25'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
            'title' => 'Tidak Boleh Diubah'
        ]);
    }
}