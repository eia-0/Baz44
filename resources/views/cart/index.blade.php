@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Корзина</h1>

    @if($cartItems->count() > 0)
        <div class="card">
            <div class="card-body">
                @foreach($cartItems as $item)
                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-md-2">
                        <strong>{{ $item->product->name }}</strong>
                    </div>
                    <div class="col-md-2">
                        {{ number_format($item->product->price, 0, '', ' ') }} руб.
                    </div>
                    <div class="col-md-2">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm" style="width: 80px;" onchange="this.form.submit()">
                        </form>
                    </div>
                    <div class="col-md-2">
                        {{ number_format($item->quantity * $item->product->price, 0, '', ' ') }} руб.
                    </div>
                    <div class="col-md-2">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    </div>
                </div>
                @endforeach

                <div class="row mt-3">
                    <div class="col-md-12 text-end">
                        <h4>Итого: {{ number_format($total, 0, '', ' ') }} руб.</h4>
                        <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg">Оформить заказ</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Корзина пуста. <a href="{{ route('home') }}">Вернуться к покупкам</a>
        </div>
    @endif
</div>
@endsection