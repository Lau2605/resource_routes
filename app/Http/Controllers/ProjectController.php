<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = \App\Models\Project::all();
        return view('index', compact('projects'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
     \App\Models\Project::create([
        'project_code' => $request->project_code,
        'name' => $request->name,
        'status' => $request->status,
        'start_date' => $request->start_date,
    ]);



    // Terug naar de lijst
    return redirect()->route('projects.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\Project $project)
{
    return view('show', compact('project'));

}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        

        $project = \App\Models\Project::findOrFail($id);
    return view('edit', compact('project'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $project = \App\Models\Project::findOrFail($id);

        $project->update([
        'project_code' => $request->project_code,
        'name' => $request->name,
        'status' => $request->status,
        'start_date' => $request->start_date,
    ]);

    return redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $project = \App\Models\Project::findOrFail($id);
        $project->delete();
        return redirect()->route('projects.index');
    }
}
