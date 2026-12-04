@extends('layouts.app')
@section('title', 'Вход в систему')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Вход в систему</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('login') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label">Логин</label>
                            <input type="text" class="form-control @error('login') is-invalid @enderror"
                                   id="login" name="login" value="{{ old('login') }}" required autofocus>
                            @error('login')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control @error('login') is-invalid @enderror"
                                   id="password" name="password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Войти</button>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <p class="mb-0">Еще не зарегистрированы? Авторизация <a href="{{ route('register') }}" class="fw-bold">Регистрация</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
