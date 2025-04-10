<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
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
            $people = User::join('people', 'users.id', '=', 'people.id')
                ->join('roles', 'users.rol_id', '=', 'roles.id')
                ->select('people.*', 'users.*', 'roles.name as rol')
                ->orderBy('id', 'desc')->paginate(5);
        } else {
            $people = User::join('people', 'users.id', '=', 'people.id')
                ->join('roles', 'users.rol_id', '=', 'roles.id')
                ->select('people.*', 'users.*', 'roles.name as rol')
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
