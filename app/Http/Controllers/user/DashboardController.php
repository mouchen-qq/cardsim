<?php

namespace App\Http\Controllers\user;

use Cookie;
use App\Models\Orders;
use App\Models\Slider;
use App\Apis\Xpcard;
use App\Models\Alerts;
use App\Models\Company;
use App\Models\Currency;
use App\Apis\checkPlayer;
use App\Models\Categories;
use App\Helpers\UserPanel;
use App\Models\TextSlider;
use App\Models\CompanyNotes;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ApiProvider;
use Illuminate\Support\Facades\Auth;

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

      
        $user = Auth::user();
        
        $allorders = Orders::where('user_id',$user->id)->count();
        $waiting = Orders::where('user_id',$user->id)
                    ->where(function ($query) {
                        $query->where('status','processing')
                            ->orWhere('status','pending');
                    })
                    ->count();
        $rejected = Orders::where('user_id',$user->id)->where('status','reject')
                    ->count();
                    
        $sliders = Slider::where('status','active')->orderby('orderby')->get();
        $textsliders = TextSlider::orderby('orderby')->get();
        $pendingpayment = Transactions::where('user_id',$user->id)->where('status','pending')->sum('total');
     
        $companies = Company::whereHas('products', function($query){
            $query->where('status', 'active');
        })->visible($user->role_as)->orderBy('sortby')->get();
        //alerts
        $readedAlerts = json_decode(request()->cookie('aud')); 
        $alerts = Alerts::all()->except($readedAlerts);
        $categories = Categories::where('status','active')->get();
        return view('user.dashboard',compact('categories','alerts','textsliders','sliders','user','companies','allorders','waiting','rejected','pendingpayment'));
    }
    public function GetProducts(Request $request)
    {
        $company = Company::where('id',$request->value)->where('status','active')->first();
        if ($company) {
            $data = UserPanel::company_products($company);
            return response()->json(['msg' => 'success', 'message' => $data]);
        }
        
        return response()->json(['msg' => 'warning', 'message' => 'notgood']);
    }
    public function make_all_read(Request $request)
    {
        Auth::user()->unreadNotifications->markAsRead();
        return true;
    }
    public function notifications()
    {
        $user = Auth::user();
        $notifications  = $user->Notifications()->latest()->paginate();
        return view('user.notifications',compact('notifications'));
    }

   public function search_companies(Request $request)
    {
        $value = $request->value;
        $category = $request->category;
        if (!empty($category)) {
            $company = Company::whereHas('products', function($query){
                $query->where('status', 'active');
            })->where('category_id',$category)->where('name', 'LIKE', '%'.$value.'%')->visible(Auth::user()->role_as)->orderBy('sortby')->get();
        }else{
            $company = Company::whereHas('products', function($query){
                $query->where('status', 'active');
            })->where('name', 'LIKE', '%'.$value.'%')->visible(Auth::user()->role_as)->orderBy('sortby')->get();
        }
       
        if ($company) {
            $data = UserPanel::company_search($company);
            return response()->json(['msg' => 'success', 'message' => $data]);
        }
        
        return response()->json(['msg' => 'warning', 'message' => 'notgood']);
    }
    public function support()
    {
       
        
        return view('user.support');
    }
    public function set_currency(string $value)
    {
        $user = Auth::user();
        $currency = Currency::where('short',$value)->first();
        $user->update([
            'currency' => $currency->id
        ]);
        return redirect()->back();
    }
    
     public function read_alert(Request $request)
    {
        $year = time() + 60 * 60 * 24 * 365;
        $getdata = !empty(request()->cookie('aud')) ? json_decode(request()->cookie('aud')) : [];
        $getdata[] =  $request->value;
        Cookie::queue('aud', json_encode($getdata) ,$year);
        return 'good';
    }
    public function GetCategoryProducts(String $slug){
        $user = Auth::user();
        $category = Categories::where('slug',$slug)->where('status','active')->first();
        if ($category) {
            $companies = Company::where('category_id',$category->id)->visible($user->role_as)->orderBy('sortby')->get();;
            return view('user.categories',compact('category','companies','user'));
        }
        return redirect('/panel');
    }
    public function search_for_player(Request $request)
    {
        $company = Company::find($request->product);
        $result = ''; 
        if ($company) {
            if ($company->check_player_api == 'bots') {
                if ($company->check_player_type == 'pubg') {
                    $result = checkPlayer::pubg($request->value);
                }elseif ($company->check_player_type == 'freefire') {
                    $result = checkPlayer::freefire($request->value);
                }elseif ($company->check_player_type == 'likee') {
                    $result = checkPlayer::likee($request->value);
                }elseif ($company->check_player_type == 'bigolive') {
                    $result = checkPlayer::bigolive($request->value);
                }elseif ($company->check_player_type == 'hiya') {
                    $result = checkPlayer::hiya($request->value);
                }
            }elseif ($company->check_player_api == 'xpcard') {
                $provider = ApiProvider::where('name','Xpcard')->first();
                $xpcard = new Xpcard($provider);
                $result = $xpcard->checkplayer($request->value,$company->check_player_type);
            }
            if (!empty($result)) {
                $data = [
                    'id' => $request->value,
                    'result' => $result
                ];
                session()->put('PlayerCheck', $data);
                return response()->json(['msg' => 'success', 'message' => $result]);
            }
            
        }
        return response()->json(['msg' => 'error', 'message' => 'Contact Support!']);
    }

}
