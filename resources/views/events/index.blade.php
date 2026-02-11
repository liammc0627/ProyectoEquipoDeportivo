@extends('layout.layout')

@section('content')
@auth
    @if(Auth::user()->role === 'admin')
        <div style="margin-top: 30px; margin-bottom: 30px;">
            <a href="{{route('events.create')}}" class="btn">Crear Evento</a>
        </div>
    @endif
@endauth
<h1>Eventos</h1>

<div class="events-list">
    @foreach ($events as $event)
        <div class="event-card">
            <h3>{{ $event->name }}</h3>
            <p><strong>Fecha:</strong> {{ $event->date }}</p>
            <p><strong>Hora:</strong> {{ $event->hour }}</p>
            <p><strong>Ubicación:</strong> {{ $event->location }}</p>
            <a href="{{ $event->map }}">Ver Mapa</a>
            <p><strong>Descripción:</strong> {{ $event->description }}</p>

            <div class="event-actions">
                @auth
                    <a href="{{ route('events.show', $event->id) }}">Ver detalles</a>
                @endauth
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('events.edit', $event->id) }}">Editar</a>
                        <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    @endif
                @endauth
            </div>
            <hr>
        </div>
    @endforeach
</div>

@endsection
