@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Панель администратора</h1>

    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Всего заказов</h5>
                    <h2>{{ $stats['total_orders'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Пользователи</h5>
                    <h2>{{ $stats['total_users'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Товары</h5>
                    <h2>{{ $stats['total_products'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Новые заказы</h5>
                    <h2>{{ $stats['new_orders'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Последние заказы -->
    <div class="card">
        <div class="card-header">
            <h5>Последние заказы</h5>
        </div>
        <div class="card-body">
            @if($recent_orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ number_format($order->total_amount, 0, '', ' ') }} руб.</td>
                            <td>
                                <span class="badge 
                                    @if($order->status == 'Новая') bg-primary
                                    @elseif($order->status == 'В работе') bg-warning
                                    @elseif($order->status == 'Отменена') bg-danger
                                    @else bg-secondary @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders') }}?order={{ $order->id }}" class="btn btn-sm btn-outline-primary">Просмотр</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted">Заказов пока нет</p>
            @endif
        </div>
    </div>
</div>
@endsection