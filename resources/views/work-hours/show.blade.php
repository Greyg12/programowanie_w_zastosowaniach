@extends('layouts.app')

@section('title', 'Szczegóły godzin pracy')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between" style="align-items: center;">
        <h1>Szczegóły godzin pracy</h1>
        <div class="d-flex gap-2">
            @if(auth()->user()->canAccessAdmin())
                <a href="{{ route('work-hours.edit', $workHour) }}" class="btn btn-warning">Edytuj</a>
            @endif
            <a href="{{ route('work-hours.index') }}" class="btn btn-secondary">Powrót</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Pracownik</h3>
            <p style="font-size: 1.125rem; font-weight: 600;">{{ $workHour->user->name }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Data pracy</h3>
            <p style="font-size: 1.125rem; font-weight: 600;">{{ $workHour->work_date->format('d.m.Y') }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Liczba godzin</h3>
            <p style="font-size: 1.5rem; font-weight: 600; color: #667eea;">{{ number_format($workHour->hours, 2) }} h</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Dodane przez</h3>
            <p style="font-size: 1.125rem;">{{ $workHour->addedBy->name }}</p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Status</h3>
            <p>
                @if($workHour->status == 'approved')
                    <span class="badge badge-active">Zatwierdzono</span>
                @elseif($workHour->status == 'pending')
                    <span class="badge" style="background-color: #ffc107; color: #212529;">Oczekuje</span>
                @else
                    <span class="badge badge-inactive">Odrzucono</span>
                @endif
            </p>
        </div>

        <div>
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Data utworzenia</h3>
            <p style="font-size: 1.125rem;">{{ $workHour->created_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>

    @if($workHour->description)
        <div style="margin-top: 2rem;">
            <h3 style="font-size: 1rem; color: #666; margin-bottom: 0.5rem;">Opis</h3>
            <p style="background-color: #f8f9fa; padding: 1rem; border-radius: 5px;">{{ $workHour->description }}</p>
        </div>
    @endif
</div>

<div class="card">
    <h2>Komentarze ({{ $workHour->comments->count() }})</h2>

    <form method="POST" action="{{ route('comments.store', $workHour) }}" style="margin-bottom: 2rem;">
        @csrf
        <div class="form-group">
            <label for="comment">Dodaj komentarz</label>
            <textarea 
                id="comment" 
                name="comment" 
                class="form-control" 
                rows="3"
                required
                placeholder="Wpisz swój komentarz..."
            ></textarea>
            @error('comment')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Dodaj komentarz</button>
    </form>

    @if($workHour->comments->count() > 0)
        @foreach($workHour->comments as $comment)
            <div style="background-color: #f8f9fa; padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border-left: 3px solid #667eea;">
                <div class="d-flex justify-content-between" style="align-items: center; margin-bottom: 0.5rem;">
                    <div>
                        <strong>{{ $comment->user->name }}</strong>
                        @if($comment->user->role == 'admin')
                            <span class="badge badge-admin" style="font-size: 0.75rem;">Admin</span>
                        @elseif($comment->user->role == 'manager')
                            <span class="badge badge-manager" style="font-size: 0.75rem;">Manager</span>
                        @endif
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <small style="color: #666;">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
                        @if($comment->user_id == auth()->id() || auth()->user()->canAccessAdmin())
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Czy na pewno chcesz usunąć ten komentarz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Usuń</button>
                            </form>
                        @endif
                    </div>
                </div>
                <p style="margin: 0;">{{ $comment->comment }}</p>
            </div>
        @endforeach
    @else
        <p style="text-align: center; color: #666; padding: 2rem;">Brak komentarzy.</p>
    @endif
</div>
@endsection
