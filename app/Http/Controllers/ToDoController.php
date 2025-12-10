<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToDoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        return view('toDos.index', [
            'toDos' => $request->user()->toDos()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {

        $validated = $request->validate(['description' => 'required']);

        $request->user()->toDos()->create($validated);

        return redirect()->route('toDos.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ToDo $toDo): View
    {
        return view('toDos.edit', compact('toDo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ToDo $toDo): RedirectResponse
    {
        $request->validate(['description' => 'required']);
        $toDo->update($request->all());
        return redirect()->route('toDos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ToDo $toDo)
    {
        $toDo->delete();
        return redirect()->route('toDos.index');
    }

    /**
     * Mark a to do as done
     */
    public function toggle(ToDo $toDo): RedirectResponse
    {
        $toDo->update(['completed' => !$toDo->completed]);
        return redirect()->route('toDos.index');
    }
}
