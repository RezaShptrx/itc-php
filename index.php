<?php
$page_title = 'Beranda - IT Club SMKN 12 Jakarta';
$show_public_footer = true;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="bg-canvas">
  <!-- Hero Section -->
  <section class="pt-[76px] pb-[76px] px-[3%] border-b border-hairline">
    <div class="max-w-full mx-auto flex flex-col md:flex-row items-center gap-12">
      <!-- Left: Text Content -->
      <div class="flex-1">
        <h1 class="text-[22px] text-primary md:text-[46px] font-light leading-[1.17] tracking-tight mb-6">
          Yuk, Wujudkan <br /> Ide Digitalmu!
        </h1>
        <p class="text-[18px] text-ink-muted mb-8 max-w-[700px] leading-[1.5]">
          Halo! Selamat datang di <strong>IT Club SMK Negeri 12 Jakarta</strong> — komunitas seru buat kamu yang pengen belajar coding, desain, sampai robotik bareng temen-temen yang sama-sama semangat di dunia teknologi.
        </p>
        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
          <a href="daftar-ekskul.php" class="bg-primary text-white hover:bg-blue-hover py-[16px] px-[24px] text-[14px] leading-[1.29] tracking-carbon inline-flex items-center justify-center font-sans font-medium transition-colors">
            Gabung Sekarang <i data-lucide="arrow-right" class="ml-2 w-4 h-4"></i>
          </a>
          <a href="login.php" class="bg-transparent text-primary border border-primary hover:bg-primary hover:text-white py-[16px] px-[24px] text-[14px] leading-[1.29] tracking-carbon inline-flex items-center justify-center font-sans font-medium transition-colors">
            Presensi Anggota
          </a>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="flex-1 w-full">
        <img
          loading="lazy"
          src="assets/abstrak-image.webp"
          alt="IT Club Hero"
          class="w-full h-auto rounded-2xl object-cover"
        />
      </div>
    </div>
  </section>

  <!-- Portfolio Section Banner -->
  <section class="py-8 md:py-[48px] px-[3%]">
    <div class="max-w-full mx-auto bg-[#E8E0FF] flex flex-col md:flex-row items-center overflow-hidden">
      <div class="hidden lg:block w-[260px] border-r border-[#3B69FF]/20 bg-white/30 p-8 self-stretch">
        <div class="space-y-4">
          <div class="h-2 w-20 bg-[#3B69FF]/20 rounded"></div>
          <div class="h-2 w-32 bg-[#3B69FF]/40 rounded"></div>
          <div class="h-2 w-24 bg-[#3B69FF]/20 rounded"></div>
        </div>
      </div>

      <div class="flex-1 p-6 md:p-8 text-center md:text-left">
        <h2 class="text-base md:text-xl lg:text-xl font-bold text-black leading-tight mb-3">
          Eksplorasi Pencapaian dan Inovasi Digital Siswa RPL & ITCLUB
        </h2>
        <p class="text-sm md:text-base text-gray-800 leading-relaxed">
          Lihat portofolio proyek dan deretan prestasi yang telah diraih oleh siswa kami di tingkat regional maupun nasional.
        </p>
      </div>

      <div class="p-4 md:p-6 w-full md:w-auto flex justify-center">
        <a href="#programs" class="w-full md:w-auto bg-transparent border border-[#3B69FF] text-[#3B69FF] hover:bg-[#3B69FF] hover:text-white transition-all group flex items-center justify-center gap-3 px-6 py-3 md:px-8 md:py-2 text-base md:text-lg font-medium">
          Lihat Portofolio
          <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Core Programs Section -->
  <section id="programs" class="py-12 px-[5%]">
    <div class="max-w-full mx-auto">
      <div class="mb-12">
        <h2 class="text-[32px] font-light mb-2">Kita Fokus di Sini</h2>
        <p class="text-ink-muted">
          Program-program ini dirancang biar kamu punya portofolio keren sebelum lulus.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="relative bg-canvas border border-hairline p-[24px] transition-all hover:bg-surface-1 group cursor-pointer">
          <!-- Animated Border Spans -->
          <span class="absolute top-[-1px] left-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute top-[-1px] right-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[200ms] group-hover:h-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] right-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear delay-[400ms] group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] left-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[600ms] group-hover:h-[calc(100%+2px)]"></span>
          
          <div class="relative z-10">
            <img loading="lazy" src="assets/illustrations/webImage.webp" alt="Web Dev" class="w-[80px] aspect-square object-cover mb-2" />
            <h3 class="text-[20px] lg:text-[24px] mb-4 font-medium">Web Development</h3>
            <p class="text-[14px] text-ink-muted leading-[1.5]">
              Dari HTML, CSS, sampai JavaScript dan framework kekinian. Kita bikin website beneran, bukan cuma tugas sekolah.
            </p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="relative bg-canvas border border-hairline p-[24px] transition-all hover:bg-surface-1 group cursor-pointer">
          <span class="absolute top-[-1px] left-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute top-[-1px] right-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[200ms] group-hover:h-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] right-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear delay-[400ms] group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] left-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[600ms] group-hover:h-[calc(100%+2px)]"></span>
          
          <div class="relative z-10">
            <img loading="lazy" src="assets/illustrations/designImage.webp" alt="UI UX" class="w-[80px] aspect-square object-cover mb-2" />
            <h3 class="text-[20px] lg:text-[24px] mb-4 font-medium">UI/UX Design</h3>
            <p class="text-[14px] text-ink-muted leading-[1.5]">
              Belajar desain pakai Figma dan Canva. Bikin tampilan aplikasi yang nggak cuma bagus, tapi juga enak dipakai.
            </p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="relative bg-canvas border border-hairline p-[24px] transition-all hover:bg-surface-1 group cursor-pointer">
          <span class="absolute top-[-1px] left-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute top-[-1px] right-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[200ms] group-hover:h-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] right-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear delay-[400ms] group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] left-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[600ms] group-hover:h-[calc(100%+2px)]"></span>
          
          <div class="relative z-10">
            <img loading="lazy" src="assets/illustrations/roboticImage.webp" alt="Robotik" class="w-[80px] aspect-square object-cover mb-2" />
            <h3 class="text-[20px] lg:text-[24px] mb-4 font-medium">Robotik</h3>
            <p class="text-[14px] text-ink-muted leading-[1.5]">
              Penasaran sama Arduino dan sistem otomatis? Di sini kita rakit dan program robot bareng — seru banget, serius!
            </p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="relative bg-canvas border border-hairline p-[24px] transition-all hover:bg-surface-1 group cursor-pointer">
          <span class="absolute top-[-1px] left-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute top-[-1px] right-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[200ms] group-hover:h-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] right-[-1px] h-[2px] w-0 bg-primary transition-all duration-[200ms] ease-linear delay-[400ms] group-hover:w-[calc(100%+2px)]"></span>
          <span class="absolute bottom-[-1px] left-[-1px] w-[2px] h-0 bg-primary transition-all duration-[200ms] ease-linear delay-[600ms] group-hover:h-[calc(100%+2px)]"></span>
          
          <div class="relative z-10">
            <img loading="lazy" src="assets/illustrations/portfolioImage.webp" alt="Portfolio" class="w-[80px] aspect-square object-cover mb-2" />
            <h3 class="text-[20px] lg:text-[24px] mb-4 font-medium">Project Portofolio</h3>
            <p class="text-[14px] text-ink-muted leading-[1.5]">
              Ngerjain proyek nyata yang bisa masuk CV. Pas lulus nanti, kamu udah punya sesuatu buat dipamerin ke HRD.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Requirement / Info Section -->
  <section class="relative py-24 px-[5%] overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img loading="lazy" src="assets/blue-ilustration.webp" alt="Background" class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-white/20"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center mb-16">
        <div>
          <h2 class="text-[52px] md:text-[62px] font-medium mb-6 leading-tight text-ink">
            Emang 
            <span class="relative inline-block px-2">
              <span class="absolute inset-0 bg-canvas -skew-y-2 -z-10 rounded-md"></span>
              <span class="relative z-10">Buat</span>
            </span> <br />
            <span class="relative inline-block px-2 mt-2">
              <span class="absolute inset-0 bg-canvas skew-y-2 -z-10 rounded-md"></span>
              <span class="relative z-10">Siapa</span>
            </span> Aja?
          </h2>
        </div>

        <div class="bg-canvas p-8 md:p-10 border border-white/50 shadow-[0_8px_30px_rgb(0,0,0,0.08)]">
          <div class="flex items-start gap-5">
            <div class="p-3 bg-gray-900 shrink-0 shadow-lg mt-1">
              <i data-lucide="graduation-cap" class="w-8 h-8 text-white"></i>
            </div>
            <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
              <strong class="text-gray-900 font-bold">Utamanya sih buat anak RPL,</strong> tapi kalau kamu dari jurusan lain (BR, MP, AKL) dan pengen belajar IT, pintu kita selalu terbuka!
            </p>
          </div>
        </div>
      </div>

      <!-- Articles Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Article 1 -->
        <div class="group cursor-pointer flex flex-col bg-canvas border border-white/50 p-4 transition-all duration-300 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] hover:bg-surface-1 border-hairline hover:border-primary">
          <div class="aspect-[16/9] overflow-hidden mb-6 bg-gray-100">
            <img loading="lazy" src="assets/articles/rplStudentIllustration.webp" alt="Anak RPL" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
          </div>
          <div class="px-3 pb-4 flex flex-col flex-1">
            <h3 class="text-2xl font-bold leading-snug mb-3 text-gray-900 group-hover:text-primary transition-colors">
              Anak RPL? Ini Tempatmu!
            </h3>
            <p class="text-gray-600 text-base leading-relaxed">
              Kamu udah belajar coding di kelas, sekarang saatnya bikin sesuatu yang bisa dipamerin. Di sini kita fokus bikin portofolio nyata — mulai dari website sampai aplikasi mobile.
            </p>
          </div>
        </div>

        <!-- Article 2 -->
        <div class="group cursor-pointer flex flex-col bg-canvas border border-white/50 p-4 transition-all duration-300 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] hover:bg-surface-1 border-hairline hover:border-primary">
          <div class="aspect-[16/9] overflow-hidden mb-6 bg-gray-100">
            <img loading="lazy" src="assets/articles/nonRplStudentIllustration.webp" alt="Non RPL" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
          </div>
          <div class="px-3 pb-4 flex flex-col flex-1">
            <h3 class="text-2xl font-bold leading-snug mb-3 text-gray-900 group-hover:text-primary transition-colors">
              Bukan RPL tapi Pengen Masuk? Gas!
            </h3>
            <p class="text-gray-600 text-base leading-relaxed">
              Dari jurusan MP, AKL, atau BR? Gapapa! IT Club bukan eksklusif buat RPL aja. Kalau kamu penasaran sama dunia desain atau digital, yuk langsung gabung.
            </p>
          </div>
        </div>

        <!-- Article 3 -->
        <div class="group cursor-pointer flex flex-col bg-canvas border border-white/50 p-4 transition-all duration-300 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] hover:bg-surface-1 border-hairline hover:border-primary">
          <div class="aspect-[16/9] overflow-hidden mb-6 bg-gray-100">
            <img loading="lazy" src="assets/articles/mentorIllustration.webp" alt="Senior & Mentors" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
          </div>
          <div class="px-3 pb-4 flex flex-col flex-1">
            <h3 class="text-2xl font-bold leading-snug mb-3 text-gray-900 group-hover:text-primary transition-colors">
              Belajar Bareng Senior & Kakel
            </h3>
            <p class="text-gray-600 text-base leading-relaxed">
              Nggak belajar sendirian! Kamu bakal dibimbing bareng kakak kelas dan alumni yang siap bantu dari dasar sampai bisa bikin project sendiri.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <section class="bg-primary text-white py-[96px] px-[3%]">
    <div class="max-w-full mx-auto flex flex-col md:flex-row items-center justify-between">
      <div class="mb-8 md:mb-0">
        <h2 class="text-[32px] md:text-[42px] font-light mb-4">
          Siap Mulai Perjalanan Digitalmu?
        </h2>
        <p class="text-[18px] text-white/80">
          Langkah pertama itu yang paling susah — tapi kita bakal bantu kamu dari awal!
        </p>
      </div>
      <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
        <a href="daftar-ekskul.php" class="bg-white text-primary hover:bg-surface-1 py-[12px] px-[24px] font-medium text-[14px] transition-colors inline-block text-center">
          Daftar Akun Baru
        </a>
      </div>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
