@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Добавить товар</h1>

    <div class="card">
        <div class="card-body">
            <form>
                <div class="mb-3">
                    <label class="form-label">Название товара</label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Цена</label>
                    <input type="number" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Создать товар</button>
            </form>
        </div>
    </div>
</div>
@endsection