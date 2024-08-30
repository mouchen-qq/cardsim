@extends('layouts.public')
@section('title',$page->title)
@section('content')
<style>
    p{
        margin: 0;
    }
</style>
<section>
    <div class="container">
        <div class="pages_breadcrumb">
            <div class="pages_brecontent">
                <h1>{{$page->title}}</h1>
                <ul>
                    <li>
                        <a href="/">الرئيسية</a>
                    </li>
                    <li>
                        <a href="javascript:void(0)">{{$page->title}}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pages_content">
            {!! $page->description !!}
        </div>
    </div>

</section>
@endsection