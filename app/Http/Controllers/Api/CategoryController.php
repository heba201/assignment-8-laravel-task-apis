<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Traits\ApiResponseTrait;

class CategoryController extends Controller
{
    use ApiResponseTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::paginate(15);
        return $this->successResponse($categories, 'Categories retrieved successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string','max:255'],
        ],
        [
           'name.required'=>'Category name is required',
           'name.string'=>'Category name must be string',
           'description.string'=>'Category description must be string',
           'description.max'=>'Category description must not exceed 255 characters',
        ]
        );
         $category = Category::create($data);
         return $this->successResponse($category, 'Category added successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = Category::find($id);
        if(!$category){
          return $this->errorResponse('Category not found',404);   
        }
        return $this->successResponse($category, 'Category retrieved successfully', 200);
    }

     
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $category = Category::find($id);
        if(!$category){
           return $this->errorResponse('Category not found',404);   
        }
         $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string','max:255'],
        ],
        [
           'name.required'=>'Category name is required',
           'name.string'=>'Category name must be string',
           'description.string'=>'Category description must be string',
           'description.max'=>'Category description must not exceed 255 characters',
        ]
        );
        $category->update($data);
        return  $this->successResponse($category, 'Category updated successfully', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        if(!$category){
          return $this->errorResponse('Category not found',404);   
        }
        if($category->books()->exists()){
           return $this->errorResponse('Cannot delete category because it has related books',409);   
        }
        $category->delete();
        return $this->successResponse(null, 'Category deleted successfully', 200);
    }
}
