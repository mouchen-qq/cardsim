<?php

namespace App\Imports;

use Throwable;
use App\Models\ProductCards;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ProductdataImport implements ToCollection, SkipsEmptyRows
{
    use Importable, SkipsErrors, SkipsFailures;

    private $product;
    protected $rows_errors = [];
    private $row_number = 0;

    public function __construct($product)
    {
        $this->product = $product;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            $nn = ++$this->row_number;  
            $checkifhassame = ProductCards::where('code',$row[0])->where('product_id',$this->product)->first();
            if ($checkifhassame) {
                
                $this->rows_errors[$nn] = $row[0] . ' مكرر سابقا على نفس المنتج';
            }else{
                ProductCards::create([
                    'product_id' => $this->product,
                    'code' => $row[0],
                    'status' => 'new'
                ]);  
            }
            
            
           
        }
    }

    public function show_erros()
    {
        return $this->rows_errors;
    }
    
    public function customValidationMessages()
    {
       
    }

    public function onError(Throwable $error)
    {
    
    }

}