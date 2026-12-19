@extends('layout')
@section('title', 'Blade Page')
@section('header', $title)
@section('content')
@section('footer', 'Jadi ini adalah beberapa produk yang kami tampilkan pada halaman Blade')
@section('closing', $closing)
    <ol>
        @foreach ($products as $value)
            <li>{{ $value }}</li>
        @endforeach
    </ol>

@endsection
