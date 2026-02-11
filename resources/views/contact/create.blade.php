@extends('layout.layout')

@section('content')
<h1>Contacto</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form action="{{ route('contact.store') }}" method="POST">
    @csrf
    
    <label>Nombre:</label>
    <input type="text" name="name" value="{{ Auth::check() ? Auth::user()->username : old('name') }}" {{ Auth::check() ? 'readonly' : '' }} required>
    
    <label>Email:</label>
    <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : old('email') }}" {{ Auth::check() ? 'readonly' : '' }} required>
    
    <label>Asunto:</label>
    <input type="text" name="subject" value="{{ old('subject') }}" required>
    
    <label>Mensaje:</label>
    <textarea name="text" rows="5" required>{{ old('text') }}</textarea>
    
    <button type="submit">Enviar</button>
</form>
@endsection
