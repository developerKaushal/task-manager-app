<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class TaskController extends Controller
{
    public function index()
    {
        $user = JWTAuth::user();
        return Task::where('user_id', $user->id)->get();
    }

    public function store(Request $request)
    {
        $user = JWTAuth::user();

        return Task::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description
        ]);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());
        return $task;
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return response()->json(['message' => 'Task deleted']);
    }
}
