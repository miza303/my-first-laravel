@extends('layouts.main')

@section('title', 'About Me')

@section('kontent')

{{-- lottiefiles --}}
<script
    src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js"
    type="module"
></script>

<!-- Konten utama: Foto + Animasi Welcome + Paragraf -->
<div class="flex flex-col md:flex-row items-center md:space-x-8 text-center md:text-left mt-10">

    <!-- Foto + Lingkaran muter -->
    <div class="relative flex-shrink-0 mb-6 md:mb-0">
        <!-- Foto Profil (di atas animasi) -->
        <img src="{{ asset('images/mmiiim.png') }}" alt="Profile"
            class="relative z-10 rounded-2xl shadow-lg w-64 h-64 object-cover">
    </div>

    <!-- Animasi Welcome -->
    <div class="flex-shrink-0 mb-6 md:mb-0">
        <dotlottie-wc
            src="https://lottie.host/674e8b54-1f2c-4f12-85b6-4dd19c82e0e7/9QkP882RY4.lottie"
            class="mx-auto"
            style="width: 200px; height: 200px"
            speed="1"
            autoplay
            loop
        ></dotlottie-wc>
    </div>

    <!-- Nama & Deskripsi -->
    <div class="max-w-xl">
        <h1 class="text-5xl font-bold mb-4 text-teal-400">Miza</h1>
        <p class="text-lg text-gray-300 leading-relaxed">
            Halo 👋, saya seorang <span class="font-semibold text-teal-300">web developer</span>
            yang suka membuat website interaktif, modern, dan profesional.
            Dengan <span class="font-semibold">Laravel</span> & <span class="font-semibold">Bootstrap</span>,
            saya bisa membangun web sesuai kebutuhan perusahaan maupun personal. 🚀
        </p>
    </div>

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

    <!-- Foto Logo (nempel kanan) -->
    <div class="flex-shrink-0">
        <img src="{{ asset('images/loggg3.png') }}"
             alt="Logo Miza"
             class="rounded-2xl shadow-lg max-w-md h-auto object-contain">
    </div>

        <dotlottie-wc
        src="https://lottie.host/0c13a709-6290-47d1-beeb-668b279544ae/xVdcQ1u9tF.lottie"
        class="absolute -top-300 right-0"
        style="width: 300px;height: 300px"
        speed="1"
        autoplay
        loop
        ></dotlottie-wc>

</div>
@endsection
