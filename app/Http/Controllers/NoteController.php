<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->notes()->paginate(10);
    }

    public function store(StoreNoteRequest $request)
    {
        $note = $request->user()->notes()->create($request->validated());

        return response()->json($note, 201);
    }

    public function update(UpdateNoteRequest $request, $id)
    {
        $note = Note::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        $note->update($request->validated());

        return response()->json($note);
    }

    public function destroy(Request $request, $id)
    {
        $note = Note::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        $note->delete();

        return response()->json(['message' => 'Note deleted successfully']);
    }
}
