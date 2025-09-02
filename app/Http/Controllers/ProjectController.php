<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    // List all the projects in order
    public function index() {
        // Get Projects list
        $projects = Projects::all();

        return view('pages.projects', compact('projects'));
    }

    // Create a new project
    public function create(Request $request) {
        // Validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'details' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $name = htmlspecialchars($request->name);
        $details = htmlspecialchars($request->details);

        // Create a new entry on Projects table
        Projects::create([
            'name' => $name,
            'details' => $details
        ]);

        return response()->json([
            'success' => 'Project created successfully!'
        ]);
    }

    // Edit a task
    public function update(Request $request, $id) {
        // validation
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'details' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "errors" => $validator->errors()
            ], 422);
        }

        $projectId = $id;
        $name = $request->name;
        $details = $request->details;

        $projectEntry = Projects::find($projectId);
        $projectEntry->name = $name;
        $projectEntry->details = $details;
        $projectEntry->save();

        return response()->json([
            "success" => "Project updated successfully!"
        ]);
    }

    // Delete a task
    public function delete(Request $request, $projectId) {

        $projectEntry = Projects::find($projectId);
        if ($projectEntry) $projectEntry->delete();

        return response()->json([
            "success" => "Project deleted successfully!"
        ]);
    }
}
