@extends('layouts.app')
@section('title', 'Оформление заявки')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h2 class="mb-4">Бронирование помещения</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('booking.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Выберите помещение</label>
                    <select name="room_id" class="form-select" required>
                        <option value="">-- Выберите --</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">
                                {{ $r->name }} ({{ $r->type }}, до {{ $r->capacity }} чел., {{ $r->price_per_hour }} ₽/ч)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Дата и время начала</label>
                    <input type="datetime-local" name="start_datetime" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Выберите --</option>
                        <option value="credit">Банковская карта</option>
                        <option value="transfer">Перевод</option>
                        <option value="cash">Наличка</option>
                    </select>
                </div>
                <button class="btn btn-accent w-100">Отправить заявку</button>
            </form>
        </div>
    </div>
</div>
@endsection