@extends('layouts.app')

@section('title', 'Godziny pracy')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between" style="align-items: center;">
        <h1>Godziny pracy</h1>
        @if(auth()->user()->canAccessAdmin())
            <a href="{{ route('work-hours.create') }}" class="btn btn-success">Dodaj godziny pracy</a>
        @endif
    </div>

    <form method="GET" action="{{ route('work-hours.index') }}" style="margin-top: 1.5rem;">
        <div class="d-flex gap-2" style="align-items: end;">
            @if(!auth()->user()->isEmployee())
            <div class="form-group" style="margin-bottom: 0; flex: 1;">
                <label for="user_id">Pracownik</label>
                <select id="user_id" name="user_id" class="form-control">
                    <option value="">Wszyscy pracownicy</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="form-group" style="margin-bottom: 0; flex: 1;">
                <label for="month">Miesiąc</label>
                <input 
                    type="month" 
                    id="month" 
                    name="month" 
                    class="form-control" 
                    value="{{ request('month') }}"
                >
            </div>
            <button type="submit" class="btn btn-primary">Filtruj</button>
            <a href="{{ route('work-hours.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    @if($workHours->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Pracownik</th>
                    <th>Godziny</th>
                    <th>Opis</th>
                    <th>Dodane przez</th>
                    <th>Status</th>
                    @if(auth()->user()->canAccessAdmin())
                        <th>Akcje</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($workHours as $workHour)
                <tr>
                    <td>{{ $workHour->work_date->format('d.m.Y') }}</td>
                    <td>{{ $workHour->user->name }}</td>
                    <td>{{ number_format($workHour->hours, 2) }} h</td>
                    <td>{{ Str::limit($workHour->description ?? '-', 50) }}</td>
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
                    @if(auth()->user()->canAccessAdmin())
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('work-hours.show', $workHour) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Zobacz</a>
                                <a href="{{ route('work-hours.edit', $workHour) }}" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Edytuj</a>
                                <form action="{{ route('work-hours.destroy', $workHour) }}" method="POST" onsubmit="return confirm('Czy na pewno chcesz usunąć ten wpis?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Usuń</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem;">
            @if ($workHours->lastPage() > 1)
                @for ($i = 1; $i <= $workHours->lastPage(); $i++)
                    @if ($i == $workHours->currentPage())
                        <span style="padding: 0.5rem 0.75rem; border: 1px solid #667eea; border-radius: 5px; background-color: #667eea; color: white; min-width: 36px; text-align: center;">{{ $i }}</span>
                    @else
                        <a href="{{ $workHours->url($i) }}" style="padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #333; min-width: 36px; text-align: center;">{{ $i }}</a>
                    @endif
                @endfor
            @endif
        </div>
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak wpisów godzin pracy.</p>
    @endif
</div>
@endsection
