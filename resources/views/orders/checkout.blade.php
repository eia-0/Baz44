@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Оформление заказа</h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Данные для заказа</div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Ваше имя *</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ Auth::user()->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Адрес доставки *</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Способ оплаты *</label>
                            <select class="form-control" id="payment_method" name="payment_method" required>
                                <option value="">Выберите способ оплаты</option>
                                <option value="МИР">МИР</option>
                                <option value="VISA">VISA</option>
                                <option value="MASTERCARD">MASTERCARD</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="delivery_method" class="form-label">Способ доставки *</label>
                            <select class="form-control" id="delivery_method" name="delivery_method" required>
                                <option value="">Выберите способ доставки</option>
                                <option value="Курьером">Курьером</option>
                                <option value="Самовывоз">Самовывоз</option>
                                <option value="Почта России">Почта России</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg">Подтвердить заказ</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Ваш заказ</div>
                <div class="card-body">
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span>{{ number_format($item->product->price * $item->quantity, 0, '', ' ') }} руб.</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Итого:</strong>
                        <strong>{{ number_format($total, 0, '', ' ') }} руб.</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection