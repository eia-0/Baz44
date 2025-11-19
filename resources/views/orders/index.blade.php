@extends('layouts.app')

@section('content')
<div class="container">
    {{-- БЛОК УВЕДОМЛЕНИЙ --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ❌ {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <h1>Мои заказы</h1>

    @if($orders->count() > 0)
        @foreach($orders as $order)
        <div class="card mb-4">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Заказ #{{ $order->id }}</strong>
                        <br>
                        <small class="text-muted">Создан: {{ $order->created_at->format('d.m.Y H:i') }}</small>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge 
                            @if($order->status == 'Новая') bg-primary
                            @elseif($order->status == 'В работе') bg-warning
                            @elseif($order->status == 'Отменена') bg-danger
                            @else bg-success @endif">
                            {{ $order->status }}
                        </span>
                        <br>
                        <strong>{{ number_format($order->total_amount, 0, '', ' ') }} руб.</strong>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Получатель:</strong> {{ $order->customer_name }}</p>
                        <p><strong>Адрес:</strong> {{ $order->address }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Оплата:</strong> {{ $order->payment_method }}</p>
                        <p><strong>Доставка:</strong> {{ $order->delivery_method }}</p>
                    </div>
                </div>
                
                <h6>Товары:</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Кол-во</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ number_format($item->price, 0, '', ' ') }} руб.</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price * $item->quantity, 0, '', ' ') }} руб.</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-primary btn-sm">Подробнее</a>
            </div>
        </div>
        @endforeach
    @else
        <div class="alert alert-info">
            У вас еще нет заказов. <a href="{{ route('home') }}">Начать покупки</a>
        </div>
    @endif
</div>
@endsection