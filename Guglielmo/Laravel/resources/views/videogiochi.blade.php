{{--
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Catalogo videogiochi</title>
</head>
<body>
    <h1>{{ $titolo }}</h1>
    <p>Benvenuto nella mia prima View Laravel!</p>
    
    <h2>Elenco videogiochi</h2>

    @if(count ($videogiochi) >0)

    <ul>
        @foreach($videogiochi as $videogioco)
        <li>{{$videogioco}}</li>
        @endforeach
    </ul>

    @else

        <p>Non ci sono videogiochi nella collezione.</p>
    
    @endif
 
    <ul>
        @forelse ($videogiochi as $videogioco)
            <li>{{ $videogioco }}</li>
        @empty
            <li>La tua collezione è vuota!</li>
        @endforelse
    </ul>
    
    @forelse ($videogiochi as $videogioco)
        @if ($loop->first)
            <ul>
        @endif

        <li>{{ $videogioco }}</li>

        @if ($loop->last)
            </ul>
        @endif
    @empty
        <p>La tua collezione è vuota!</p>
    @endforelse
    
</body>
</html>
--}}

@extends('Layouts.site')

@section('title','Catalogo videogiochi')

@section('content')

    <h1>{{ $titolo }}</h1>

    <h2>Elenco videogiochi</h2>

    <ul>
        @forelse($videogiochi as $videogioco)
            <li>{{ $videogioco }}</li>
        @empty
            <li>La tua collezione è vuota!</li>
        @endforelse
    </ul>

@endsection