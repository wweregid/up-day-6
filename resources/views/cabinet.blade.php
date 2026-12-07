@extends('layouts.app')
@section('title', 'Личный кабинет')
@section('content')
<h1 class="mb-4">Личный кабинет</h1>
<h2 class="mb-3">История заявок</h2>

@if($applications->isEmpty())
    <div class="card card-site p-4">
        <p class="mb-3">У вас пока нет заявок.</p>
        <div><a href="{{ route('applications.create') }}" class="btn btn-primary">Подать заявку</a></div>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-site align-middle">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Способ оплаты</th>
                    <th>Статус</th>
                    <th>Отзыв</th>
                </tr>
            </thead>
            <tbody>
            @foreach($applications as $application)
                <tr>
                    <td>{{ $application->id }}</td>
                    <td>{{ $application->course->name }}</td>
                    <td>{{ $application->start_date->format('d.m.Y') }}</td>
                    <td>{{ $application->payment_method }}</td>
                    <td>{{ $application->status }}</td>
                    <td style="min-width: 280px;">
                        @if($application->review)
                            {{ $application->review->text }}
                        @else
                            <form method="POST" action="{{ route('reviews.store', $application) }}">
                                @csrf
                                <textarea name="text" rows="2" class="form-control mb-2 @if(old('application_id') == $application->id) @error('text') is-invalid @enderror @endif" placeholder="Ваш отзыв" required>{{ old('application_id') == $application->id ? old('text') : '' }}</textarea>
                                <input type="hidden" name="application_id" value="{{ $application->id }}">
                                @if(old('application_id') == $application->id)
                                    @error('text')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                                @endif
                                <button type="submit" class="btn btn-primary btn-sm">Оставить отзыв</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
