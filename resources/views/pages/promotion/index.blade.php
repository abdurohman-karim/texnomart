@extends('layouts.master')

@section('content')
    <!-- start page title -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">0-0-X</h4>
                <div class="btn-group-sm">
                    @can('Создать новую акцию')
                        <a href="{{ route('promotions.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i>
                            Создать
                        </a>
                    @endcan
                    @can('Импорт акций')
                        <a href="{{ route('promotions.import.form') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-upload"></i>
                            Импортировать
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    <x-alert-success/>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('promotions.index') }}" method="GET">
                        @csrf
                        @method('GET')
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <input type="text" name="product_name" class="form-control" value="{{ request('product_name') }}" placeholder="Товар">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="installment_months" class="form-control" value="{{ request('installment_months') }}" placeholder="Рассрочка (мес)">
                            </div>
                            <div class="col-md-3">
                                <div class="btn-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                        Поиск
                                    </button>
                                    <a href="{{ route('promotions.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-redo"></i>
                                        Сбросить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table class="table align-middle table-nowrap table-check">
                        <thead class="table-warning">
                        <tr>
                            <th>Код</th>
                            <th>Начало</th>
                            <th>Конец</th>
                            <th>Товар</th>
                            <th>Рассрочка (мес)</th>
                            <th>Цена</th>
                            <th>В месяц</th>
                            <th>Скидка</th>
                            <th>Примечание</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($promotions as $p)
                            <tr>
                                <td>{{ $p->code }}</td>
                                <td>{{ $p->start_date }}</td>
                                <td>{{ $p->end_date }}</td>
                                <td>{{ $p->product_name }}</td>
                                <td>{{ $p->installment_months }}</td>
                                <td>{{ number_format($p->price, 0, ',') }}</td>
                                <td>{{ number_format($p->monthly_payment ?? 0, 0,',') }}</td>
                                <td>{{ $p->cash_discount }}</td>
                                <td>{{ $p->note }}</td>
                                <td>
                                    <div class="btn-group">
                                        <form action="{{ route('promotions.destroy', $p->id) }}" method="POST" onsubmit="return confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $promotions->withQueryString()->links() }}
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>
        function confirmDelete(e) {
            if (!confirm('Вы уверены, что хотите удалить эту акцию?')) {
                e.preventDefault();
                // перезагрузка страницы
                location.reload();
                return false;
            }
            return true;
        }
    </script>
@endsection