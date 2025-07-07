<?php

namespace App\Http\Controllers\admin;

use Carbon\Carbon;
use App\Models\Orders;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
     /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    } 
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $orders = Orders::whereBetween('created_at', [now()->startOfDay(),now()->endOfDay()])
                    ->where('status','=','completed')
                    ->get();
        
        $ordersmonths = Orders::select('id','profit', 'total','dist_profit' , 'created_at')
            ->where('status','completed')
            ->whereYear('created_at', date('Y'))
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('m');
            }
            );
        $sumtotal = 0;
        $sumprofit = 0;
        $sum_dist_profit = 0;
        $ordermcount = [];
        $orderArr = [];
        foreach ($ordersmonths as $key => $value) {
            $ordermcount[(int)$key] = [$value->sum('total'),$value->sum('profit'),$value->sum('dist_profit')];
            $sumtotal += $value->sum('total');
            $sumprofit += $value->sum('profit');
            $sum_dist_profit += $value->sum('dist_profit');
        }
        for($i = 1; $i <= 12; $i++){
            if(!empty($ordermcount[$i])){
                $orderArr[$i] = $ordermcount[$i];    
            }else{
                $orderArr[$i] = [0,0,0];    
            }
        }   
        $this_year_sales = '';
        foreach ($orderArr as $ddd) {
            $this_year_sales .= $ddd[0].",";
        }
        $this_year_our_profit = '';
        foreach ($orderArr as $ddd) {
            $this_year_our_profit .= $ddd[1].",";
        }
        $this_year_dist_profit = '';
        foreach ($orderArr as $ddd) {
            $this_year_dist_profit .= $ddd[2].",";
        }
                          

        return view('admin.dashboard',compact('orders','this_year_sales','this_year_our_profit','this_year_dist_profit','sumtotal','sumprofit','sum_dist_profit'));
    }

    public function charts(Request $request){
        $orders = Orders::select('id', 'profit', 'total', 'dist_profit', 'created_at')
                    ->where('status', 'completed');

    if ($request->value == 'today') {
        $orders->whereBetween('created_at', [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()]);
    } elseif ($request->value == 'yesterday') { // Corrected typo: 'yestrday' to 'yesterday'
        $orders->whereDate('created_at', Carbon::yesterday()); // Using Carbon::yesterday() is cleaner
    } elseif ($request->value == 'this_week') {
        $orders->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
    } elseif ($request->value == 'this_month') {
        $orders->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
    } elseif ($request->value == 'last_month') {
        $lastMonth = Carbon::now()->subMonth();
        $orders->whereMonth('created_at', $lastMonth->month)
               ->whereYear('created_at', $lastMonth->year);
    } elseif ($request->value == 'this_year') {
        $orders->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]);
    }

    // You should only call `get()` or `sum()` once, at the very end,
    // after all conditions have been applied to the query builder.
    // The sum methods automatically execute the query.

    $data['total'] = $orders->sum('total');
    $data['profit'] = $orders->sum('profit');
    $data['dist_profit'] = $orders->sum('dist_profit');

    return response()->json($data);
    }
}