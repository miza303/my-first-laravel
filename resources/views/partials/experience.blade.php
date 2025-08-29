<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js"
  type="module"
></script>

{{-- Judul --}}
<section class="pt-20 pb-4 text-center relative" data-aos="fade-down" data-aos-duration="1200">
   <h1 class="text-4xl font-bold relative z-10">My Experience</h1>

   {{-- Lottie overlapping judul --}}
   <dotlottie-wc
        src="https://lottie.host/c9b92599-cf06-499a-8486-df1c7d99a4ed/bSh009ZtNS.lottie"
        class="mx-auto -mt-6 mb-0 relative z-0"
        style="width: 220px; height: 220px"
        speed="1"
        autoplay
        loop
        data-aos="zoom-in"
        data-aos-duration="1500"
    ></dotlottie-wc>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start relative">

    <!-- Kolom Kiri: Daftar Experience -->
    <div class="space-y-6">

        <!-- Ketua OSIS -->
        <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
             data-aos="fade-right" data-aos-duration="1000">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">2025</div>
            <div>
                <h2 class="text-lg font-semibold">Ketua OSIS</h2>
                <p class="text-gray-400">Ponpes Hubbul Khoir</p>
            </div>
        </div>

        <!-- Ketua Bagian Ibadah -->
        <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
             data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">2024</div>
            <div>
                <h2 class="text-lg font-semibold">Ketua Bagian Ibadah</h2>
                <p class="text-gray-400">Ponpes Hubbul Khoir</p>
            </div>
        </div>

        <!-- Lomba Pidato B. Arab -->
        <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
             data-aos="fade-right" data-aos-delay="400" data-aos-duration="1000">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">2025</div>
            <div>
                <h2 class="text-lg font-semibold">Mengikuti Lomba Pidato B. Arab</h2>
                <p class="text-gray-400">CALEFEST / UMKA</p>
            </div>
        </div>

        <!-- Lomba Dai Muda -->
        <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
             data-aos="fade-right" data-aos-delay="600" data-aos-duration="1000">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">2025</div>
            <div>
                <h2 class="text-lg font-semibold">Mengikuti Lomba Dai Muda</h2>
                <p class="text-gray-400">FESTAIM / UMS</p>
            </div>
        </div>

        <!-- Lomba Dai Ramadan -->
        <div class="flex items-center space-x-6 bg-gray-900 p-6 rounded-2xl shadow-lg"
             data-aos="fade-right" data-aos-delay="800" data-aos-duration="1000">
            <div class="bg-blue-300 text-black font-semibold px-4 py-2 rounded-full shadow">2025</div>
            <div>
                <h2 class="text-lg font-semibold">Mengikuti Lomba Dai Ramadan</h2>
                <p class="text-gray-400">RAMAFEST / SMK MUHI Sukoharjo</p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Foto Besar -->
    <div class="flex justify-center"
         data-aos="fade-left" data-aos-duration="1200" data-aos-delay="500">
        <img src="{{ asset('images/akuex.png') }}"
             alt="My Experience Photo"
             class="rounded-xl shadow-lg w-full max-w-sm object-cover">
    </div>

</div>
