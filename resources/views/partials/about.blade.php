{{-- lottiefiles --}}
<script
    src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js"
    type="module"
></script>

<!-- Konten utama: Foto + Animasi Welcome + Paragraf -->
<div class="flex flex-col md:flex-row items-center md:space-x-8 text-center md:text-left mt-10">

    <!-- Foto -->
    <div class="relative flex-shrink-0 mb-6 md:mb-0"
         data-aos="fade-right" data-aos-duration="1200">
        <img src="{{ asset('images/miim.png') }}" alt="Profile"
            class="relative z-10 rounded-2xl shadow-lg w-64 h-64 object-cover">
    </div>

    <!-- Animasi Welcome -->
    <div class="flex-shrink-0 mb-6 md:mb-0"
         data-aos="zoom-in" data-aos-delay="200" data-aos-duration="1200">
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
    <div class="bg-gray-900 p-6 rounded-2xl shadow-lg text-center md:text-left"
         data-aos="fade-left" data-aos-delay="400" data-aos-duration="1300">
        <!-- Nama dengan animasi ngetik -->
        <h1 id="typingName" class="text-5xl font-bold mb-4 text-teal-400"></h1>

        <!-- Deskripsi -->
        <p class="text-lg text-gray-300 leading-relaxed">
            Halo 👋, saya seorang
            <span id="typingJob" class="font-semibold text-teal-300"></span>
            yang suka membuat website interaktif, modern, dan profesional.
            Dengan <span class="font-semibold">Laravel</span> & <span class="font-semibold">Bootstrap</span>,
            saya bisa membangun web sesuai kebutuhan perusahaan maupun personal. 🚀
        </p>
    </div>
</div>

<!-- Bagian Visi & Misi -->
<div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">

    <!-- Visi -->
    <div class="p-8 rounded-2xl shadow-lg bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 border border-gray-700"
         data-aos="flip-left" data-aos-duration="1300" data-aos-delay="600">
        <h2 class="text-3xl font-bold mb-4 text-teal-400">Visi</h2>
        <p class="text-lg text-gray-300 leading-relaxed">
            Menjadi web developer yang tidak hanya membangun website,
            tetapi juga membangun citra, kualitas,
            dan solusi nyata yang mampu menjawab kebutuhan klien secara
            tepat, kreatif, dan berkelanjutan.
        </p>
    </div>

    <!-- Misi -->
    <div class="p-8 rounded-2xl shadow-lg bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 border border-gray-700"
         data-aos="fade-up" data-aos-duration="1300" data-aos-delay="800">
        <h2 class="text-3xl font-bold mb-4 text-teal-400">Misi</h2>
        <ul class="space-y-3 text-lg text-gray-300 leading-relaxed list-disc list-inside">
            <li>Mengutamakan kualitas & kepuasan klien dalam setiap proyek dengan hasil yang rapi, profesional, dan tepat sasaran.</li>
            <li>Mencari akar masalah dan menghadirkan solusi kreatif yang benar-benar efektif, bukan sekadar tempelan.</li>
            <li>Membawa sentuhan inovasi di setiap karya, sehingga website bukan hanya berfungsi, tapi juga punya nilai lebih secara estetika dan performa.</li>
            <li>Membangun hubungan jangka panjang dengan klien berdasarkan kepercayaan, komunikasi yang jujur, dan hasil kerja yang konsisten.</li>
            <li>Terus belajar dan berkembang mengikuti tren teknologi agar setiap solusi selalu up-to-date dan relevan.</li>
        </ul>
    </div>
</div>

<!-- Script animasi ngetik looping -->
<script>
    const nameText = "Ahmad Miza Zaki";
    const jobText = "web developer";

    let i = 0, j = 0;
    let typingNameEl = document.getElementById("typingName");
    let typingJobEl = document.getElementById("typingJob");

    function typeName() {
        if (i < nameText.length) {
            typingNameEl.innerHTML += nameText.charAt(i);
            i++;
            setTimeout(typeName, 100);
        } else {
            setTimeout(eraseName, 1500); // tunggu sebentar lalu hapus
        }
    }

    function eraseName() {
        if (i > 0) {
            typingNameEl.innerHTML = nameText.substring(0, i - 1);
            i--;
            setTimeout(eraseName, 50);
        } else {
            setTimeout(typeName, 500); // ulang lagi
        }
    }

    function typeJob() {
        if (j < jobText.length) {
            typingJobEl.innerHTML += jobText.charAt(j);
            j++;
            setTimeout(typeJob, 100);
        } else {
            setTimeout(eraseJob, 1500);
        }
    }

    function eraseJob() {
        if (j > 0) {
            typingJobEl.innerHTML = jobText.substring(0, j - 1);
            j--;
            setTimeout(eraseJob, 50);
        } else {
            setTimeout(typeJob, 500);
        }
    }

    // Jalankan dua animasi
    typeName();
    typeJob();
</script>
