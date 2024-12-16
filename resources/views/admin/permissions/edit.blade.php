@extends('layouts.admin')
@section('content')
    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12">
            <div class="box overflow-auto"> 
                <div class="box-header">
                    <h5 class="box-title">تعديل المجموعة : {{$perm->name}}</h5>
                </div>
                <div class="box-body">
                <div id="errors">
                </div>
                    <form class="ti-validation" id="addForm" action="{{route('admin.permissions.update',$perm->id)}}" method="POST" enctype="multipart/form-data">  
                    @csrf  
                    @method('PUT')
                    <div class="grid md:grid-cols-3 gap-4">
                        <div class="col-span-2 ">
                            <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">إسم المجموعة @error('name') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror</label>
                                <input value="{{$perm->name}}" type="text" class="my-auto ti-form-input @error('name') border-red-500 @enderror" name="name" placeholder="إسم المجموعة"  >
                            </div>
                            <div class="space-y-2 mb-5">
                                <table class="ti-custom-table ti-custom-table-head pt-3">
                                    <tr>
                                        <th>الإسم</th>
                                        <th >
                                            الكل 
                                        </th>
                                        <th>إضافة</th>
                                        <th>تعديل</th>
                                        <th>حدف</th>
                                        <th>عرض</th>
                                    </tr>
                                    <tr>
                                        <td>الشركات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('company.create',$perm->access)) name="access[]" value="company.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('company.update',$perm->access)) name="access[]" value="company.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('company.delete',$perm->access)) name="access[]" value="company.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('company.view-any',$perm->access)) name="access[]" value="company.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td>المنتجات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('Products.create',$perm->access)) name="access[]" value="Products.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('Products.update',$perm->access)) name="access[]" value="Products.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>product
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('Products.delete',$perm->access)) name="access[]" value="Products.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('Products.view-any',$perm->access)) name="access[]" value="Products.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الملاحظات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('notes.create',$perm->access)) name="access[]" value="notes.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('notes.update',$perm->access)) name="access[]" value="notes.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('notes.delete',$perm->access)) name="access[]" value="notes.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('notes.view-any',$perm->access)) name="access[]" value="notes.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td>التصنيفات</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.create" @checked(!is_null($perm->access) && in_array('categories.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.update" @checked(!is_null($perm->access) && in_array('categories.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.delete" @checked(!is_null($perm->access) && in_array('categories.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.view-any" @checked(!is_null($perm->access) && in_array('categories.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>بيانات جميع المنتجات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input  @checked(!is_null($perm->access) && in_array('Products.productdata',$perm->access)) name="access[]" value="Products.productdata"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td>المناطق</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('cities.create',$perm->access)) name="access[]" value="cities.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('cities.update',$perm->access)) name="access[]" value="cities.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('cities.delete',$perm->access)) name="access[]" value="cities.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('cities.view-any',$perm->access)) name="access[]" value="cities.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الأسعار الخاصة</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('customprice.view-any',$perm->access)) name="access[]" value="customprice.view-any" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <td>الأدمن</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('admins.create',$perm->access)) name="access[]" value="admins.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('admins.update',$perm->access)) name="access[]" value="admins.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('admins.delete',$perm->access)) name="access[]" value="admins.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('admins.view-any',$perm->access)) name="access[]" value="admins.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>المستخدمين</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('users.create',$perm->access)) name="access[]" value="users.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('users.update',$perm->access)) name="access[]" value="users.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('users.delete',$perm->access)) name="access[]" value="users.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('users.view-any',$perm->access)) name="access[]" value="users.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>الوكلاء</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('dists.create',$perm->access)) name="access[]" value="dists.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('dists.update',$perm->access)) name="access[]" value="dists.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('dists.delete',$perm->access)) name="access[]" value="dists.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('dists.view-any',$perm->access)) name="access[]" value="dists.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>سجل الإتصال</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('lastlogins.view-any',$perm->access)) name="access[]" value="lastlogins.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>الأعضاء الخاملين</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('offlineusers.view-any',$perm->access)) name="access[]" value="offlineusers.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>فلترة الطلبات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('blackuserid.create',$perm->access)) name="access[]" value="blackuserid.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('blackuserid.delete',$perm->access)) name="access[]" value="blackuserid.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('blackuserid.view-any',$perm->access)) name="access[]" value="blackuserid.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الطلبات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('orders.update',$perm->access)) name="access[]" value="orders.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('orders.view-any',$perm->access)) name="access[]" value="orders.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>القسائم الشرائية</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('vouchers.create',$perm->access)) name="access[]" value="vouchers.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('vouchers.view-any',$perm->access))  name="access[]" value="vouchers.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>    
                                        <td>طلبات شحن الرصيد</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('requests.update',$perm->access)) name="access[]" value="requests.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('requests.view-any',$perm->access)) name="access[]" value="requests.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>طلبات سحب الأرباح </td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('withdrawals.update',$perm->access))  name="access[]" value="withdrawals.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('withdrawals.view-any',$perm->access))  name="access[]" value="withdrawals.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>وسائل الدفع</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('payments.create',$perm->access)) name="access[]" value="payments.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('payments.update',$perm->access)) name="access[]" value="payments.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('payments.delete',$perm->access)) name="access[]" value="payments.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('payments.view-any',$perm->access)) name="access[]" value="payments.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>عمليات التعبئة</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('charge.create',$perm->access)) name="access[]" value="charge.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>

                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('charge.view-any',$perm->access)) name="access[]" value="charge.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>سجل المعاملات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('userlogs.view-any',$perm->access)) name="access[]" value="userlogs.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>العملات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('currency.create',$perm->access)) name="access[]" value="currency.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('currency.update',$perm->access)) name="access[]" value="currency.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('currency.delete',$perm->access)) name="access[]" value="currency.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('currency.view-any',$perm->access)) name="access[]" value="currency.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>المستويات</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('levels.create',$perm->access)) name="access[]" value="levels.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('levels.update',$perm->access)) name="access[]" value="levels.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('levels.delete',$perm->access)) name="access[]" value="levels.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('levels.view-any',$perm->access)) name="access[]" value="levels.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الصفحات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('pages.create',$perm->access))  name="access[]" value="pages.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('pages.update',$perm->access))  name="access[]" value="pages.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('pages.delete',$perm->access))  name="access[]" value="pages.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('pages.view-any',$perm->access))  name="access[]" value="pages.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الصلاحيات</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.create" @checked(!is_null($perm->access) && in_array('permissions.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.update" @checked(!is_null($perm->access) && in_array('permissions.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.delete" @checked(!is_null($perm->access) && in_array('permissions.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.view-any" @checked(!is_null($perm->access) && in_array('permissions.view-any',$perm->access)) type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>مزودي الخدمة (api)</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('apisproviders.create',$perm->access)) name="access[]" value="apisproviders.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('apisproviders.update',$perm->access)) name="access[]" value="apisproviders.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('apisproviders.delete',$perm->access)) name="access[]" value="apisproviders.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('apisproviders.view-any',$perm->access)) name="access[]" value="apisproviders.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>سجل العميات</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('apisproviders.logs',$perm->access)) name="access[]" value="apisproviders.logs"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>عمليات Cron job</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('apisproviders.cronjob',$perm->access)) name="access[]" value="apisproviders.cronjob"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>السلايدر</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('slider.create',$perm->access)) name="access[]" value="slider.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('slider.update',$perm->access)) name="access[]" value="slider.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('slider.delete',$perm->access)) name="access[]" value="slider.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('slider.view-any',$perm->access)) name="access[]" value="slider.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>التنبيهات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('alerts.create',$perm->access)) name="access[]" value="alerts.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('alerts.update',$perm->access)) name="access[]" value="alerts.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('alerts.delete',$perm->access)) name="access[]" value="alerts.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('alerts.view-any',$perm->access)) name="access[]" value="alerts.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الإعدادات</td>
                                        <td>
                                            <div class="flex items-center"> <input  type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('setting.update',$perm->access)) name="access[]" value="setting.update"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('setting.view-any',$perm->access)) name="access[]" value="setting.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>الرئيسية</td>
                                        <td>
                                            <div class="flex items-center"> <input type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input @checked(!is_null($perm->access) && in_array('pages.pageshow',$perm->access)) name="access[]" value="pages.pageshow" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div> 
                    <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >  تعديل</button>  
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $('.check_all').on('click',function(){
            if(this.checked){
              $(this).closest('tr').find('.ti-switch').prop("checked", true);
          } else{
            $(this).closest('tr').find('.ti-switch').prop("checked", false);
          }
        });
        $(".check_all").each(function(){
            var checked =  $(this).closest('tr').find('.ti-switch:checked').not('.check_all').length;
            var allinput =  $(this).closest('tr').find('.ti-switch').not('.check_all').length;
            if ( checked == allinput) {
                $(this).prop("checked", true);
            }
          });
        $('.ti-switch').on('change',function(){
            
            $(".check_all").each(function(){
            var checked =  $(this).closest('tr').find('.ti-switch:checked').not('.check_all').length;
            var allinput =  $(this).closest('tr').find('.ti-switch').not('.check_all').length;
          
            if ( checked != allinput && $(this).prop("checked", true)) {
                $(this).prop("checked", false);
            }else if(checked == allinput && $(this).prop("checked", false)){
                $(this).prop("checked", true);
            }
          });
        });
    </script>

    @if(session()->has('success'))
    <script>
        Swal.fire({
        icon: 'success',
        title: 'تم تعديل المجموعة بنجاح',
        showConfirmButton: false,
        timer: 1500
        }).then((result) => {
            window.location.href = '{{route('admin.permissions.index')}}';
        })
    </script>
    @endif
@endpush