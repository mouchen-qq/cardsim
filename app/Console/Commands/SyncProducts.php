<?php
namespace App\Console\Commands;

use Carbon\Carbon;
use App\xpcard\xpcard;
use App\apis\roodcard;
use App\Models\Products;
use App\Models\ApiSyncLogs;
use App\Models\A2zproviders;
use App\Models\Smmproviders;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\apis\a2zproviders\ApiA2zProviders;
use App\apis\apiproviders\apiproviders;
use App\apis\foxegame;
use App\apis\mzg;

class SyncProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Price And Status Provider Products Synchronization';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $smmproviders = providers_names();//just all names of this providers to check if was linked by product selected api
        $a2zproviders = a2zproviders_names();//just all names of this providers to check if was linked by product selected api

        /* ------ Get All Apis Products Data IF its was active and automatic time not == none --------*/
        $xpcardproducts = $this->xpcardproducts();
        $roodcardproducts = $this->roodcardproducts();
        $mzgproducts = $this->mzgproducts();
        $foxegameproducts = $this->foxegameproducts();
        $a2zproducts = $this->a2zproducts();
        $smmproducts = $this->smmproducts();
        /* ------ END Get All Apis Products Data --------*/
     
        $products = Products::where('selected_api' , '!=' , null)->get();
        foreach($products as $product){
            $saleprice = '';
            $status = '';
            $apiselected = '';
            if ($product->selected_api == 'xpcard' && !empty($xpcardproducts)) {
                $saleprice = $xpcardproducts[$product->api_productid]['sale_price'] ?? $product->cost_price;
                $status = $xpcardproducts[$product->api_productid]['status'] ?? $product->visibility;
                $apiselected = get_custom_api_data('xpcard');

            }elseif ($product->selected_api == 'roodcard' && !empty($roodcardproducts)) {

                $saleprice = $roodcardproducts[$product->api_productid]['sale_price'] ?? $product->cost_price;
                $status = $roodcardproducts[$product->api_productid]['status'] ?? $product->visibility;
                $apiselected = get_custom_api_data('roodcard');

            }elseif ($product->selected_api == 'mzg' && !empty($mzgproducts)) {

                $saleprice = $roodcardproducts[$product->api_productid]['sale_price'] ?? $product->cost_price;
                $status = $product->visibility;
                $apiselected = get_custom_api_data('mzg');

            }elseif ($product->selected_api == 'foxegame' && !empty($foxegameproducts)) {
             
                $saleprice = $foxegameproducts[$product->api_productid]['sale_price'] ?? $product->cost_price;
                $status = $foxegameproducts[$product->api_productid]['status'] ?? $product->visibility;
                $apiselected = get_custom_api_data('foxegame');
        

            }elseif ($product->selected_api == 'smsactivate' && $product->api_number_service != null && $product->api_number_country != null) {
                //can't check
            }elseif ($product->selected_api == 'smshub' && $product->api_number_service != null && $product->api_number_country != null) {
                //can't check
            }elseif (!empty($a2zproviders) && !empty($a2zproducts) && in_array($product->selected_api,$a2zproviders)) {

                $saleprice = $a2zproducts[$product->selected_api][$product->api_productid]['sale_price'] ?? $product->cost_price;
                $status = $a2zproducts[$product->selected_api][$product->api_productid]['status'] ?? $product->visibility;
                $apiselected = A2zproviders::where('name',$product->selected_api)->first();

            }elseif (!empty($smmproviders) && !empty($smmproducts) && in_array($product->selected_api,$smmproviders)) {
                $saleprice = $smmproducts[$product->selected_api][$product->api_productid]['sale_price'] ?? $product->cost_price;
                $status = $product->visibility;
                $apiselected = Smmproviders::where('name',$product->selected_api)->first();
            }
            if ($apiselected && !empty($saleprice) && ($status != $product->visibility || trim($saleprice) != trim($product->cost_price))) {
                ApiSyncLogs::create([
                    'api_provider' => $apiselected->name,
                    'product_name' => $product->name,
                    'price_before' => $product->cost_price,
                    'price_after' => floatval($saleprice),
                    'status_before' => $product->visibility,
                    'status_after' => $status
                ]);

                $product->update([
                    'cost_price' => $apiselected->automatic_price_update == 'yes' ? $saleprice : $product->cost_price,
                    'visibility' => !empty($status) && $apiselected->automatic_status_update == 'yes' ? $status : $product->visibility
                ]);
                $apiselected->update([
                    'last_sync' => Carbon::now()->toDateTimeString()
                ]);
          
            }
        }

    }

    private function xpcardproducts(){
        $xpcardData = [];
        $xpcard = get_custom_api_data('xpcard');

        if ($xpcard) {
            if ($xpcard->status == 'active'
                && ($xpcard->automatic_every != 'none')
                && (Carbon::parse($xpcard->last_sync)->addMinutes($xpcard->automatic_every)->timestamp <= Carbon::now()->timestamp)
                && $xpcard->products->count() > 0
            ) {
                $xpcard = new xpcard();
                $xpcardProducts = $xpcard->getProducts();
                if (!empty($xpcardProducts)) {
                    foreach($xpcardProducts as $value) {
                        $xpcardData[$value['id']] = [
                            'id' => $value['id'],
                            'sale_price' => $value['sale_price'],
                            'status' => $value['status'] == 'active' ? 'active' : 'inactive'
                        ];
                    }
                }
            }
         }
        return $xpcardData;
    }
    private function roodcardproducts(){
        $roodCardData = [];
        $roodcard = get_custom_api_data('roodcard');
        if ($roodcard) {
            if ($roodcard->status == 'active'
                && ($roodcard->automatic_every != 'none')
                && (Carbon::parse($roodcard->last_sync)->addMinutes($roodcard->automatic_every)->timestamp <= Carbon::now()->timestamp)
                && $roodcard->products->count() > 0
                ) {
                $roodcard = new roodcard();
                $roodProducts = $roodcard->getProducts();
                if (!empty($roodProducts)) {
                    foreach($roodProducts as $value) {
                        $roodCardData[$value['id']] = [
                            'id' => $value['id'],
                            'sale_price' => $value['sale_price'],
                            'status' => $value['status'] == 'active' ? 'active' : 'inactive'
                        ];
                    }
                }
            }
         }
        return $roodCardData;
    }
    private function mzgproducts(){
        $mzgData = [];
        $mzg = get_custom_api_data('mzg');
        if ($mzg) {
            if ($mzg->status == 'active'
                && ($mzg->automatic_every != 'none')
                && (Carbon::parse($mzg->last_sync)->addMinutes($mzg->automatic_every)->timestamp <= Carbon::now()->timestamp)
                && $mzg->products->count() > 0
                ) {
                $mzgapi = new mzg();
                $mzgProducts = $mzgapi->getProducts();
                if (!empty($mzgProducts)) {
                    foreach($mzgProducts as $value) {
                        $mzgData[$value['id']] = [
                            'id' => $value['id'],
                            'sale_price' => $value['price']
                        ];
                    }
                }
            }
         }
        return $mzgData;
    }
    private function foxegameproducts(){
        $foxegameData = [];
        $fox = get_custom_api_data('foxegame');
     
        if ($fox) {
            if ($fox->status == 'active'
                && ($fox->automatic_every != 'none')
                && (Carbon::parse($fox->last_sync)->addMinutes($fox->automatic_every)->timestamp <= Carbon::now()->timestamp)
                && $fox->products->count() > 0
                ) {
                  
                $foxapi = new foxegame();
                $foxProducts = $foxapi->getProducts();
               
                if (!empty($foxProducts)) {
                    foreach($foxProducts['products'] as $value) {
                 
                        $foxegameData[$value['id']] = [
                            'id' => $value['id'],
                            'sale_price' => $value['price'],
                            'status' => $value['available'] == 'true' ? 'active' : 'inactive'
                        ];
                    }
                }
            }
         }
        return $foxegameData;
    }
    private function a2zproducts(){
        $a2zData = [];
        $a2zproviders = A2zproviders::where('status','active')->get();
        if (!empty($a2zproviders)) {
            foreach ($a2zproviders as $value) {
                if (($value->automatic_every != 'none')
                && (Carbon::parse($value->last_sync)->addMinutes($value->automatic_every)->timestamp <= Carbon::now()->timestamp)
                && $value->products->count() > 0

                ) {
                    $a2zData[$value->name] = $this->get_custom_a2zproducts($value->url,$value->token);
                }
            }
        }

        return $a2zData;
    }
    private function get_custom_a2zproducts($url,$token){
        $a2zCustomProducts = [];
        $api = new ApiA2zProviders($url,$token);
        $products = $api->products();
        if (!empty($products)) {
            foreach($products as $value) {
                $a2zCustomProducts[$value->id] = [
                    'id' => $value->id,
                    'sale_price' => $value->price,
                    'status' => $value->available == 'true' ? 'active' : 'inactive'
                ];
            }
        }

        return $a2zCustomProducts;
    }

    private function smmproducts(){
        $smmData = [];
        $smmproviders = smmproviders::where('status','active')->get();
        if (!empty($smmproviders)) {
            foreach ($smmproviders as $value) {
                if ($value->automatic_every != 'none'
                && (Carbon::parse($value->last_sync)->addMinutes($value->automatic_every)->timestamp <= Carbon::now()->timestamp)
                && $value->products->count() > 0
                ) {
                    
                    $smmData[$value->name] = $this->get_custom_smmproducts($value->url,$value->token);
                }
            }
        }

        return $smmData;
    }

    private function get_custom_smmproducts($url,$token){
        $smmpanelProducts = [];
        $api = new apiproviders($url,$token);
        $products = $api->services();
        if (!empty($products)) {
            foreach($products as $value) {
                $smmpanelProducts[$value->service] = [
                    'id' => $value->service,
                    'sale_price' => $value->rate
                ];
            }
        }
        return $smmpanelProducts;
    }
}
