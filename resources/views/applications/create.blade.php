@extends('layouts.app')
@section('title', 'Оформление заявки')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card card-site p-4">
            <h1 class="mb-4">Оформление заявки</h1>
            <form method="POST" action="{{ route('applications.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="course_id" class="form-label">Курс</label>
                    <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">Выберите курс</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }}</option>
                        @endforeach
                    </select>
                    @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Дата начала обучения</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" class="form-control @error('start_date') is-invalid @enderror" required>
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Способ оплаты</label>
                    <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        <option value="">Выберите способ оплаты</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
            </form>
        </div>
    </div>
</div>
@endsection
