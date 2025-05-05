<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\User;
use App\Notifications\NotifyAdmin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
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
            $purchases = Purchase::join('people', 'purchases.supplier_id', '=', 'people.id')
                ->join('users', 'purchases.user_id', '=', 'users.id')
                ->select('purchases.*', 'people.name', 'users.user')
                ->orderBy('purchases.id', 'desc')->paginate(5);
        } else {
            $purchases = Purchase::join('people', 'purchases.supplier_id', '=', 'people.id')
                ->join('users', 'purchases.user_id', '=', 'users.id')
                ->select('purchases.*', 'people.name', 'users.user')
                ->where('purchases.'.$criteria, 'like', '%'. $search . '%')
                ->orderBy('purchases.id', 'desc')->paginate(5);
        }
        
        return [
            'pagination' => [
                'current_page'  => $purchases->currentPage(),
                'from'          => $purchases->firstItem(),
                'last_page'     => $purchases->lastPage(),
                'per_page'      => $purchases->perPage(),                
                'to'            => $purchases->lastItem(),
                'total'         => $purchases->total(),
            ],
            'purchases' => $purchases
        ];
    }

    public function getHeader(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $id = $request->id;

        $purchase = Purchase::join('people', 'purchases.supplier_id', '=', 'people.id')
            ->join('users', 'purchases.user_id', '=', 'users.id')
            ->select('purchases.*', 'people.name', 'users.user')
            ->where('purchases.id', '=', $id)
            ->orderBy('purchases.id', 'desc')->take(1)->get();
        
        return ['purchase' => $purchase];
    }

    public function getDetails(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $id = $request->id;

        $details = PurchaseDetail::join('items', 'purchase_details.item_id', '=', 'items.id')
            ->select('purchase_details.quantity', 'purchase_details.price', 'items.name as item')
            ->where('purchase_details.id', '=', $id)
            ->orderBy('purchase_details.id', 'desc')->get();
        
        return ['details' => $details];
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

            $mytime = Carbon::now('America/Lima');

            $purchase = new Purchase;

            $purchase->supplier_id = $request->supplier_id;
            $purchase->user_id = \Auth::user()->id;
            $purchase->receipt_type = $request->receipt_type;
            $purchase->receipt_series = $request->receipt_series;
            $purchase->receipt_number = $request->receipt_number;
            $purchase->datetime = $mytime->toDateTimeString();
            $purchase->tax = $request->tax;
            $purchase->total = $request->total;
            $purchase->status = 'Registered';

            $purchase->save();

            
            $details = $request->data; // Array of details.

            foreach ($details as $key => $value) {

                $detail = new PurchaseDetail();

                $detail->purchase_id = $purchase->id;
                $detail->item_id = $value['item_id'];
                $detail->quantity = $value['quantity'];
                $detail->price = $value['price'];

                $detail->save();
            }

            $currentDate = date('Y-m-d');
            $numberSales = DB::table('sales')->whereDate('created_at', $currentDate)->count();
            $numberPurchases = DB::table('purchases')->whereDate('created_at', $currentDate)->count();

            $dataArray = [
                'sales' => [
                    'number' => $numberSales,
                    'msj' => 'Sales'
                ],
                'purchases' => [
                    'number' => $numberPurchases,
                    'msj' => 'Purchases'
                ]
            ];

            $allUsers = User::all();

            foreach ($allUsers as $notify) {
                User::findOrFail($notify->id)->notify(new NotifyAdmin($dataArray));
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;            
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase, Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $purchase = Purchase::find($request->id);

        $purchase->status = 'Canceled';
 
        $purchase->save();
    }
}
