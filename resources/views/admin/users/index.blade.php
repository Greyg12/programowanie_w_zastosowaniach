@extends('layouts.app')

@section('title', 'Zarządzanie użytkownikami')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between" style="align-items: center;">
        <h1>Użytkownicy</h1>
        <a href="{{ route('users.create') }}" class="btn btn-success">Dodaj użytkownika</a>
    </div>

    @if($users->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imię i nazwisko</th>
                    <th>Email</th>
                    <th>Rola</th>
                    <th>Stanowisko</th>
                    <th>Status</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'admin')
                            <span class="badge badge-admin">Administrator</span>
                        @elseif($user->role == 'manager')
                            <span class="badge badge-manager">Manager</span>
                        @else
                            <span class="badge badge-employee">Pracownik</span>
                        @endif
                    </td>
                    <td>{{ $user->position ?? '-' }}</td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-active">Aktywny</span>
                        @else
                            <span class="badge badge-inactive">Nieaktywny</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('users.show', $user) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Zobacz</a>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Edytuj</a>
                            @if($user->id != auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Czy na pewno chcesz usunąć tego użytkownika?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Usuń</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem;">
            @if ($users->lastPage() > 1)
                @for ($i = 1; $i <= $users->lastPage(); $i++)
                    @if ($i == $users->currentPage())
                        <span style="padding: 0.5rem 0.75rem; border: 1px solid #667eea; border-radius: 5px; background-color: #667eea; color: white; min-width: 36px; text-align: center;">{{ $i }}</span>
                    @else
                        <a href="{{ $users->url($i) }}" style="padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #333; min-width: 36px; text-align: center;">{{ $i }}</a>
                    @endif
                @endfor
            @endif
        </div>
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak użytkowników.</p>
    @endif
</div>
@endsection
