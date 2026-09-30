@extends('layouts.app')

@section('titulo', $titulo)

@section('contenido')

    <h1 class="mb-4">{{ $titulo }}</h1>

    <div class="alert alert-info">Este módulo se encuentra en desarrollo.</div>

@endsection
