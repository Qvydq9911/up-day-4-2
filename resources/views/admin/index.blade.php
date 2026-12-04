@extends('layouts.app')
@section('title', 'Админ-панель')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Панель управления администратора</h2>
        <div>
            <span class="badge bg-primary fs-6">Всего заявок: {{ $bookings->count() }}</span>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Все заявки на бронирование</h5>
        </div>
        <div class="card-body">
            @if($bookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Телефон</th>
                            <th>E-mail</th>
                            <th>Помещение</th>
                            <th>Дата начала</th>
                            <th>Оплата</th>
                            <th>Статус</th>
                            <th>Действие</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->user->full_name }}</td>
                                <td>{{ $booking->user->phone }}</td>
                                <td>{{ $booking->user->email }}</td>
                                <td>{{ $booking->room->title }}</td>
                                <td>{{ $booking->start_date->format('d.m.Y H:i') }}</td>
                                <td>{{ $booking->paymentMethod->title }}</td>
                                <td>
                                    @if($booking->status === 'Новая')
                                        <span class="badge bg-warning text-dark">{{ $booking->status }}</span>
                                    @elseif($booking->status === 'Мероприятие назначено')
                                        <span class="badge bg-info text-dark">{{ $booking->status }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $booking->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="Мероприятие назначено" {{ $booking->status === 'Мероприятие назначено' ? 'selected' : '' }}>Назначено</option>
                                            <option value="Мероприятие завершено" {{ $booking->status === 'Мероприятие завершено' ? 'selected' : '' }}>Завершено</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Пока нет ни одной заявки</p>
                </div>
            @endif
        </div>
    </div>
@endsection
