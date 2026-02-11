@extends('layout.layout')

@section('content')
<h1>Mensajes</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

@if($messages->count() > 0)
    @foreach($messages as $message)
        <div style="background: white; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd; {{ !$message->readed ? 'border-left: 4px solid #A50044;' : '' }}">
            <h3>{{ $message->subject }} @if(!$message->readed)<strong style="color: #A50044;"> [NUEVO]</strong>@endif</h3>
            <p>De: {{ $message->name }}</p>
            <p>Fecha: {{ $message->created_at->format('d/m/Y H:i') }}</p>
            <a href="{{ route('messages.show', $message->id) }}" class="btn">Ver</a>
            <form action="{{ route('messages.destroy', $message->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </div>
    @endforeach
@else
    <p>No hay mensajes.</p>
@endif
@endsection
