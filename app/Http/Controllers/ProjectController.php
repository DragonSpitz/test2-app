<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource. (VIEW all)
     */
    public function index()
    {
        $projects = Project::latest()->paginate(10); // Get all projects, newest first
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource. (CREATE form)
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage. (Handle CREATE)
     */
    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'project_name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
        ]);

        // Create the new project
        Project::create($request->all());

        // Redirect back to the index page with a success message
        return redirect()->route('projects.index')
                         ->with('success', 'Project added successfully.');
    }

    /**
     * Show the form for editing the specified resource. (UPDATE form)
     */
    public function edit(Project $project)
    {
        // Pass the specific project to the edit view
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage. (Handle UPDATE)
     */
    public function update(Request $request, Project $project)
    {
        // Validate the form data
        $request->validate([
            'project_name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
        ]);

        // Update the project
        $project->update($request->all());

        // Redirect back to the index page with a success message
        return redirect()->route('projects.index')
                         ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage. (Handle DELETE)
     */
    public function destroy(Project $project)
    {
        $project->delete();

        // Redirect back to the index page with a success message
        return redirect()->route('projects.index')
                         ->with('success', 'Project deleted successfully.');
    }

    // We are not using the show() method in this example, but it's here
    // if you want to create a dedicated "view single project" page.
    public function show(Project $project)
    {
        // return view('projects.show', compact('project'));
    }
}
