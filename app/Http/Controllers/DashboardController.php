<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{    
    public function __invoke(Request $request)
    {
        $year = date('Y');

        $purchases = DB::table('purchases as p')
            ->select(
                DB::raw("strftime('%m', p.datetime) as month"),
                DB::raw("strftime('%Y', p.datetime) as year"),
                DB::raw('SUM(p.total) as total')
            )
            ->whereYear('p.datetime', $year)
            ->groupBy(DB::raw("strftime('%m', p.datetime)"), DB::raw("strftime('%Y', p.datetime)"))
            ->get();

        $sales = DB::table('sales as s')
            ->select(
                DB::raw("strftime('%m', s.datetime) as month"),
                DB::raw("strftime('%Y', s.datetime) as year"),
                DB::raw('SUM(s.total) as total')
            )
            ->whereYear('s.datetime', $year)
            ->groupBy(DB::raw("strftime('%m', s.datetime)"), DB::raw("strftime('%Y', s.datetime)"))
            ->get();

        return ['purchases'=>$purchases, 'sales'=>$sales, 'year'=>$year];
    }
}
