@extends('layouts.app')
@section('title', 'Личный кабинет')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Личный кабинет</h2>
            <p class="text-muted mb-0">Добро пожаловать, <strong>{{ auth()->user()->full_name }}</strong>!</p>
        </div>
        <a href="{{ route('booking.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Создать заявку
        </a>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-journal-text"></i> История моих заявок</h5>
        </div>
        <div class="card-body">
            @if($bookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Помещение</th>
                            <th>Дата начала</th>
                            <th>Способ оплаты</th>
                            <th>Статус</th>
                            <th>Отзыв</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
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
                                    @if($booking->review)
                                        <span class="text-success"><i class="bi bi-check-circle"></i> Оставлен</span>
                                    @elseif($booking->status === 'Мероприятие завершено')
                                        <button type="button" class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal" data-bs-target="#reviewModal{{ $booking->id }}">
                                            Оставить отзыв
                                        </button>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @if(!$booking->review && $booking->status === 'Мероприятие завершено')
                                <div class="modal fade" id="reviewModal{{ $booking->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('review.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Отзыв о мероприятии</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Оценка</label>
                                                        <select name="rating" class="form-select" required>
                                                            <option value="5">5 - Отлично</option>
                                                            <option value="4">4 - Хорошо</option>
                                                            <option value="3">3 - Нормально</option>
                                                            <option value="2">2 - Плохо</option>
                                                            <option value="1">1 - Ужасно</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Комментарий</label>
                                                        <textarea name="comment" class="form-control" rows="3" placeholder="Поделитесь впечатлениями..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                                    <button type="submit" class="btn btn-success">Отправить отзыв</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-2">У вас пока нет заявок</p>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary">Создать первую заявку</a>
                </div>
            @endif
        </div>
    </div>
@endsection
