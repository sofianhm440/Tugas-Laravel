@extends('layout')
@section('title', 'halaman blade')
@section('header')
    <h1>{{ $title }}</h1>
    @if ($ifLogin)
        <p>Ini ifLogin</p>
    @else
        <p>Ini else ifLogin</p>
    @endif

    <ol>
        @foreach ($product as $value)
            <li>{{$value}}</li>
        @endforeach
    </ol>

@endsection

@section('content')
    <div>
        <p>ini adalah teks content</p>
    </div>
@endsection

<x-alert>
    <p>ini adalah teks alert</p>
</x-alert>