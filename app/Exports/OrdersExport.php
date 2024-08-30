<?php

namespace App\Exports;

use App\Models\Orders;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithMapping, WithHeadings
{

    protected $orders;
    
    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
     
        return $this->orders;
       
    }
    public function map($order): array
    {
       
        return[
            $order->id,
            $order->user->name,
            $order->product->name,
            $order->price,
            $order->quantity,
            $order->total,
            $order->custom_field,
            $order->status,
            $order->created_at,
        ];
    }
    public function headings(): array
    {
        return ["#", "user_name","product_name","price","quantite","total","fields","status", "created_at"];
    }
   
}
