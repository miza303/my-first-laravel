@extends('layouts.main')

@section('title', 'My Experience')

@section('kontent')

{{-- animasi dateng --}}
<section class="py-20" data-aos="fade-right">
   <h1 class="text-4xl font-bold">Welcome to My Experience</h1>
</section>
{{-- <h1 class="text-3xl font-bold mb-6 text-center">My Experience</h1> --}}

<div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">


    <!-- Kolom Kiri: Daftar Experience -->
    <div class="space-y-6">
        <!-- Ketua OSIS -->
        <div class="flex items-start space-x-4">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">
                2025
            </div>
            <div>
                <h2 class="text-lg font-semibold">Ketua OSIS</h2>
                <p class="text-gray-400">Ponpes Hubbul Khoir</p>
            </div>
        </div>

        <!-- Ketua Bagian Ibadah -->
        <div class="flex items-start space-x-4">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">
                2024
            </div>
            <div>
                <h2 class="text-lg font-semibold">Ketua Bagian Ibadah</h2>
                <p class="text-gray-400">Ponpes Hubbul Khoir</p>
            </div>
        </div>

        <!-- Lomba Pidato B. Arab -->
        <div class="flex items-start space-x-4">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">
                2025
            </div>
            <div>
                <h2 class="text-lg font-semibold">Mengikuti Lomba Pidato B. Arab</h2>
                <p class="text-gray-400">CALEFEST / UMKA</p>
            </div>
        </div>

        <!-- Lomba Dai Muda -->
        <div class="flex items-start space-x-4">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">
                2025
            </div>
            <div>
                <h2 class="text-lg font-semibold">Mengikuti Lomba Dai Muda</h2>
                <p class="text-gray-400">FESTAIM / UMS</p>
            </div>
        </div>

        <!-- Lomba Dai Ramadan -->
        <div class="flex items-start space-x-4">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">
                2025
            </div>
            <div>
                <h2 class="text-lg font-semibold">Mengikuti Lomba Dai Ramadan</h2>
                <p class="text-gray-400">RAMAFEST / SMK MUHI Sukoharjo</p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Foto Besar -->
    <div class="flex justify-center">
        <img src="{{ asset('images/akuex.png') }}"
             alt="My Experience Photo"
             class="rounded-xl shadow-lg w-full max-w-sm object-cover">
    </div>

</div>
@endsection
