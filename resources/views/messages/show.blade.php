@extends('layout.layout')

@section('content')
<h1>Mensaje</h1>

<div style="background: white; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd;">
    <p><strong>De:</strong> {{ $message->name }} ({{ $message->email }})</p>
    <p><strong>Asunto:</strong> {{ $message->subject }}</p>
    <p><strong>Fecha:</strong> {{ $message->created_at->format('d/m/Y H:i') }}</p>
    <hr>
    <p>{{ $message->text }}</p>
</div>

<a href="{{ route('messages.index') }}" class="btn">Volver</a>
<form action="{{ route('messages.destroy', $message->id) }}" method="POST" style="display: inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Eliminar</button>
</form>
@endsection
