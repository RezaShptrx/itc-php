<nav class="h-[48px] bg-canvas border-b border-hairline flex items-center px-[5%] justify-between sticky top-0 z-50">
  <div class="flex items-center space-x-8">
    <a href="index.php" class="text-ink font-semibold text-[14px]">
      ITC System
    </a>
    <div class="hidden md:flex items-center space-x-6">
      <a href="index.php" class="text-[14px] text-ink hover:text-primary transition-colors">
        Beranda
      </a>
      <a href="index.php#programs" class="text-[14px] text-ink hover:text-primary transition-colors">
        Kegiatan
      </a>
    </div>
  </div>
  <div class="flex items-center space-x-4">
    <?php if (is_logged_in()): ?>
      <?php $logged_user = get_logged_user(); ?>
      <span class="text-[14px] text-ink-muted hidden sm:inline">Halo, <strong class="text-ink"><?php echo htmlspecialchars($logged_user['name']); ?></strong></span>
      <a href="dashboard.php" class="bg-primary text-white text-[14px] py-[8px] px-[16px] hover:bg-blue-hover transition-colors">
        Dasbor
      </a>
      <a href="logout.php" class="text-[14px] text-ink-muted hover:text-semantic-error transition-colors">
        Keluar
      </a>
    <?php else: ?>
      <a href="login.php" class="text-[14px] text-primary hover:underline font-medium">
        Masuk
      </a>
      <a href="register.php" class="bg-primary text-white text-[14px] py-[8px] px-[16px] hover:bg-blue-hover transition-colors">
        Daftar
      </a>
    <?php endif; ?>
  </div>
</nav>
