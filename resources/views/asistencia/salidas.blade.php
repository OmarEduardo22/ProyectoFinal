
@extends('layouts.app')

@section('title', 'Registrar salidas')

@section('header', 'Registro de salidas')

@section('content')

@include('asistencia.lector', [
    'tipo' => 'salida',
    'rutaRegistro' => route('asistencia.salidas.registrar')
])

@endsection
