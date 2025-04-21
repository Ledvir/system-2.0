<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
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
            $people = Supplier::join('people', 'suppliers.id', '=', 'people.id')
                ->select('people.*', 'suppliers.contact', 'suppliers.contact_phone')
                ->orderBy('id', 'desc')->paginate(5);
        } else {
            $people = Supplier::join('people', 'suppliers.id', '=', 'people.id')
            ->select('people.*', 'suppliers.contact', 'suppliers.contact_phone')
            ->where('people.'.$criteria, 'like', '%'. $search . '%')
            ->orderBy('id', 'desc')->paginate(5);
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

    public function selectSupplier(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $filter = $request->filter;
        $suppliers = Supplier::join('people', 'suppliers.id', '=', 'people.id')
            ->where('people.name', 'like', '%'. $filter . '%')
            ->orWhere('people.document_number', 'like', '%'. $filter . '%')
            ->select('people.id', 'people.name', 'people.document_number')
            ->orderBy('people.name', 'asc')->get();

        return ['suppliers' => $suppliers];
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

        try {
            DB::beginTransaction();

            $person = new Person;

            $person->name = $request->name;
            $person->document_type = $request->document_type;
            $person->document_number = $request->document_number;
            $person->address = $request->address;
            $person->phone = $request->phone;
            $person->email = $request->email;

            $person->save();


            $supplier = new Supplier();

            $supplier->contact = $request->contact;
            $supplier->contact_phone = $request->contact_phone;
            $supplier->id = $person->id;

            $supplier->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;            
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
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

        try {
            DB::beginTransaction();

            // First search for the supplier to modify.
            $supplier = Supplier::find($request->id);

            $person = Person::find($supplier->id);

            $person->name = $request->name;
            $person->document_type = $request->document_type;
            $person->document_number = $request->document_number;
            $person->address = $request->address;
            $person->phone = $request->phone;
            $person->email = $request->email;

            $person->save();


            $supplier->contact = $request->contact;
            $supplier->contact_phone = $request->contact_phone;

            $supplier->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;            
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        //
    }
}
