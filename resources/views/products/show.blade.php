@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">{{ $product['name'] }}</h1>
            <p class="card-text">التصنيف : {{ $product['category'] }}</p>
            <p class="card-text">السعر : {{ $product['price'] }} شيكل</p>
            <p class="card-text">الوصف : {{ $product['desc'] }}</p>

            @if ($product['price'] < 50)
                <p><span class="badge bg-success">عرض خاص</span></p>
            @endif

            <a href="{{ route('products.index') }}" class="btn btn-secondary">العودة للقائمة</a>
        </div>
    </div>
@endsection
