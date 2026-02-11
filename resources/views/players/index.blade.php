@extends('layout.layout')

@section('content')
    @auth
        @if(Auth::user()->role === 'admin')
            <div style="margin-top: 30px; margin-bottom: 30px;">
                <a href="{{route('players.create')}}" class="btn">Crear Jugador</a>
            </div>
        @endif
    @endauth
    <h1>Estos son los jugadores del FC Barcelona</h1>

    <div class="players-grid">
        @foreach ($players as $player)
            <div class="player-card">
                <a href="{{ route('players.show', $player) }}">
                    <img src="/storage/{{$player->picture}}" alt="Jugador {{$player->name}}">
                    <h3>{{$player->name}}</h3>
                    <div class="age">{{$player->age}} años</div>
                    @if($player->description)
                        <div class="description">{{$player->description}}</div>
                    @endif
                </a>
            </div>
        @endforeach
    </div>
@endsection
