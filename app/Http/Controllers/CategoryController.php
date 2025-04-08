<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $search = $request->search;
        $criteria = $request->criteria;

        if ($search == '') {
            $categories = Category::orderBy('id', 'desc')->paginate(5);
        } else {
            $categories = Category::where($criteria, 'like', '%'. $search . '%')->orderBy('id', 'desc')->paginate(5);
        }
        
        return [
            'pagination' => [
                'current_page'  => $categories->currentPage(),
                'from'          => $categories->firstItem(),
                'last_page'     => $categories->lastPage(),
                'per_page'      => $categories->perPage(),                
                'to'            => $categories->lastItem(),
                'total'         => $categories->total(),
            ],
            'categories' => $categories
        ];
    }

    public function selectCategory(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $categories = Category::where('condition', '=', '1')
            ->select('id', 'name')->orderBy('name', 'asc')->get();

        return ['categories' => $categories];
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
        if (!$request->ajax()) {
            return redirect('/');
        }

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
        if (!$request->ajax()) {
            return redirect('/');
        }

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
        if (!$request->ajax()) {
            return redirect('/');
        }

        $category = Category::find($request->id);

        $category->condition = 0;
 
        $category->save();
    }

    public function restore(Request $request, Category $category)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }
        
        $category = Category::find($request->id);

        $category->condition = 1;
 
        $category->save();
    }
}
