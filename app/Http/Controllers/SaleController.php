<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use App\Notifications\NotifyAdmin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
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
            $sales = Sale::join('people', 'sales.customer_id', '=', 'people.id')
                ->join('users', 'sales.user_id', '=', 'users.id')
                ->select('sales.*', 'people.name', 'users.user')
                ->orderBy('sales.id', 'desc')->paginate(5);
        } else {
            $sales = Sale::join('people', 'sales.customer_id', '=', 'people.id')
                ->join('users', 'sales.user_id', '=', 'users.id')
                ->select('sales.*', 'people.name', 'users.user')
                ->where('sales.'.$criteria, 'like', '%'. $search . '%')
                ->orderBy('sales.id', 'desc')->paginate(5);
        }
        
        return [
            'pagination' => [
                'current_page'  => $sales->currentPage(),
                'from'          => $sales->firstItem(),
                'last_page'     => $sales->lastPage(),
                'per_page'      => $sales->perPage(),                
                'to'            => $sales->lastItem(),
                'total'         => $sales->total(),
            ],
            'sales' => $sales
        ];
    }

    public function getHeader(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $id = $request->id;

        $sale = Sale::join('people', 'sales.customer_id', '=', 'people.id')
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->select('sales.*', 'people.name', 'users.user')
            ->where('sales.id', '=', $id)
            ->orderBy('sales.id', 'desc')->take(1)->get();
        
        return ['sale' => $sale];
    }

    public function getDetails(Request $request) {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $id = $request->id;

        $details = SaleDetail::join('items', 'sale_details.item_id', '=', 'items.id')
            ->select('sale_details.quantity', 'sale_details.price', 'sale_details.discount', 'items.name as item')
            ->where('sale_details.sale_id', '=', $id)
            ->orderBy('sale_details.id', 'desc')->get();
        
        return ['details' => $details];
    }

    public function pdf(Request $request, $id) {
        $sale = Sale::join('people', 'sales.customer_id', '=', 'people.id')
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->select('sales.*', 'people.*', 'users.user')
            ->where('sales.id', '=', $id)
            ->orderBy('sales.id', 'desc')->take(1)->get();
        
        $details = SaleDetail::join('items', 'sale_details.item_id', '=', 'items.id')
            ->select('sale_details.quantity', 'sale_details.price', 'sale_details.discount', 'items.name as item')
            ->where('sale_details.sale_id', '=', $id)
            ->orderBy('sale_details.id', 'desc')->get();
        
        $saleNumber = Sale::select('receipt_number')->where('id', $id)->get();

        $pdf = \PDF::loadView('pdf.sale', ['sale' => $sale, 'details' => $details]);

        return $pdf->download('sale-' . $saleNumber[0]->receipt_number . '.pdf');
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

            $sale = new Sale();

            $sale->customer_id = $request->customer_id;
            $sale->user_id = \Auth::user()->id;
            $sale->receipt_type = $request->receipt_type;
            $sale->receipt_series = $request->receipt_series;
            $sale->receipt_number = $request->receipt_number;
            $sale->datetime = $mytime->toDateTimeString();
            $sale->tax = $request->tax;
            $sale->total = $request->total;
            $sale->status = 'Registered';

            $sale->save();

            
            $details = $request->data; // Array of details.

            foreach ($details as $key => $value) {

                $detail = new SaleDetail();

                $detail->sale_id = $sale->id;
                $detail->item_id = $value['item_id'];
                $detail->quantity = $value['quantity'];
                $detail->price = $value['price'];
                $detail->discount = $value['discount'];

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
            return [
                'id' => $sale->id
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;            
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale, Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        $sale = Sale::find($request->id);

        $sale->status = 'Canceled';
 
        $sale->save();
    }
}
