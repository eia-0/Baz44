@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <img src="https://via.placeholder.com/400x300" class="img-fluid" alt="{{ $product->name }}">
    </div>
    <div class="col-md-6">
        <h1>{{ $product->name }}</h1>
        <p class="text-muted">Категория: {{ $product->category->name }}</p>
        <p class="lead">{{ $product->description }}</p>
        <h3 class="text-primary">{{ number_format($product->price, 0, '', ' ') }} руб.</h3>
        <p>В наличии: {{ $product->stock }} шт.</p>
        
        @auth
        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-3">
            @csrf
            <div class="row">
                <div class="col-4">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                </div>
                <div class="col-8">
                    <button type="submit" class="btn btn-success btn-lg">Добавить в корзину</button>
                </div>
            </div>
        </form>
        @else
        <div class="alert alert-info">
            <a href="{{ route('login') }}">Войдите</a> чтобы добавить товар в корзину
        </div>
        @endauth
        
        <a href="{{ route('home') }}" class="btn btn-secondary">← Назад к товарам</a>
    </div>
</div>
@endsection