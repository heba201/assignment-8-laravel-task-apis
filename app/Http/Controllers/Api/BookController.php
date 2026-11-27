<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Traits\ApiResponseTrait;

class BookController extends Controller
{
    use ApiResponseTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('category:id,name')->paginate(15);
        return $this->successResponse($books, 'books retrieved successfully', 200);
    }

    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'title'       => ['required', 'string', 'max:100'],
                'author'      => ['nullable', 'string', 'max:100'],
                'price'       => ['required', 'numeric', 'min:0'],
                'category_id' => ['required', 'integer', 'exists:categories,id',],
            ],
            [
                'title.required'        => 'Book title is required',
                'title.string'          => 'Book title must be string',
                'author.required'       => 'Book author is required',
                'author.string'         => 'Book author must be string',
                'category_id.required'  => "Category is required",
                'category_id.exists'    => "The selected category not found",
            ]
        );
        $book = Book::create($data);
        return $this->successResponse($book, 'Book added successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       $book = Book::with('category:id,name')->find($id);
        if(!$book){
           return $this->errorResponse('Book not found',404);   
        }
        return $this->successResponse($book, 'Category retrieved successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $book = Book::find($id);
        if(!$book){
         return  $this->errorResponse('Book not found',404);   
        }
        $data = $request->validate(
            [
                'title'       => ['required', 'string', 'max:100'],
                'author'      => ['nullable', 'string', 'max:100'],
                'price'       => ['required', 'numeric', 'min:0'],
                'category_id' => ['required', 'integer', 'exists:categories,id',],
            ],
            [
                'title.required'        => 'Book title is required',
                'title.string'          => 'Book title must be string',
                'author.required'       => 'Book author is required',
                'author.string'         => 'Book author must be string',
                'category_id.required'  => "Category is required",
            ]
        );
        $book->update($data);
        return $this->successResponse($book, 'Book updated successfully', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $book = Book::find($id);
        if(!$book){
          return $this->errorResponse('Book not found',404);   
        }
        $book->delete();
        return $this->successResponse(null, 'Book deleted successfully', 200);
    }

    public function bookSearch(Request $request)
    {
     $books = Book::with('category:id,name');
     $categoryId = $request->query('category_id');
     $title = $request->query('title');
     if(isset($title)){
         $books->where('title','like','%'.$title .'%');
     }
     if(isset($categoryId)){
        $books->where('category_id',$categoryId);
     }
     $data = $books->paginate(15);
     return $this->successResponse($data, 'Books retrived successfully', 200);
    }
}
