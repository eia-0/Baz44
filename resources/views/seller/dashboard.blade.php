@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Панель продавца</h1>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Мои товары</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Заказы</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Доход</h5>
                    <h2>0 руб.</h2>
                </div>
            </div>
        </div>
    </div>

    <p>Добро пожаловать в панель продавца!</p>
</div>
@endsection