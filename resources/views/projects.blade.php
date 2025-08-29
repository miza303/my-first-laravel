@extends('layouts.main')

@section('title', 'My Projects')

@section('kontent')
<h1 class="text-3xl font-bold mb-6 text-center text-white">My Projects</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 bg-gradient-to-br from-[#212C3A] to-[#1E3A8A] p-6 rounded-2xl">


   <!-- Project 1 -->
<a href="{{ route('projects.show', 1) }}">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
        <img src="{{ asset('images/akunwebbb.png') }}" alt="Project 1">
        <div class="p-4">
            <h2 class="text-lg font-semibold text-black">Laravel Web</h2>
            <p class="text-blue-400">Website toko online Akun ML.</p>
        </div>
    </div>
</a>

<!-- Project 2 -->
<a href="{{ route('projects.show', 2) }}">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
        <img src="{{ asset('images/masjid.png') }}" alt="Project 2">
        <div class="p-4">
            <h2 class="text-lg font-semibold text-black">WordPress</h2>
            <p class="text-blue-400">Website untuk masjid menggunakan wordpress</p>
        </div>
    </div>
</a>

<!-- Project 3 -->
<a href="{{ route('projects.show', 3) }}">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
        <img src="{{ asset('images/tampil.png') }}" alt="Project 3">
        <div class="p-4">
            <h2 class="text-lg font-semibold text-black">Portfolio Website</h2>
            <p class="text-blue-400">Website portofolio pribadi dengan Laravel & Tailwind.</p>
        </div>
    </div>
</a>

</div>

<!-- Bagian bawah -->
<div class="mt-16 flex flex-col md:flex-row items-center md:items-center md:justify-between space-y-6 md:space-y-0 md:space-x-12 text-center md:text-left">
    <!-- Deskripsi bawah -->
    <div class="max-w-xl">
        <h2 class="text-3xl font-bold mb-4 text-teal-400">Tentang Logo</h2>
        <p class="text-lg text-gray-300 leading-relaxed">
            Logo ini merepresentasikan identitas saya sebagai developer.
            Dengan desain yang simpel namun profesional, logo ini mencerminkan
            visi untuk terus berkembang dalam dunia digital. ✨
        </p>
    </div>

    <!-- Foto Logo -->
    <div class="flex-shrink-0">
        <img src="{{ asset('images/loggg3.png') }}"
             alt="Logo Miza"
             class="rounded-2xl shadow-lg max-w-md h-auto object-contain">
    </div>
</div>
@endsection
