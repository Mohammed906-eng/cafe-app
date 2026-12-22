@extends('layouts.app')

@section('title', 'القائمة')

@section('content')
    <h1 class="mb-3">قائمة المشروبات والحلويات</h1>

    @if (count($products) > 0)
        <p class="text-muted">عدد العناصر : {{ count($products) }}</p>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>التصنيف</th>
                <th>السعر</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $id => $product)

                <tr @class(['table-warning' => $loop->first])>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product['name'] }}</td>
                    <td>{{ $product['category'] }}</td>
                    <td>
                        {{ $product['price'] }} شيكل

                        @if ($product['price'] < 50)
                            <span class="badge bg-success">عرض خاص</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.show', $id) }}" class="btn btn-sm btn-primary">التفاصيل</a>
                    </td>
                </tr>
            @empty
              
                <tr>
                    <td colspan="5" class="text-center">لا يوجد عناصر حالياً.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
