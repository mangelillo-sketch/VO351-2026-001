@extends('Layouts.site')

@section('title', 'Aggiungi videogioco')

@section('content')

    <h2>Aggiungi un videogioco</h2>

    <form action='/videogiochi/aggiungi' method='POST'>
        @csrf

        <label for='nome'>Nome videogioco</label>

        <input type='text' id='nome' name='nome' required>

        <button type='submit'>Invia</button>
    </form>

@endsection