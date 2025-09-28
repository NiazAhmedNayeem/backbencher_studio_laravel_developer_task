<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index(){
        $tasks = Task::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    public function create(){
        return view('task.create');
    }

    
    public function store(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'title.*' => 'required|string|max:255',
                'description.*' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            $titles = $request->title;
            $descriptions = $request->description;

            $tasks = [];
            foreach ($titles as $index => $title) {
                $tasks[] = [
                    'title'       => $title,
                    'description' => $descriptions[$index] ?? null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }

            Task::insert($tasks);

            return response()->json([
                'success' => true,
                'message' => "Tasks inserted successfully!",
                'data' => $tasks,
            ], 201);
            
        }catch(\Exception $e){
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
        
    }
}
