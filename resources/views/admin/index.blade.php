@extends('layouts.app')
@section('title', 'Панель администратора')
@section('content')
<h1 class="mb-4">Панель администратора</h1>
<h2 class="mb-3">Все заявки</h2>

@if($applications->isEmpty())
    <div class="card card-site p-4">Заявок пока нет.</div>
@else
    <div class="table-responsive">
        <table class="table table-site align-middle">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Пользователь</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Способ оплаты</th>
                    <th>Статус</th>
                    <th>Изменить статус</th>
                </tr>
            </thead>
            <tbody>
            @foreach($applications as $application)
                <tr>
                    <td>{{ $application->id }}</td>
                    <td>
                        {{ $application->user->full_name }}<br>
                        <small>{{ $application->user->phone }}, {{ $application->user->email }}</small>
                    </td>
                    <td>{{ $application->course->name }}</td>
                    <td>{{ $application->start_date->format('d.m.Y') }}</td>
                    <td>{{ $application->payment_method }}</td>
                    <td>{{ $application->status }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.status', $application) }}" class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="{{ \App\Models\Application::STATUS_IN_PROGRESS }}" @selected($application->status === \App\Models\Application::STATUS_IN_PROGRESS)>{{ \App\Models\Application::STATUS_IN_PROGRESS }}</option>
                                <option value="{{ \App\Models\Application::STATUS_DONE }}" @selected($application->status === \App\Models\Application::STATUS_DONE)>{{ \App\Models\Application::STATUS_DONE }}</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Сохранить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
