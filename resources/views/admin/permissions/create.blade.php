@extends('layouts.admin')
@section('content')
    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12">
            <div class="box overflow-auto"> 
                <div class="box-header">
                    <h5 class="box-title">إنشاء صلاحية جديدة</h5>
                </div>
                <div class="box-body">
                <div id="errors">
                </div>
                    <form class="ti-validation" id="addForm" action="{{route('admin.permissions.store')}}" method="POST" enctype="multipart/form-data">  
                    @csrf  
                    <div class="grid md:grid-cols-3 gap-4">
                        <div class="col-span-2 ">
                            <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">إسم المجموعة @error('name') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror</label>
                                <input type="text" class="my-auto ti-form-input @error('name') border-red-500 @enderror" name="name" placeholder="إسم المجموعة"  >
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
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="company.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="company.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="company.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="company.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td>المنتجات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="Products.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="Products.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="Products.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="Products.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الملاحظات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="notes.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="notes.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="notes.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="notes.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>التصنيفات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="categories.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>بيانات جميع المنتجات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="Products.productdata" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>المناطق</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="cities.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="cities.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="cities.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="cities.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>الأسعار الخاصة</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input checked name="access[]" value="customprice.view-any" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <td>الأدمن</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="admins.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="admins.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="admins.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="admins.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>المستخدمين</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="users.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="users.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="users.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="users.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>الوكلاء</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="dists.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="dists.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="dists.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="dists.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>سجل الإتصال</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="lastlogins.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>الأعضاء الخاملين</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="offlineusers.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>فلترة الطلبات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input checked name="access[]" value="blackuserid.create"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input checked name="access[]" value="blackuserid.delete"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input checked name="access[]" value="blackuserid.view-any"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الطلبات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="orders.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="orders.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>القسائم الشرائية</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="vouchers.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="vouchers.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>    
                                        <td>طلبات شحن الرصيد</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="requests.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="requests.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>طلبات سحب الأرباح </td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="withdrawals.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="withdrawals.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>وسائل الدفع</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="payments.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="payments.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="payments.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="payments.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>عمليات التعبئة</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="charge.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="charge.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>سجل المعاملات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="userlogs.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>العملات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="currency.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="currency.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="currency.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="currency.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>المستويات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="levels.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="levels.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="levels.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="levels.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الصفحات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="pages.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="pages.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="pages.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="pages.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الصلاحيات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="permissions.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>مزودي الخدمة (api)</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="apisproviders.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="apisproviders.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="apisproviders.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="apisproviders.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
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
                                            <div class="flex items-center"> <input name="access[]" value="apisproviders.logs"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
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
                                            <div class="flex items-center"> <input name="access[]" value="apisproviders.cronjob"  type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>السلايدر</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="slider.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="slider.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="slider.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="slider.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>التنبيهات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="alerts.create" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="alerts.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="alerts.delete" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="alerts.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الإعدادات</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="setting.update" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="setting.view-any" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الرئيسية</td>
                                        <td>
                                            <div class="flex items-center"> <input checked type="checkbox" id="hs-small-switch" class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <div class="flex items-center"> <input name="access[]" value="pages.pageshow" checked type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div> 
                    <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >  إنشاء</button>  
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
        title: 'تم إنشاء المجموعة بنجاح',
        showConfirmButton: false,
        timer: 1500
        }).then((result) => {
            window.location.href = '{{route('admin.permissions.index')}}';
        })
    </script>
    @endif
@endpush