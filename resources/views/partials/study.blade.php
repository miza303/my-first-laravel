{{-- Judul --}}
<section class="py-20 text-center relative"
         data-aos="fade-down"
         data-aos-duration="1200">
   <h1 class="text-4xl font-bold">My Study</h1>

   {{-- Lottie DI ATAS SEMUA --}}
   <dotlottie-wc
        src="https://lottie.host/ff05de08-1725-426b-a5c1-ddda7cccccbe/Gz3Q2FlkFW.lottie"
        style="width: 300px; height: 300px; z-index: 50;"
        class="absolute top-0 right-0"
        speed="1"
        autoplay
        loop
        data-aos="zoom-in"
        data-aos-duration="1500"
        data-aos-delay="300"
    ></dotlottie-wc>

<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js"
  type="module"
></script>

<div class="relative space-y-10 z-10">

    <!-- MI Al-Barokah -->
    <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
         data-aos="fade-right"
         data-aos-duration="1000">
        <img src="{{ asset('images/mialba.png') }}" alt="MI Logo"
             class="w-20 h-20 object-contain rounded-full border-2 border-teal-400 shadow-md">
        <div>
            <span class="bg-sky-400 text-gray-900 px-5 py-2 rounded-full shadow-md text-sm font-bold">
                2015 - 2021
            </span>
            <h2 class="text-2xl font-semibold mt-3 text-white">MI Al-Barokah - Salatiga</h2>
            <p class="text-gray-300">
                Mendapat pembelajaran agama dan pengembangan soft skill seperti disiplin,
                tanggung jawab, dan komunikasi.
            </p>
        </div>
    </div>

    <!-- Ponpes Ibnu Abbas -->
    <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
         data-aos="fade-right"
         data-aos-duration="1000"
         data-aos-delay="200">
        <img src="{{ asset('images/ibnuabbas.png') }}" alt="Ponpes Ibnu Abbas Logo"
             class="w-20 h-20 object-contain rounded-full border-2 border-teal-400 shadow-md">
        <div>
            <span class="bg-sky-400 text-gray-900 px-5 py-2 rounded-full shadow-md text-sm font-bold">
                2021 - 2024
            </span>
            <h2 class="text-2xl font-semibold mt-3 text-white">Ponpes Ibnu Abbas As-Salafi - Sragen</h2>
            <p class="text-gray-300">
                Memperdalam ilmu agama dan memperbanyak hafalan Al-Qur’an,
                serta mengasah pemahaman agama.
            </p>
        </div>
    </div>

    <!-- Ponpes Hubbul Khoir -->
    <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
         data-aos="fade-right"
         data-aos-duration="1000"
         data-aos-delay="400">
        <img src="{{ asset('images/hklogo.png') }}" alt="Ponpes Hubbul Khoir Logo"
             class="w-20 h-20 object-contain rounded-full border-2 border-teal-400 shadow-md">
        <div>
            <span class="bg-sky-400 text-gray-900 px-5 py-2 rounded-full shadow-md text-sm font-bold">
                2024 - 2025
            </span>
            <h2 class="text-2xl font-semibold mt-3 text-white">Ponpes Hubbul Khoir - Sukoharjo</h2>
            <p class="text-gray-300">
                Mulai mempelajari pemrograman, desain grafis, kerja tim, kepemimpinan,
                dan aktif dalam komunitas IT.
            </p>
        </div>
    </div>

</div>
