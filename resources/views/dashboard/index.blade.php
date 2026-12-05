@extends('layouts.app')
@section('title', 'Личный кабинет')
@section('content')
<h1 class="mb-4">Личный кабинет — {{ auth()->user()->full_name }}</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <h3>Мои заявки</h3>
            @if($bookings->isEmpty())
                <p class="text-muted">Заявок пока нет.</p>
            @else
                <table class="table">
                    <thead>
                        <tr><th>Помещение</th><th>Дата и время</th><th>Оплата</th><th>Статус</th></tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $b)
                        <tr>
                            <td>{{ $b->room->name }}<br><small class="text-muted">{{ $b->room->type }}</small></td>
                            <td>{{ $b->start_datetime->format('d.m.Y H:i') }}</td>
                            <td>{{ $b->payment_method }}</td>
                            <td>
                                <span class="badge
                                    @if($b->status === 'Новая') badge-new
                                    @elseif($b->status === 'Мероприятие назначено') badge-assigned
                                    @else badge-completed @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            <a href="{{ route('booking.create') }}" class="btn btn-accent">Новая заявка</a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4">
            <h3>Оставить отзыв</h3>
            <form method="POST" action="{{ route('review.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Помещение</label>
                    <select name="room_id" class="form-select" required>
                        @foreach($bookings as $b)
                            <option value="{{ $b->room_id }}">{{ $b->room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Оценка (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Комментарий</label>
                    <textarea name="comment" class="form-control" rows="3"></textarea>
                </div>
                <button class="btn btn-accent w-100">Отправить отзыв</button>
            </form>
        </div>

        @if($reviews->isNotEmpty())
        <div class="card p-4 mt-3">
            <h3>Мои отзывы</h3>
            @foreach($reviews as $r)
                <div class="border-bottom py-2">
                    <strong>{{ $r->room->name }}</strong> — {{ $r->rating }}/5
                    @if($r->comment)<p class="mb-0 small">{{ $r->comment }}</p>@endif
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection