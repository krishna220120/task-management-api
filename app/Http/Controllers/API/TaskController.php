<?php


namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Task;
class TaskController extends Controller
{
    public function index()
    {
        return Task::with(['project', 'assignedUser'])->get();
    }

    public function store(Request $request)
    {
            $request->validate([
                'project_id' => 'required',
                'name' => 'required'
            ]);

            $task = Task::create($request->all());

            return response()->json($task);
    }

    public function show(Task $task)
    {
        return $task->load(['project', 'assignedUser']);
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->all());

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Task deleted'
        ]);
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $task->update([
            'status' => $request->status
        ]);

        return response()->json($task);
    }
}
