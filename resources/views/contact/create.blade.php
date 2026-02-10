@extends('layout.layout')

@section('content')
<form>
    <ul>
        <li>Nombre:</li>
        <input type="text" name="name">
        <li>Mail:</li>
        <input type="email" name="email">
        <input type="submit" value="Enviar">
    </ul>
@endsection
