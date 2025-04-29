<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class CustomerController extends Controller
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
            $people = Person::orderBy('id', 'desc')->paginate(5);
        } else {
            $people = Person::where($criteria, 'like', '%'. $search . '%')->orderBy('id', 'desc')->paginate(5);
        }
        
        return [
            'pagination' => [
                'current_page'  => $people->currentPage(),
                'from'          => $people->firstItem(),
                'last_page'     => $people->lastPage(),
                'per_page'      => $people->perPage(),                
                'to'            => $people->lastItem(),
                'total'         => $people->total(),
            ],
            'people' => $people
        ];
    }

    public function selectCustomer(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $filter = $request->filter;
        $customers = Person::where('name', 'like', '%'. $filter . '%')
            ->orWhere('document_number', 'like', '%'. $filter . '%')
            ->select('id', 'name', 'document_number')
            ->orderBy('name', 'asc')->get();

        return ['customers' => $customers];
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

        $person = new Person;

        $person->name = $request->name;
        $person->document_type = $request->document_type;
        $person->document_number = $request->document_number;
        $person->address = $request->address;
        $person->phone = $request->phone;
        $person->email = $request->email;

        $person->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(Person $person)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Person $person)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $person = Person::find($request->id);
        
        $person->name = $request->name;
        $person->document_type = $request->document_type;
        $person->document_number = $request->document_number;
        $person->address = $request->address;
        $person->phone = $request->phone;
        $person->email = $request->email;
        
        $person->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Person $person)
    {
        //
    }
}
