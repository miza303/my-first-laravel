@extends('layouts.main')

@section('kontent')
    {{-- About Section --}}
    <section id="about" data-aos="fade-up" class="mb-5">
        @include('partials.about')
    </section>

    {{-- Study Section --}}
    <section id="study" data-aos="fade-right" class="mb-5">
        @include('partials.study')
    </section>


    {{-- skill Section --}}
    <section id="skill" data-aos="fade-left" class="mb-5">
    @include('partials.skill')
    </section>


    {{-- Experience Section --}}
    <section id="experience" data-aos="fade-left" class="mb-5">
        @include('partials.experience')
    </section>

    {{-- Projects Section --}}
    <section id="projects" data-aos="zoom-in" class="mb-5">
        @include('partials.projects')
    </section>
@endsection
