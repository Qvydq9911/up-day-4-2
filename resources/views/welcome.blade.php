@extends('layouts.app')
@section('title', 'Главная')
@section('content')
    <div class="p-5 mb-4 bg-light rounded-3 text-center">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Портал «Конференции.РФ»</h1>
            <p class="col-md-8 fs-4 mx-auto">Информационная система для бронирования помещений для проведения Всероссийских конференций: аудитория, коворкинг, кинозал.</p>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg mt-3">Перейти в личный кабинет</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-dark btn-lg mt-3 me-2">Войти</a>
                <a href="{{ route('register') }}" class="btn btn-success btn-lg mt-3">Зарегистрироваться</a>
            @endauth
        </div>
    </div>
@endsection
