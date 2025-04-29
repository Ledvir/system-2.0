<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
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
            $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
                ->select('items.*', 'categories.name as category_name')
                ->orderBy('id', 'desc')->paginate(5);
        } else {
            $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
                ->select('items.*', 'categories.name as category_name')
                ->where('items.'.$criteria, 'like', '%'. $search . '%')
                ->orderBy('id', 'desc')->paginate(5);            
        }
        
        return [
            'pagination' => [
                'current_page'  => $items->currentPage(),
                'from'          => $items->firstItem(),
                'last_page'     => $items->lastPage(),
                'per_page'      => $items->perPage(),                
                'to'            => $items->lastItem(),
                'total'         => $items->total(),
            ],
            'items' => $items
        ];
    }

    public function listItem(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $search = $request->search;
        $criteria = $request->criteria;

        if ($search == '') {
            $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
                ->select('items.*', 'categories.name as category_name')
                ->orderBy('items.id', 'desc')->paginate(5);
        } else {
            $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
                ->select('items.*', 'categories.name as category_name')
                ->where('items.'.$criteria, 'like', '%'. $search . '%')
                ->orderBy('items.id', 'desc')->paginate(5);            
        }
        
        return [            
            'items' => $items
        ];
    }

    public function listItemSale(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $search = $request->search;
        $criteria = $request->criteria;

        if ($search == '') {
            $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
                ->select('items.*', 'categories.name as category_name')
                ->where('items.stock', '>', 0)
                ->orderBy('id', 'desc')->paginate(5);
        } else {
            $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
                ->select('items.*', 'categories.name as category_name')
                ->where('items.'.$criteria, 'like', '%'. $search . '%')
                ->where('items.stock', '>', 0)
                ->orderBy('items.id', 'desc')->paginate(5);            
        }
        
        return [            
            'items' => $items
        ];
    }

    public function listPdf() {
        $items = Item::join('categories', 'items.category_id', '=', 'categories.id')
            ->select('items.*', 'categories.name as category_name')
            ->orderBy('items.name', 'desc')->get();

        $cont = Item::count();

        $pdf = \PDF::loadView('pdf.itemspdf', ['items' => $items, 'cont' => $cont]);

        return $pdf->download('items.pdf');
    }

    public function searchItem(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $filter = $request->filter;
        $items = Item::where('code', '=', $filter)
            ->select('id', 'name')->orderBy('name', 'asc')->take(1)->get();

        return ['items' => $items];
    }

    public function searchItemSale(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $filter = $request->filter;
        $items = Item::where('code', '=', $filter)
            ->select('id', 'name', 'stock', 'sale_price')
            ->where('stock', '>', 0)
            ->orderBy('name', 'asc')->take(1)->get();

        return ['items' => $items];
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

        $item = new Item;

        $item->category_id = $request->category_id;
        $item->code = $request->code;
        $item->name = $request->name;
        $item->sale_price = $request->sale_price;
        $item->stock = $request->stock;
        $item->description = $request->description;
        $item->status = 1;

        $item->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $item = Item::find($request->id);

        $item->category_id = $request->category_id;
        $item->code = $request->code;
        $item->name = $request->name;
        $item->sale_price = $request->sale_price;
        $item->stock = $request->stock;
        $item->description = $request->description;
        $item->status = 1;
        
        $item->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Item $item)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $item = Item::find($request->id);

        $item->status = 0;
 
        $item->save();
    }

    public function restore(Request $request, Item $item)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }
        
        $item = Item::find($request->id);

        $item->status = 1;
 
        $item->save();
    }
}
