<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();

        return $categories;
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
        $category = new Category;

        $category->name = $request->name;
        $category->description = $request->description;
        $category->condition = 1;

        $category->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {        
        $category = Category::find($request->id);
        $category->name = $request->name;
        $category->description = $request->description;
        $category->condition = 1;
        
        $category->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Category $category)
    {
        $category = Category::find($request->id);

        $category->condition = 0;
 
        $category->save();
    }

    public function restore(Request $request, Category $category)
    {
        $category = Category::find($request->id);

        $category->condition = 1;
 
        $category->save();
    }
}
