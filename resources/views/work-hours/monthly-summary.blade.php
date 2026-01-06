@extends('layouts.app')

@section('title', 'Raport miesięczny')

@section('content')
<div class="card">
    <h1>Raport miesięczny - {{ $date->format('F Y') }}</h1>

    <form method="GET" action="{{ route('work-hours.monthly-summary') }}" style="margin-top: 1.5rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="user_id">Pracownik</label>
                <select id="user_id" name="user_id" class="form-control">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $user->id == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="month">Miesiąc</label>
                <input 
                    type="month" 
                    id="month" 
                    name="month" 
                    class="form-control" 
                    value="{{ $date->format('Y-m') }}"
                >
            </div>

            <button type="submit" class="btn btn-primary">Pokaż raport</button>
        </div>
    </form>
</div>

<div class="card">
    <h2>Podsumowanie dla: {{ $user->name }}</h2>
    
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 10px; text-align: center; margin-top: 1rem;">
        <h3 style="color: white; font-size: 3rem; margin-bottom: 0.5rem;">{{ number_format($totalHours, 2) }} h</h3>
        <p style="color: rgba(255, 255, 255, 0.9); margin: 0;">Całkowita liczba godzin w {{ $date->format('F Y') }}</p>
    </div>
</div>

<div class="card">
    <h2>Szczegóły dzienne</h2>

    @if($workHours->count() > 0)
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
                @foreach($workHours as $workHour)
                <tr>
                    <td>{{ $workHour->work_date->format('d.m.Y (l)') }}</td>
                    <td><strong>{{ number_format($workHour->hours, 2) }} h</strong></td>
                    <td>{{ Str::limit($workHour->description ?? '-', 50) }}</td>
                    <td>{{ $workHour->addedBy->name }}</td>
                    <td>
                        @if($workHour->comments->count() > 0)
                            <a href="{{ route('work-hours.show', $workHour) }}" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">
                                {{ $workHour->comments->count() }} komentarzy
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
                <tr style="background-color: #f8f9fa; font-weight: bold;">
                    <td>SUMA</td>
                    <td colspan="4">{{ number_format($totalHours, 2) }} godzin</td>
                </tr>
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak wpisów w wybranym miesiącu.</p>
    @endif
</div>
@endsection
