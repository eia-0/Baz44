@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Мои товары</h1>
    
    <div class="mb-3">
        <a href="{{ route('seller.products.create') }}" class="btn btn-primary">Добавить товар</a>
    </div>

    <div class="card">
        <div class="card-body">
            <p class="text-muted">Товаров пока нет</p>
        </div>
    </div>
</div>
@endsection