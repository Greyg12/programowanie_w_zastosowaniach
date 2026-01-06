@extends('layouts.app')

@section('title', 'Szczegóły użytkownika')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between" style="align-items: center;">
        <h1>Szczegóły użytkownika</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edytuj</a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Powrót</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Imię i nazwisko</h3>
            <p style="font-size: 1.125rem; font-weight: 600;">{{ $user->name }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Email</h3>
            <p style="font-size: 1.125rem;">{{ $user->email }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Rola</h3>
            <p>
                @if($user->role == 'admin')
                    <span class="badge badge-admin">Administrator</span>
                @elseif($user->role == 'manager')
                    <span class="badge badge-manager">Manager</span>
                @else
                    <span class="badge badge-employee">Pracownik</span>
                @endif
            </p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Telefon</h3>
            <p style="font-size: 1.125rem;">{{ $user->phone ?? 'Nie podano' }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Stanowisko</h3>
            <p style="font-size: 1.125rem;">{{ $user->position ?? 'Nie określono' }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Status</h3>
            <p>
                @if($user->is_active)
                    <span class="badge badge-active">Aktywny</span>
                @else
                    <span class="badge badge-inactive">Nieaktywny</span>
                @endif
            </p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Data utworzenia</h3>
            <p style="font-size: 1.125rem;">{{ $user->created_at->format('d.m.Y H:i') }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Ostatnia aktualizacja</h3>
            <p style="font-size: 1.125rem;">{{ $user->updated_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>
</div>

@if($user->role == 'employee')
<div class="card">
    <h2>Ostatnie godziny pracy</h2>

    @if($user->workHours->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Godziny</th>
                    <th>Opis</th>
                    <th>Dodane przez</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->workHours as $workHour)
                <tr>
                    <td>{{ $workHour->work_date->format('d.m.Y') }}</td>
                    <td>{{ number_format($workHour->hours, 2) }} h</td>
                    <td>{{ $workHour->description ?? '-' }}</td>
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
@endif
@endsection
