<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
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
            $roles = Role::orderBy('id', 'desc')->paginate(5);
        } else {
            $roles = Role::where($criteria, 'like', '%'. $search . '%')->orderBy('id', 'desc')->paginate(5);
        }
        
        return [
            'pagination' => [
                'current_page'  => $roles->currentPage(),
                'from'          => $roles->firstItem(),
                'last_page'     => $roles->lastPage(),
                'per_page'      => $roles->perPage(),                
                'to'            => $roles->lastItem(),
                'total'         => $roles->total(),
            ],
            'roles' => $roles
        ];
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        //
    }

    public function selectRole(Request $request)
    {
        $roles = Role::where('status', '=', 1)    
            ->select('id', 'name')
            ->orderBy('name', 'asc')->get();
        
        return ['roles' => $roles];
    }
}
