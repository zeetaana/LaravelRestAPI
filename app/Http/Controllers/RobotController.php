<?php

namespace App\Http\Controllers;

use App\Models\robot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RobotController extends Controller
{
    public function chatWithDeepseek(Request $request)
    {
        $userMessage = $request->input('prompt', 'Halo DeepSeek, apa kabar?');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('API_OPENAI_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'deepseek/deepseek-chat',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $userMessage
                ]
            ]
        ])->json();

        return response()->json([
            'user_message' => $userMessage,
            'deepseek_reply' => $response['choices'][0]['message']['content'] ?? 'No reply',
        ]);
    }

    public function index()
    {
        return Response() -> json(robot::all(),200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validatedData = $request->validate([
            'nama' => 'required|string',
            'type' => 'required|string',
            'tahun_keluar' => 'required|date',
        ]);

        robot::create($validatedData);

        return response()->json(robot::all(), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $robot = robot::findOrFail($id);
        return response()->json($robot,200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(robot $robot)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $robot = robot::find($id);
        if(!$robot) {
            return response()->json(['message' => 'Robot not found'], 404);
        }
        $robot->update($request->all());
        return response()->json($robot, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(robot $robot)
    {
        if (!$robot) {
            return response()->json(['message' => 'Robot not found'], 404);
        }
        $robot->delete();
        return response()->json(['message' => 'Robot deleted successfully'], 200);
    }
}
