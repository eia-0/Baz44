@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Заказ #{{ $order->id }}</h1>

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <strong>Статус: </strong>
                    <span class="badge 
                        @if($order->status == 'Новая') bg-primary
                        @elseif($order->status == 'В работе') bg-warning
                        @elseif($order->status == 'Отменена') bg-danger
                        @else bg-secondary @endif">
                        {{ $order->status }}
                    </span>
                </div>
                <div class="col-md-6 text-end">
                    <strong>Общая сумма: {{ number_format($order->total_amount, 0, '', ' ') }} руб.</strong>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Информация о заказе</h5>
                    <p><strong>Дата создания:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                    <p><strong>Получатель:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Адрес доставки:</strong> {{ $order->address }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Способы оплаты и доставки</h5>
                    <p><strong>Способ оплаты:</strong> {{ $order->payment_method }}</p>
                    <p><strong>Способ доставки:</strong> {{ $order->delivery_method }}</p>
                </div>
            </div>

            <h5>Состав заказа</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product->name }}</strong><br>
                                <small class="text-muted">{{ $item->product->category->name }}</small>
                            </td>
                            <td>{{ number_format($item->price, 0, '', ' ') }} руб.</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price * $item->quantity, 0, '', ' ') }} руб.</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Итого:</strong></td>
                            <td><strong>{{ number_format($order->total_amount, 0, '', ' ') }} руб.</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Назад к заказам</a>
        </div>
    </div>
</div>
@endsection