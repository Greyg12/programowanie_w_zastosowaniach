@extends('layouts.app')

@section('title', 'Rejestracja - Firma XYZ')

@section('extra-css')
<style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .register-container {
        max-width: 550px;
        width: 100%;
        margin: 2rem auto;
    }

    .register-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        padding: 3rem;
    }

    .register-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .register-header h1 {
        color: #667eea;
        margin-bottom: 0.5rem;
    }

    .register-header p {
        color: #666;
    }

    .login-link {
        text-align: center;
        margin-top: 1.5rem;
        color: #666;
    }

    .login-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
</style>
@endsection

@section('content')
<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <h1>Stwórz konto</h1>
            <p>Dołącz do Firmy XYZ</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Imię i nazwisko *</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus
                    placeholder="Jan Kowalski"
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
                    value="{{ old('email') }}" 
                    required
                    placeholder="jan.kowalski@email.com"
                >
                @error('email')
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
                    value="{{ old('phone') }}"
                    placeholder="+48 123 456 789"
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
                    value="{{ old('position') }}"
                    placeholder="np. Programista"
                >
                @error('position')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Hasło *</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    required
                    placeholder="Minimum 8 znaków"
                >
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Potwierdź hasło *</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    class="form-control" 
                    required
                    placeholder="Powtórz hasło"
                >
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                Zarejestruj się
            </button>
        </form>

        <div class="login-link">
            Masz już konto? <a href="{{ route('login') }}">Zaloguj się</a>
        </div>
    </div>
</div>
@endsection
