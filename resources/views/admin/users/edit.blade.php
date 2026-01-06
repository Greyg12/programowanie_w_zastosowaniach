@extends('layouts.app')

@section('title', 'Edytuj użytkownika')

@section('content')
<div class="card">
    <h1>Edytuj użytkownika: {{ $user->name }}</h1>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Imię i nazwisko *</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                class="form-control" 
                value="{{ old('name', $user->name) }}" 
                required
            >
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Adres e-mail *</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-control" 
                value="{{ old('email', $user->email) }}" 
                required
            >
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="role">Rola *</label>
            <select id="role" name="role" class="form-control" required>
                <option value="employee" {{ old('role', $user->role) == 'employee' ? 'selected' : '' }}>Pracownik</option>
                <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
            @error('role')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Telefon</label>
            <input 
                type="text" 
                id="phone" 
                name="phone" 
                class="form-control" 
                value="{{ old('phone', $user->phone) }}"
            >
            @error('phone')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="position">Stanowisko</label>
            <input 
                type="text" 
                id="position" 
                name="position" 
                class="form-control" 
                value="{{ old('position', $user->position) }}"
            >
            @error('position')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Nowe hasło (zostaw puste, aby nie zmieniać)</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-control"
            >
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Potwierdź nowe hasło</label>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                class="form-control"
            >
        </div>

        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 0.5rem;">
                <input 
                    type="checkbox" 
                    name="is_active" 
                    value="1" 
                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                    style="width: auto;"
                >
                Konto aktywne
            </label>
        </div>

        <div class="d-flex gap-2" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-success">Zaktualizuj</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Anuluj</a>
        </div>
    </form>
</div>
@endsection
