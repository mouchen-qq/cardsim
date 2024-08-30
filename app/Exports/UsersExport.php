<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsersExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
     
        return User::where('role_as','customer')->orWhere('role_as','distributor')->get(['name','email','role_as','balance','dist_profit']);


    }
}
