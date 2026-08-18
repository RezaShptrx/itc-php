  <?php if (isset($show_public_footer) && $show_public_footer === true): ?>
    <!-- Global Public Footer -->
    <footer class="bg-inverse-canvas text-inverse-ink-muted py-[64px] px-[5%] mt-auto">
      <div class="max-w-[1056px] mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <h4 class="text-inverse-ink font-semibold mb-4 text-[14px]">ITC</h4>
          <p class="text-[12px]">Sistem manajemen presensi dan keanggotaan Information Technology Club SMKN 12 Jakarta.</p>
        </div>
        <div>
          <h4 class="text-inverse-ink font-semibold mb-4 text-[14px]">Tautan</h4>
          <ul class="space-y-2 text-[12px]">
            <li><a href="index.php" class="hover:text-white transition-colors">Beranda</a></li>
            <li><a href="login.php" class="hover:text-white transition-colors">Masuk</a></li>
            <li><a href="daftar-ekskul.php" class="hover:text-white transition-colors">Daftar Ekskul</a></li>
          </ul>
        </div>
      </div>
    </footer>
  <?php endif; ?>

  <script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  </script>
</body>
</html>
