<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua tugas
    public function index()
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    // Menyimpan tugas baru
    public function store(Request $request)
    {
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date
        ]);

        return redirect('/tasks');
    }

    // Menampilkan form edit
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // Menandai tugas selesai
    public function complete(Task $task)
    {
        $task->update([
            'completed' => true,
            'completed_at' => now()
        ]);

        return redirect('/tasks');
    }

    // Mengupdate tugas
    public function update(Request $request, Task $task)
    {
        if ($task->completed) {
            return redirect('/tasks');
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date
        ]);

        return redirect('/tasks');
    }

    // Menghapus tugas
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect('/tasks');
    }

    // Menampilkan tugas selesai dengan filter tanggal
    public function completed(Request $request)
    {
        $query = Task::where('completed', true);

        if ($request->filled('start') && $request->filled('end')) {
            $query->whereBetween('completed_at', [
                $request->start . ' 00:00:00',
                $request->end . ' 23:59:59'
            ]);
        }

        $tasks = $query->orderBy('completed_at', 'desc')->get();

        return view('tasks.completed', compact('tasks'));
    }

    // Laporan tugas berdasarkan deadline
    public function report()
    {
        $report = Task::selectRaw(
            'due_date,
            COUNT(*) as total,
            SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as selesai,
            SUM(CASE WHEN completed = 0 THEN 1 ELSE 0 END) as belum_selesai'
        )
        ->groupBy('due_date')
        ->orderBy('due_date')
        ->get();

        return view('tasks.report', compact('report'));
    }
}