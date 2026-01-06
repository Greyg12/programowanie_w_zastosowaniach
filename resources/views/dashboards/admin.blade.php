@extends('layouts.app')

@section('title', 'Dashboard Administratora')

@section('content')
<div class="card">
    <h1>Dashboard Administratora</h1>
    <p>Witaj, {{ auth()->user()->name }}! Masz pełny dostęp do systemu.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="text-align: center;">
        <h3 style="color: #667eea; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ $totalUsers }}</h3>
        <p style="color: #666;">Wszystkich użytkowników</p>
    </div>
    
    <div class="card" style="text-align: center;">
        <h3 style="color: #28a745; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ $activeUsers }}</h3>
        <p style="color: #666;">Aktywnych użytkowników</p>
    </div>
    
    <div class="card" style="text-align: center;">
        <h3 style="color: #ffc107; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ number_format($totalWorkHours, 2) }}</h3>
        <p style="color: #666;">Godzin przepracowanych</p>
    </div>
</div>

<div class="card">
    <div class="d-flex justify-content-between" style="align-items: center;">
        <h2>Ostatnie wpisy godzin pracy</h2>
        <a href="{{ route('work-hours.index') }}" class="btn btn-primary">Zobacz wszystkie</a>
    </div>

    @if($recentWorkHours->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Pracownik</th>
                    <th>Godziny</th>
                    <th>Dodane przez</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentWorkHours as $workHour)
                <tr>
                    <td>{{ $workHour->work_date->format('d.m.Y') }}</td>
                    <td>{{ $workHour->user->name }}</td>
                    <td>{{ number_format($workHour->hours, 2) }} h</td>
                    <td>{{ $workHour->addedBy->name }}</td>
                    <td>
                        @if($workHour->status == 'approved')
                            <span class="badge badge-active">Zatwierdzono</span>
                        @elseif($workHour->status == 'pending')
                            <span class="badge" style="background-color: #ffc107; color: #212529;">Oczekuje</span>
                        @else
                            <span class="badge badge-inactive">Odrzucono</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak wpisów godzin pracy.</p>
    @endif
</div>

<div class="card">
    <h2>Szybkie akcje</h2>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
        <a href="{{ route('users.create') }}" class="btn btn-success">Dodaj użytkownika</a>
        <a href="{{ route('users.index') }}" class="btn btn-primary">Zarządzaj użytkownikami</a>
        <a href="{{ route('work-hours.create') }}" class="btn btn-warning">Dodaj godziny pracy</a>
    </div>
</div>
@endsection
