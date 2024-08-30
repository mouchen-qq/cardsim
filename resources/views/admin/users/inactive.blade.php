@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">

@endpush

@section('content')
<style>
  .select2{
    width: 100% !important;
  }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title">الأعضاء الخاملين</h5>
        
        </div>
        <div class="box-body ">
          <div class="overflow-auto">
            <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">المستخدم</th>
                  <th scope="col">أخر إتصال</th>
                  <th scope="col">في</th>
                </tr>
              </thead>
              <tbody>
                @if (count($inactive) > 0)
                @php
                  $count = 1;
                  
                @endphp
                    @foreach ($inactive as $item)
                        <tr>
                          <td>{{ $count++ }}</td>
                          <td> {{$item->name}}</td>
                          <td>{{\Carbon\Carbon::parse($item->lastSeen)->diffForHumans()}}</td>
                          <td>{{$item->lastSeen}}</td>
                        </tr>
                    @endforeach
                  @endif
              </tbody>
            </table>
          
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@push('js')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script>

  flatpickr("#daterange", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

</script>
@endpush