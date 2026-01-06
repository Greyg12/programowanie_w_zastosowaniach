@extends('layouts.app')

@section('title', 'Dashboard Managera')

@section('content')
<div class="card">
    <h1>Dashboard Managera</h1>
    <p>Witaj, {{ auth()->user()->name }}! Zarządzaj godzinami pracy swojego zespołu.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="text-align: center;">
        <h3 style="color: #667eea; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ $employees->count() }}</h3>
        <p style="color: #666;">Pracowników</p>
    </div>
    
    <div class="card" style="text-align: center;">
        <h3 style="color: #28a745; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ number_format($monthlyTotal, 2) }}</h3>
        <p style="color: #666;">Godzin w tym miesiącu</p>
    </div>
</div>

<div class="card">
    <h2>Pracownicy</h2>
    @if($employees->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Imię i nazwisko</th>
                    <th>Email</th>
                    <th>Stanowisko</th>
                    <th>Liczba wpisów</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->position ?? 'Nie określono' }}</td>
                    <td>{{ $employee->work_hours_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak pracowników.</p>
    @endif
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
                </tr>
            </thead>
            <tbody>
                @foreach($recentWorkHours as $workHour)
                <tr>
                    <td>{{ $workHour->work_date->format('d.m.Y') }}</td>
                    <td>{{ $workHour->user->name }}</td>
                    <td>{{ number_format($workHour->hours, 2) }} h</td>
                    <td>{{ $workHour->addedBy->name }}</td>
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
        <a href="{{ route('work-hours.create') }}" class="btn btn-success">Dodaj godziny pracy</a>
        <a href="{{ route('work-hours.monthly-summary') }}" class="btn btn-primary">Zobacz raporty miesięczne</a>
    </div>
</div>
@endsection
