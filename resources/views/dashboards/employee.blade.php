@extends('layouts.app')

@section('title', 'Mój Dashboard')

@section('content')
<div class="card">
    <h1>Witaj, {{ auth()->user()->name }}!</h1>
    <p>To jest Twój osobisty dashboard. Tutaj możesz zobaczyć swoje przepracowane godziny.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="text-align: center;">
        <h3 style="color: #667eea; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ number_format($monthlyTotal, 2) }}</h3>
        <p style="color: #666;">Godzin w tym miesiącu</p>
    </div>
    
    <div class="card" style="text-align: center;">
        <h3 style="color: #28a745; font-size: 2.5rem; margin-bottom: 0.5rem;">{{ number_format($totalHours, 2) }}</h3>
        <p style="color: #666;">Godzin łącznie</p>
    </div>
</div>

<div class="card">
    <h2>Moje ostatnie godziny pracy</h2>

    @if($myWorkHours->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Godziny</th>
                    <th>Opis</th>
                    <th>Dodane przez</th>
                    <th>Komentarze</th>
                </tr>
            </thead>
            <tbody>
                @foreach($myWorkHours as $workHour)
                <tr>
                    <td>{{ $workHour->work_date->format('d.m.Y') }}</td>
                    <td>{{ number_format($workHour->hours, 2) }} h</td>
                    <td>{{ $workHour->description ?? 'Brak opisu' }}</td>
                    <td>{{ $workHour->addedBy->name }}</td>
                    <td>
                        @if($workHour->comments->count() > 0)
                            <a href="{{ route('employee.work-hours.show', $workHour) }}" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">
                                {{ $workHour->comments->count() }} komentarzy
                            </a>
                        @else
                            <span style="color: #999;">Brak</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 1rem;">
            <a href="{{ route('employee.work-hours') }}" class="btn btn-primary">Zobacz wszystkie</a>
        </div>
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak wpisów godzin pracy.</p>
    @endif
</div>

<div class="card">
    <h2>Informacje o koncie</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
        <div>
            <strong>Email:</strong><br>
            <span>{{ auth()->user()->email }}</span>
        </div>
        <div>
            <strong>Telefon:</strong><br>
            <span>{{ auth()->user()->phone ?? 'Nie podano' }}</span>
        </div>
        <div>
            <strong>Stanowisko:</strong><br>
            <span>{{ auth()->user()->position ?? 'Nie określono' }}</span>
        </div>
        <div>
            <strong>Rola:</strong><br>
            <span class="badge badge-employee">Pracownik</span>
        </div>
    </div>
</div>
@endsection
