<?php
namespace App\Console\Commands;

use App\Apis\Helper\ApiConfig;
use App\Models\ApiProvider;
use App\Models\ApiSyncLogs;
use App\Models\Products;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Price And Status Products Providers Synchronization';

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
        $products = Products::whereNull('parent_id')->where('type' ,'apis')->where('enable_sync','active')->get();
        if (!$products) {
            return;
        }
        //get all api product better than (if we have 100 product and each product has 4 apis atleast then 400 api call)
        $providers = ApiProvider::where('status','active')->where('sync_price_status','active')->get();
        $productApiJson = [];
        if ($providers) {
            foreach ($providers as $provider) {
                $api = ApiConfig::initializeApi($provider);
                if (!$api) { continue; }
                $productApiJson[$provider->name] = $api->getProducts(); 
            }
        }
        
        foreach($products as $product){


            if (Carbon::parse($product->last_sync)->addMinutes($product->automatic_every)->timestamp <= Carbon::now()->timestamp && $product->productApi->count() > 0) {
            
                $notesMarked = []; //start notes
                
                /*----------------- START PRODUCT APIS SYNC -------------------------*/
                foreach ($product->productApi as $productApi) {
                    
                    $provider = ApiProvider::where('name', $productApi->provider_name)
                                        ->where('status','active')
                                        ->where('sync_price_status','active')
                                        ->first();

                    if (!$provider) { continue; }
                    
                    $api = ApiConfig::initializeApi($provider);

                    if (!$api) { continue; }
                    
                    $products_json = $productApiJson[$provider->name]; 

                    $provider_id = $productApi->provider_product_id;

                    $filteredArray = array_filter($products_json, function($product) use ($provider_id) {
                        return $product['id'] == $provider_id;
                    });

                    $filteredArray = array_shift($filteredArray) ?? '';

                    if (is_array($filteredArray)) {//api called and check if price change or available change
                        $api_price_filterd = trim($filteredArray['price']);  // Round to 8 decimal places
                        $api_available_status = $filteredArray['available'];  // Ensuring available is a boolean

                        $epsilon = 0.0000001;
                        if (abs($productApi->price - $api_price_filterd) > $epsilon || $productApi->available != $filteredArray['available']) { 
                            $provider_before = $productApi->price . ' - ' . ($productApi->available == true ? 'متوفر' : 'غير متوفر');
                            
                            $productApi->update([
                                'price' => is_numeric($api_price_filterd) ? trim($api_price_filterd) : $productApi->price,
                                'available' => $api_available_status == true ? true : false
                            ]);
                        
                            $provider_after = ($api_price_filterd) . ' - ' . ($api_available_status == true ? 'متوفر' : 'غير متوفر');
                            
                            $notesMarked[] = 'تم تعديل المزود: ' . $productApi->provider_name . ' من سعر وحالة: '. $provider_before . ' إلى سعر وحالة: ' . $provider_after  . '.' . '\n';
                        }
                        
                    }else{
                        $productApi->update([
                            'available' => false
                        ]);
                    }
                    
                }
                /*----------------- END PRODUCT APIS SYNC -------------------------*/

                /*--------------------SELECT LOWEST AVAILABLE API PRICE -----------*/
                $selectedProductApi = null;
                if ($product->automatic_choose_lowest_price == 'active') {
                    $selectedProductApi = $product->productApi
                                        ->where('available', true)
                                        ->sortBy('price')
                                        ->first();
                    
                    if ($selectedProductApi) {
                        $product->productApi()->update([
                            'default' => 'off'
                        ]);
    
                        $product->productApi()->where('id', $selectedProductApi->id)->update([
                            'default' => 'on'
                        ]);
                        $notesMarked[] = 'تم تحديد ' . $selectedProductApi->provider_name . ' كأرخص سعر متوفر.' . '\n';
                    }
                }else{ //cehck if currenct selected api was available
                    $selectedProductApi = $product->productApi
                                        ->where('default', 'on')
                                        ->where('available', true)
                                        ->first();
                }
                /*--------------------END SELECT LOWEST AVAILABLE API PRICE -----------*/
              
                if ($selectedProductApi) {
                    $cost_price = $selectedProductApi->price;
                    $productProfiteRate = $product->profit_rate;
                    $visibility = $selectedProductApi->available == true ? 'active' : 'inactive';
                    
                    $sale_price = $product->sale_price;
                    if (!empty($productProfiteRate) && $productProfiteRate > 0) {
                        $sale_price = ($cost_price * ($productProfiteRate / 100)) + $cost_price;
                    }

                    if ($product->cost_price != trim($cost_price) && $product->automatic_price_update == 'yes') {
                        $producy_prices_before = 'تكلفة: ' . $product->cost_price . ' سعر بيع: '. $product->sale_price;
                        $product->update([
                            'cost_price' => $cost_price,
                            'sale_price' => $sale_price,
                        ]);
                        $producy_prices_after = 'تكلفة: ' . $cost_price . ' سعر بيع: '. $sale_price;
                        $notesMarked[] = 'تم تحديت المنتج: ' . $product->name .  ' من: ' . $producy_prices_before . ' إلى: '. $producy_prices_after . '\n';
                    }
    
                    if ($product->visibility != $visibility && $product->automatic_status_update == 'yes') {
                        $product_status_before = ($product->visibility ? 'متوفر' : 'غير متوفر');
                        $product->update([
                            'visibility' => $visibility
                        ]);

                        $product_status_after = ($visibility ? 'متوفر' : 'غير متوفر');
                        $notesMarked[] = 'تم تحديت حالة المنتج من : ' . $product_status_before . 'إلى: ' . $product_status_after . '\n';
                    }  
                }

                if (!empty($notesMarked)) {
                    $content = implode("\n", $notesMarked);

                    ApiSyncLogs::create([
                        'product_id' => $product->id, 
                        'content' => $content
                    ]);
                }

            }
        }
    }
}
