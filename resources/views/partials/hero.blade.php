<section id="home" class="min-h-[calc(100vh-4rem)] flex items-center justify-center relative overflow-hidden px-4 sm:px-6 py-12 bg-[#0B0F19]">
    <div class="absolute top-1/4 left-1/4 w-[250px] md:w-[500px] h-[250px] md:h-[500px] bg-indigo-600/10 rounded-full blur-[80px] md:blur-[130px]"></div>
    <div class="absolute bottom-1/4 right-1/4 w-[200px] md:w-[400px] h-[200px] md:h-[400px] bg-emerald-500/5 rounded-full blur-[70px] md:blur-[110px]"></div>

    <div class="max-w-6xl w-full mx-auto relative z-10">
        <div class="flex flex-col-reverse md:grid md:grid-cols-12 gap-10 md:gap-16 items-center">

            <div class="md:col-span-7 text-center md:text-left pt-6 md:pt-0">
                <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-indigo-400 mb-2.5 block">HALO, SAYA</span>

                <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold text-white tracking-tight leading-tight mb-4">
                    Muhammad<br class="hidden md:block"> Haikal
                </h1>

                <div class="mb-7 flex justify-center md:justify-start">
                    <span class="text-xs md:text-sm font-semibold text-indigo-300 px-3.5 py-1.5 bg-white/5 border border-white/10 rounded-md">
                        Seorang Pro Player
                    </span>
                </div>

                <p class="text-slate-400 max-w-lg mx-auto md:mx-0 mb-9 text-xs sm:text-sm md:text-base leading-relaxed">
                    Saya membantu menjadi Player game Free-Fire dan membantu tim memenangkan juara.
                </p>

                <div class="flex items-center justify-center md:justify-start gap-4 text-xs sm:text-sm">
                    <a href="#pengalaman" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-3.5 rounded-full transition-all shadow-lg shadow-indigo-600/20 active:scale-95">
                        Lihat Pengalaman ↗
                    </a>
                    <a href="#contact" class="bg-transparent hover:bg-white/5 text-white font-medium px-6 py-3.5 rounded-full border border-white/20 transition-all active:scale-95">
                        Kontak Saya
                    </a>
                </div>
            </div>


            <div class="md:col-span-5 flex justify-center md:justify-end">
                <div class="relative w-64 sm:w-72 md:w-80 aspect-[3/4] rounded-2xl p-3 bg-gradient-to-b from-white/15 to-white/5 border border-white/10 backdrop-blur-md shadow-2xl transition-all duration-500 group hover:border-indigo-500/30 hover:shadow-[0_0_40px_rgba(79,70,229,0.25)]">

                    <div class="w-full h-full rounded-xl overflow-hidden relative bg-slate-900 shadow-inner">

                        <img src="{{ asset('images/foto-profil.jpeg') }}" alt="Muhammad Haikal" class="w-full h-full object-cover grayscale-[15%] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-out">

                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0F19] via-[#0B0F19]/20 to-transparent pointer-events-none"></div>

                        <div class="absolute bottom-4 left-4 right-4 text-left pointer-events-none">
                            <h3 class="text-base font-bold text-white tracking-wide">Muhammad Haikal</h3>
                            <p class="text-[11px] text-slate-400">Pro Player</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
