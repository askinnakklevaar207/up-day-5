@extends('layouts.app')
@section('title', 'Админ-панель')
@section('content')
<h1 class="mb-4">Панель администратора — все заявки</h1>

<div class="card p-4">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Пользователь</th><th>Помещение</th>
                <th>Дата и время</th><th>Оплата</th><th>Статус</th><th>Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->user->full_name }}<br><small class="text-muted">{{ $b->user->login }}</small></td>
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
                <td>
                    <form method="POST" action="{{ route('admin.booking.update', $b) }}" class="d-flex gap-1">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="width:auto">
                            <option {{ $b->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                            <option {{ $b->status === 'Мероприятие назначено' ? 'selected' : '' }}>Мероприятие назначено</option>
                            <option {{ $b->status === 'Мероприятие завершено' ? 'selected' : '' }}>Мероприятие завершено</option>
                        </select>
                        <button class="btn btn-sm btn-accent">Сохранить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection