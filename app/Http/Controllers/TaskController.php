<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create()
    {
        return view('task.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $request->session()->put('task', $request->only('title', 'description'));
        $request->session()->flash('success', 'Task submitted successfully!');

        return redirect()->route('task.confirmation');
    }

    public function confirmation(Request $request)
    {
        $task = $request->session()->get('task');

        return view('task.confirmation', compact('task'));
    }
}
