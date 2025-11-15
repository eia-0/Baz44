@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1>Добро пожаловать в наш магазин!</h1>
        
        <!-- Поиск -->
        <div class="mb-4">
            <form action="{{ route('products.search') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Поиск товаров..." value="{{ $query ?? '' }}">
                    <button type="submit" class="btn btn-primary">Найти</button>
                </div>
            </form>
        </div>

        <!-- Фильтр по категориям -->
        <div class="mb-4">
            <h5>Категории:</h5>
            <div class="btn-group">
                <a href="/" class="btn btn-outline-primary">Все товары</a>
                @foreach($categories as $category)
                <a href="{{ url('/category/' . $category->id) }}" class="btn btn-outline-secondary">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>

        <!-- Результаты поиска -->
        @if(isset($query) && $query)
        <div class="alert alert-info">
            Результаты поиска для: "<strong>{{ $query }}</strong>"
            <a href="/" class="float-end">Показать все товары</a>
        </div>
        @endif

        <!-- Список товаров -->
        <div class="row">
            @if($products->count() > 0)
                @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                            <p class="card-text">
                                <small class="text-muted">Категория: {{ $product->category->name }}</small>
                            </p>
                            <p class="card-text"><strong>Цена: {{ number_format($product->price, 0, '', ' ') }} руб.</strong></p>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary">Подробнее</a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="alert alert-warning">
                        @if(isset($query) && $query)
                            Товары по запросу "{{ $query }}" не найдены.
                        @else
                            Товары не найдены.
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection