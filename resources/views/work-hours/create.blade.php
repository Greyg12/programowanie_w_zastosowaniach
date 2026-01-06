@extends('layouts.app')

@section('title', 'Dodaj godziny pracy')

@section('content')
<div class="card">
    <h1>Dodaj godziny pracy</h1>

    <form method="POST" action="{{ route('work-hours.store') }}">
        @csrf

        <div class="form-group">
            <label for="user_id">Pracownik *</label>
            <select id="user_id" name="user_id" class="form-control" required>
                <option value="">Wybierz pracownika</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="work_date">Data pracy *</label>
            <input 
                type="date" 
                id="work_date" 
                name="work_date" 
                class="form-control" 
                value="{{ old('work_date', now()->format('Y-m-d')) }}" 
                required
            >
            @error('work_date')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="hours">Liczba godzin *</label>
            <input 
                type="number" 
                id="hours" 
                name="hours" 
                class="form-control" 
                step="0.5"
                min="0.5"
                max="24"
                value="{{ old('hours', '8') }}" 
                required
            >
            @error('hours')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Opis</label>
            <textarea 
                id="description" 
                name="description" 
                class="form-control" 
                rows="4"
                placeholder="Opcjonalny opis wykonanej pracy..."
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-success">Dodaj</button>
            <a href="{{ route('work-hours.index') }}" class="btn btn-secondary">Anuluj</a>
        </div>
    </form>
</div>
@endsection
