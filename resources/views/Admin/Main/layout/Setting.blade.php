@extends('Admin/Main/format')

@section('head')
    <link rel="stylesheet" href="{{asset("asset/css/Admin/Setting.css")}}">
@endsection

@section('content')

    @include('Admin.Main.layout.SettingInclude.setting')

@endsection
