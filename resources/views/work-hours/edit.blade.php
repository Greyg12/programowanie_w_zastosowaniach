@extends('layouts.app')

@section('title', 'Edytuj godziny pracy')

@section('content')
<div class="card">
    <h1>Edytuj godziny pracy</h1>

    <form method="POST" action="{{ route('work-hours.update', $workHour) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="user_id">Pracownik *</label>
            <select id="user_id" name="user_id" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $workHour->user_id) == $user->id ? 'selected' : '' }}>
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
                value="{{ old('work_date', $workHour->work_date->format('Y-m-d')) }}" 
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
                value="{{ old('hours', $workHour->hours) }}" 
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
            >{{ old('description', $workHour->description) }}</textarea>
            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status *</label>
            <select id="status" name="status" class="form-control" required>
                <option value="pending" {{ old('status', $workHour->status) == 'pending' ? 'selected' : '' }}>Oczekuje</option>
                <option value="approved" {{ old('status', $workHour->status) == 'approved' ? 'selected' : '' }}>Zatwierdzono</option>
                <option value="rejected" {{ old('status', $workHour->status) == 'rejected' ? 'selected' : '' }}>Odrzucono</option>
            </select>
            @error('status')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-success">Zaktualizuj</button>
            <a href="{{ route('work-hours.index') }}" class="btn btn-secondary">Anuluj</a>
        </div>
    </form>
</div>
@endsection
