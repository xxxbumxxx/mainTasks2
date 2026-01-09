<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Termwind\Components\Dd;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        $tasks = Task::query()->paginate(10);

        return view('tasks.index',compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required','string','max:100',
            'description' => 'required','string',
            'status' => 'integer',
        ]);

        $task = Task::query()->create($validated);
        session(['alert'=>'Задача добавлена!']);

//        return redirect()->route('tasks.show',1);
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::query()->find($id);
        return view('tasks.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::query()->find($id);

        return view('tasks.edit',compact('task'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required','string','max:100',
            'description' => 'required','string',
            'status' => 'integer',
        ]);

        $task = Task::query()->find($id);
        $task->update($validated);

        return redirect()->route('tasks.show',$id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id)
    {
        $task = Task::query()->find($id);
        $task->forceDelete();
        session(['alert'=>'Задача Удалена!']);
        return redirect()->route('tasks');
    }
}
