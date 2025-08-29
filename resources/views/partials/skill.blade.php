<script
    src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js"
    type="module"
></script>

<section class="py-20">
    <h1 class="text-4xl font-bold mb-12 text-center text-white">My Skill</h1>

    <div class="relative max-w-4xl mx-auto space-y-10">
        <!-- 1 (Skill kiri, gambar kanan) -->
        <div class="flex items-center justify-start"
             data-aos="fade-right" data-aos-duration="1000">
            <div class="flex items-center w-full max-w-lg gap-6">
                <div class="bg-gray-900 p-6 rounded-2xl shadow-lg w-1/2">
                    <h2 class="font-bold text-teal-300">PHP</h2>
                </div>
                <img src="{{ asset('images/php.png') }}" alt="PHP Logo" class="w-20 h-20 rounded-xl shadow-lg">
            </div>
        </div>

        <!-- 2 (Skill kanan, gambar kiri) -->
        <div class="flex items-center justify-end"
             data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
            <div class="flex items-center w-full max-w-lg gap-6 flex-row-reverse">
                <div class="bg-gray-900 p-6 rounded-2xl shadow-lg w-1/2 text-right">
                    <h2 class="font-bold text-teal-300">C++</h2>
                </div>
                <img src="{{ asset('images/cpp.png') }}" alt="C++ Logo" class="w-20 h-20 rounded-xl shadow-lg">
            </div>
        </div>

        <!-- 3 (Skill kiri, gambar kanan) -->
        <div class="flex items-center justify-start"
             data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="400">
            <div class="flex items-center w-full max-w-lg gap-6">
                <div class="bg-gray-900 p-6 rounded-2xl shadow-lg w-1/2">
                    <h2 class="font-bold text-teal-300">Laravel</h2>
                </div>
                <img src="{{ asset('images/laravel.png') }}" alt="Laravel Logo" class="w-20 h-20 rounded-xl shadow-lg">
            </div>
        </div>

        <!-- 4 (Skill kanan, gambar kiri) -->
        <div class="flex items-center justify-end"
             data-aos="flip-left" data-aos-duration="1000" data-aos-delay="600">
            <div class="flex items-center w-full max-w-lg gap-6 flex-row-reverse">
                <div class="bg-gray-900 p-6 rounded-2xl shadow-lg w-1/2 text-right">
                    <h2 class="font-bold text-teal-300">HTML</h2>
                </div>
                <img src="{{ asset('images/html.png') }}" alt="HTML Logo" class="w-20 h-20 rounded-xl shadow-lg">
            </div>
        </div>

        <!-- 5 (Skill kiri, gambar kanan) -->
        <div class="flex items-center justify-start"
             data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
            <div class="flex items-center w-full max-w-lg gap-6">
                <div class="bg-gray-900 p-6 rounded-2xl shadow-lg w-1/2">
                    <h2 class="font-bold text-teal-300">JavaScript</h2>
                </div>
                <img src="{{ asset('images/js.png') }}" alt="JavaScript Logo" class="w-20 h-20 rounded-xl shadow-lg">
            </div>
        </div>
    </div>
</section>
