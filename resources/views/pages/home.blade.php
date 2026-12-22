@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div class="p-5 bg-light rounded border text-center">
        <h1>أهلاً بكم في قهوة الصباح</h1>
        <p class="lead">أفضل أنواع القهوة والمشروبات والحلويات الطازجة يومياً.</p>
        <a href="{{ route('products.index') }}" class="btn btn-dark">تصفح القائمة</a>
    </div>
@endsection
