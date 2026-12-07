@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card card-site p-4">
            <h1 class="mb-4">Вход</h1>
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Войти</button>
            </form>
            <p class="mt-3 mb-0 text-center"><a href="{{ route('register') }}">Еще не зарегистрированы? Регистрация</a></p>
        </div>
    </div>
</div>
@endsection
