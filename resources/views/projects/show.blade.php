@extends('layouts.main')

@section('title', $project['title'])

@section('kontent')
<div class="max-w-4xl mx-auto bg-gradient-to-br from-[#212C3A] to-[#1E3A8A] rounded-2xl shadow-lg p-6">
    <h1 class="text-3xl font-bold mb-6 text-center text-white">{{ $project['title'] }}</h1>

    <!-- Foto besar -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @foreach($project['images'] as $img)
            <img src="{{ $img }}" alt="{{ $project['title'] }}" class="rounded-xl shadow-md w-full h-auto max-h-[500px] object-cover">
        @endforeach
    </div>

    <!-- Deskripsi -->
    <p class="text-white text-lg leading-relaxed mb-6">{{ $project['description'] }}</p>


@endsection
