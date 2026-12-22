@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-1 text-danger">404</h1>
        <h2>عذراً الصفحة غير موجودة</h2>
        <a href="{{ route('home') }}" class="btn btn-dark mt-3">الرئيسية</a>
    </div>
@endsection
