@extends('layouts.app')

@section('title', 'Accesso - PalestraPro')

@section('content')
    <h2>Accedi al tuo account</h2>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    {{-- Form di login per utenti registrati --}}
    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div>
            <label for="email">Indirizzo email</label>
            <input type="email" id="email" name="email" required value="{{ old('email') }}" autocomplete="username">

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Accedi</button>
    </form>

    <p>Non hai ancora un account? <a href="{{ route('register') }}">Registrati</a></p>
@endsection
