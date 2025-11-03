<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->books();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->paginate(10);
    }

    public function store(StoreBookRequest $request)
    {
        $book = $request->user()->books()->create($request->validated());
        return response()->json($book, 201);
    }

    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        $book->update($request->validated());

        return response()->json($book);
    }

    public function destroy(Request $request, $id)
    {
        $book = Book::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        $book->delete();

        return response()->json(['message' => 'Book deleted successfully']);
    }
}
    