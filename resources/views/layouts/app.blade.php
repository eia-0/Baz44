<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интернет-магазин</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Магазин</a>
            
@auth
    <span class="navbar-text me-3">Привет, {{ Auth::user()->name }}!</span>
    <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm me-2">Корзина</a>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-light btn-sm me-2">Мои заказы</a>
    
    @if(Auth::user()->isSeller())
        <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-info btn-sm me-2">Панель продавца</a>
    @endif
    
    @if(Auth::user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm me-2">Админка</a>
    @endif
    
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">Выйти</button>
    </form>
@else
    <div class="navbar-nav">
        <a class="nav-link" href="{{ route('login') }}">Войти</a>
        <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
    </div>
@endauth
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>