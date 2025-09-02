<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use App\Models\Projects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    // List all the tasks in order
    public function index() {
        // Get Projects list
        $projectQuery = Projects::orderBy("name");
        $projects = $projectQuery->get();

        // Get Tasks list
        $taskQuery = Tasks::orderBy("priority");
        $tasks = $taskQuery->get();

        return view('pages.tasks', compact('tasks', 'projects'));
    }

    // Create a new task
    public function create(Request $request) {
        // Validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'project_id' => 'required|integer',
            'priority' => 'required|integer',
            'details' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $name = htmlspecialchars($request->name);
        $projectId = htmlspecialchars($request->project_id);
        $priority = htmlspecialchars($request->priority);
        $details = htmlspecialchars($request->details);

        // Create a new entry on Tasks table
        Tasks::create([
            'name' => $name,
            'project_id' => $projectId,
            'priority' => $priority,
            'details' => $details
        ]);

        return response()->json([
            'success' => 'Task created successfully!'
        ]);
    }

    // Edit a task
    public function update(Request $request, $id) {
        // validation
        $validator = Validator::make($request->all(), [
            'task_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'project_id' => 'required|integer',
            'priority' => 'required|integer',
            'details' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "errors" => $validator->errors()
            ], 422);
        }

        $taskId = $id;
        $name = $request->name;
        $projectId = $request->project_id;
        $priority = $request->priority;
        $details = $request->details;

        $taskEntry = Tasks::find($taskId);
        $taskEntry->name = $name;
        $taskEntry->project_id = $projectId;
        $taskEntry->priority = $priority;
        $taskEntry->details = $details;
        $taskEntry->save();

        return response()->json([
            "success" => "Task updated successfully!"
        ]);
    }

    // Delete a task
    public function delete(Request $request, $taskId) {

        $taskEntry = Tasks::find($taskId);
        if ($taskEntry) $taskEntry->delete();

        return response()->json([
            "success" => "Task deleted successfully!"
        ]);
    }

    // Reorder tasks
    public function reorder(Request $request)
    {
        $taskOrder = $request->input('order', []);
        foreach ($taskOrder as $item) {
            Tasks::where('id', $item['id'])->update(['priority' => $item['priority']]);
        }

        return response()->json(['success' => "Task reordered successfully"]);
    }

    // Filter tasks
    public function filter(Request $request)
    {
        $projectId = $request->project_id;
        
        if (!$projectId) {
            return redirect()->route('tasks.index');
        }

        // Validation
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Get Projects list
        $projectQuery = Projects::orderBy("name");
        $projects = $projectQuery->get();

        // Get Tasks list
        $taskQuery = Tasks::orderBy("priority")->where('project_id', $projectId);
        $tasks = $taskQuery->get();

        return view('pages.tasks', compact('tasks', 'projects'));
    }
}
