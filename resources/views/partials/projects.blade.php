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


{{-- <!-- Container khusus Download CV -->
<div class="w-full flex justify-center mt-10">
   <a href="{{ asset('cv/cv.pdf') }}" download="cv.pdf"
      class="flex items-center gap-3 bg-[#111827] text-white px-6 py-3 rounded-2xl shadow-lg hover:scale-105 hover:bg-[#1f2937] transition">

      <!-- Logo -->
      <img src="{{ asset('images/loggg3.png') }}"
           alt="CV Logo"
           class="h-8 w-auto rounded-md">

      <!-- Teks -->
      <span class="text-lg font-semibold">📄 Download CV</span>
   </a>
</div> --}}


