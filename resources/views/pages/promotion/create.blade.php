@extends('layouts.master')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Создать акцию</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('promotions.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <label>Код акции</label>
                                <input name="code" class="form-control" value="{{ old('code', $promotion->code ?? '') }}">
                            </div>

                            <div class="col-md-3">
                                <label>Начало</label>
                                <input type="text" name="start_date" class="form-control" value="{{ old('start_date', $promotion->start_date ?? '') }}">
                            </div>

                            <div class="col-md-3">
                                <label>Конец</label>
                                <input type="text" name="end_date" class="form-control" value="{{ old('end_date', $promotion->end_date ?? '') }}">
                            </div>

                            <div class="col-md-3">
                                <label>Рассрочка (мес)</label>
                                <input type="number" name="installment_months" class="form-control" value="{{ old('installment_months', $promotion->installment_months ?? '') }}">
                            </div>

                            <div class="col-md-6 mt-2">
                                <label>Номенклатура (товар)</label>
                                <input name="product_name" class="form-control" value="{{ old('product_name', $promotion->product_name ?? '') }}">
                            </div>

                            <div class="col-md-3 mt-2">
                                <label>Цена</label>
                                <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $promotion->price ?? '') }}">
                            </div>

                            <div class="col-md-3 mt-2">
                                <label>Платёж в месяц</label>
                                <input name="monthly_payment" type="number" step="0.01" class="form-control" value="{{ old('monthly_payment', $promotion->monthly_payment ?? '') }}">
                            </div>

                            <div class="col-md-3 mt-2">
                                <label>Скидка за наличку</label>
                                <input name="cash_discount" type="text" class="form-control" value="{{ old('cash_discount', $promotion->cash_discount ?? '') }}">
                            </div>

                            <div class="col-md-12 mt-2">
                                <label>Примечание</label>
                                <textarea name="note" class="form-control">{{ old('note', $promotion->note ?? '') }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4">Сохранить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection