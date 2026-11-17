@extends('layouts.app')

@section('title', 'Registrar entradas')

@section('header', 'Registro de entradas')

@section('content')

@include('asistencia.lector', [
    'tipo' => 'entrada',
    'rutaRegistro' => route('asistencia.entradas.registrar')
])

@endsection
