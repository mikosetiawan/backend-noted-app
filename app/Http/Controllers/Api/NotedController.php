<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Noted;
use Illuminate\Http\Request;

class NotedController extends Controller
{
    //

    // Show in content noted
    public function index() {
        $noteds = Noted::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'List noted contents',
            'data' => $noteds
        ], 200);
    }


    // created content noted
    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'dated' => 'required|date',
            'content' => 'required|string'
        ]);

        $noted = Noted::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Noted created Successfull!',
            'data' => $noted,
        ], 201);
    }


    // Spesific content detail
    public function show($id) {
        $noted = Noted::find($id);

        if(!$noted){
            return response()->json([
                'status' => false,
                'message' => 'No found datas!'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $noted,
        ], 200);
    }


    // updated content
     public function update(Request $request, $id)
    {
        $noted = Noted::find($id);

        if (!$noted) {
            return response()->json([
                'status' => false,
                'message' => 'Note not found',
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'dated' => 'sometimes|date',
            'content' => 'nullable|string',
        ]);

        $noted->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Note updated successfully',
            'data' => $noted,
        ], 200);
    }



    // Deleted content
     public function destroy($id)
    {
        $noted = Noted::find($id);

        if (!$noted) {
            return response()->json([
                'status' => false,
                'message' => 'Note not found',
            ], 404);
        }

        $noted->delete();

        return response()->json([
            'status' => true,
            'message' => 'Note deleted successfully',
        ], 200);
    }
}
