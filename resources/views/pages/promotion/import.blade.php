@extends('layouts.master')

@section('content')
    <div class="container">
        <h4>Импорт акций из Excel</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('promotions.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="file" class="form-label">Выберите Excel файл (.xlsx, .xls, .csv)</label>
                <input type="file" name="file" id="file" class="form-control" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Импортировать</button>
                <a href="{{ route('promotions.template') }}" class="btn btn-success">
                    <i class="fas fa-file"></i>
                    Шаблон
                </a>
                <a href="{{ route('promotions.index') }}" class="btn btn-secondary">Назад</a>
            </div>
        </form>
    </div>
@endsection
