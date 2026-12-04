@extends('layouts.app')
@section('title', 'Оформление заявки')
@section('content')
    <h2>Оформление заявки на бронирование</h2>
    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="room_id" class="form-label">Помещение *</label>
                    <select class="form-select @error('room_id') is-invalid @enderror" id="room_id" name="room_id" required>
                        <option value="">Выберите помещение</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->title }} (Вместимость: {{ $room->capacity }} чел.)</option>
                        @endforeach
                    </select>
                    @error('room_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Дата и время начала конференции *</label>
                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror"
                           id="start_date" name="start_date" required>
                    @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="payment_method_id" class="form-label">Способ оплаты *</label>
                    <select class="form-select @error('payment_method_id') is-invalid @enderror"
                            id="payment_method_id" name="payment_method_id" required>
                        <option value="">Выберите способ оплаты</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method->id }}">{{ $method->title }}</option>
                        @endforeach
                    </select>
                    @error('payment_method_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-success">Отправить заявку</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Отмена</a>
            </form>
        </div>
    </div>
@endsection
