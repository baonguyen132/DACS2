@extends('Admin/Main/format')

@section('head')
    <link rel="stylesheet" href="{{asset("asset/css/Admin/Voucher.css")}}">
@endsection

@section('content')

    @include("Admin/Main/layout/Voucher/$page")
    <script src="{{asset("asset/javascript/page.js")}}"></script>
@endsection
