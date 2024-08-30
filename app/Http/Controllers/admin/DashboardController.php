<?php

namespace App\Http\Controllers\admin;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Orders;
use App\Models\Company;
use App\Models\Products;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;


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
        $totalsalles = $orders->sum('total');
        $totalrevenues = $orders->sum('profit');
        $totalorders = $orders->count();
        $transcompleted = User::sum('balance');//changed
        $products = Products::all()->count();
        $company = Company::all()->count();

     
        $topusers = User::whereHas('orders')
                ->withCount(['orders AS users_sum' => function (Builder $query) {
                    $query->select(DB::raw("SUM(total) as user_sum"))->where('status', 'completed');
                }])
                ->orderByDesc('users_sum')
                ->limit(6)
                ->get();
        $topproducts = Products::whereHas('orders')
                    ->withCount(['orders AS products_sum' => function (Builder $query) {
                        $query->select(DB::raw("SUM(total) as product_sum"))->where('status', 'completed');
                    }])
                    ->orderByDesc('products_sum')
                    ->limit(6)
                    ->get(); 
        
                    $ordersmonths = Orders::select('id','profit', 'total' , 'created_at')
                            ->where('status','completed')
                            ->whereYear('created_at', date('Y'))
                            ->get()
                            ->groupBy(function($date) {
                                return Carbon::parse($date->created_at)->format('m');
                            }
                            );
                            $sumtotal = 0;
                            $sumprofit = 0;
                            $ordermcount = [];
                            $orderArr = [];
                            foreach ($ordersmonths as $key => $value) {
                                $ordermcount[(int)$key] = [$value->sum('total'),$value->sum('profit')];
                                $sumtotal += $value->sum('total');
                                $sumprofit += $value->sum('profit');
                            }
                            for($i = 1; $i <= 12; $i++){
                                if(!empty($ordermcount[$i])){
                                    $orderArr[$i] = $ordermcount[$i];    
                                }else{
                                    $orderArr[$i] = [0,0];    
                                }
                            }   
                            $allsales = '';
                            foreach ($orderArr as $ddd) {
                                $allsales .= $ddd[0].",";
                            }
                            $allprofits = '';
                            foreach ($orderArr as $ddd) {
                                $allprofits .= $ddd[1].",";
                            }
                          
                            
        return view('admin.dashboard',compact('totalsalles','totalrevenues','transcompleted','totalorders','products','company','topusers','topusers','topproducts','allsales','allprofits','sumtotal','sumprofit'));
    }
}