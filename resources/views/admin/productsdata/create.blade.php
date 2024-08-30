@extends('layouts.admin')
@push('css')
 
    
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header flex justify-center items-center">
                <h5 class="box-title">رفع بيانات المنتج : {{ $product->name }}</h5>
                <div>
                    <a href="{{route('admin.productsdata.show',$product->id)}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-arrow-left-line"></i></a>
                </div>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                  <div class="">
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                          
                            
                            <form class="ti-validation" id="addForm" action="{{route('admin.productsdata.store')}}" method="POST" enctype="multipart/form-data">  
                            @csrf  
                                <input type="text" name="product_id" value="{{$product->id}}" class="hidden">    
                            <h3 class="text-lg font-semibold mb-4">إضافة البيانات يدويا</h3>
                                <div class="space-y-2 mb-5">
                                    <label class="ti-form-label mb-0">البيانات (أرقام.بطاقات.اكواد...) @if (session('error')) <span class="text-danger"> البطاقات اسفله مكرره (تم رفع الباقي) </span> @endif @error('productdata') <span class="text-danger">{{$message}}</span> @enderror</label>
                                    <textarea name="productdata" class="description my-auto ti-form-input @error('productdata') border-danger @enderror @if (session('error')) border-danger @endif" rows="10">@if (session('error')){{ session('error')}}@endif</textarea>
                                    
                                </div>
                                <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" > إضافة البيانات</button>  
                            </form>
                        </div>
                        <div>
                            <form class="ti-validation" id="addForm" action="{{route('admin.productsdata_excelupload')}}" method="POST" enctype="multipart/form-data">  
                            @csrf  
                            <input type="text" name="product_id" value="{{$product->id}}" class="hidden">    
                                <h3 class="text-lg font-semibold mb-4">رفع البيانات عن طريق الإكسل (EXCEL UPLOAD)</h3>
                                @error('excel_upload') <span class="text-danger">{{$message}}</span> @enderror
                                <div class="space-y-2 mb-5"> 
                                <label for="file-input" class="sr-only">Choose file</label> 
                                <input type="file" name="excel_upload" id="file-input" class="block w-full border border-gray-200 focus:shadow-sm dark:focus:shadow-white/10 rounded-sm text-sm focus:z-10 focus:outline-0 focus:border-gray-200 dark:focus:border-white/10 dark:border-white/10 dark:text-white/70
                                    file:bg-transparent file:border-0
                                    file:bg-gray-100 ltr:file:mr-4 rtl:file:ml-4
                                    file:py-3 file:px-4
                                    dark:file:bg-black/20 dark:file:text-white/70" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"> 
                                </div>
                                <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >رفغ الملف</button>  
                            </form>
                            @if (\Session::has('excel_errors'))
                                <h5>يوجد بعض الحقول لم يتم رفعها</h5>
                                @foreach(session()->get('excel_errors') as $key => $arr)
                                    <p class="p-1 px-3 m-0 text-danger">السطر : {{ $key }}, الخطأ : {{ $arr }}</p>
                                @endforeach
                            @endif
                        </div>
                    </div>

                  </div> 
            </div>
        </div>
    </div>
    
</div>
@endsection
@push('js')
  <!-- filepond File Upload  Css -->
 
  @if (session('success'))
  <script>
    Swal.fire({
      icon: 'success',
      title: "{{ session('success') }}",
      showConfirmButton: false,
      timer: 1500
    })
  </script>
  @endif
@endpush