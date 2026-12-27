@extends('Admin/Main/format')

@section('head')
    <link rel="stylesheet" href="{{asset("asset/css/Admin/Register.css")}}">
@endsection

@section('content')

    @include("Admin/Main/layout/Register/$page")
@endsection
