<?php
$current_page = basename($_SERVER['PHP_SELF']);
$logged_user = get_logged_user();
?>

<!-- Mobile Backdrop Overlay -->
<div 
  id="sidebarBackdrop" 
  class="fixed inset-0 bg-black/50 z-40 md:hidden hidden transition-opacity"
  onclick="closeSidebar()"
></div>

<!-- Main Sidebar -->
<aside 
  id="mainSidebar"
  class="
    fixed inset-y-0 left-0 z-50 w-[256px] bg-canvas border-r border-hairline flex flex-col
    transform -translate-x-full transition-transform duration-300 ease-in-out
    md:relative md:translate-x-0
  "
>
  <div class="h-[48px] border-b border-hairline flex items-center justify-between px-6">
    <span class="font-semibold text-[14px]">ITC System</span>
    <button onclick="closeSidebar()" class="md:hidden text-ink hover:text-semantic-error">
      <i data-lucide="x" class="w-4 h-4"></i>
    </button>
  </div>
  
  <nav class="flex-1 py-4 overflow-y-auto">
    <ul class="space-y-1">
      <li>
        <a 
          href="dashboard.php" 
          onclick="closeSidebar()" 
          class="flex items-center px-6 py-3 text-[14px] <?php echo $current_page === 'dashboard.php' ? 'bg-surface-1 text-primary border-l-4 border-primary font-medium' : 'text-ink hover:bg-surface-1 hover:text-primary border-l-4 border-transparent'; ?> transition-colors"
        >
          <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3"></i> Dasbor
        </a>
      </li>
      <li>
        <a 
          href="profile.php" 
          onclick="closeSidebar()" 
          class="flex items-center px-6 py-3 text-[14px] <?php echo $current_page === 'profile.php' ? 'bg-surface-1 text-primary border-l-4 border-primary font-medium' : 'text-ink hover:bg-surface-1 hover:text-primary border-l-4 border-transparent'; ?> transition-colors"
        >
          <i data-lucide="user" class="w-4 h-4 mr-3"></i> Profil
        </a>
      </li>

      <?php if ($logged_user && $logged_user['role'] === 'member'): ?>
        <li>
          <a 
            href="qr-attendance.php" 
            onclick="closeSidebar()" 
            class="flex items-center px-6 py-3 text-[14px] <?php echo $current_page === 'qr-attendance.php' ? 'bg-surface-1 text-primary border-l-4 border-primary font-medium' : 'text-ink hover:bg-surface-1 hover:text-primary border-l-4 border-transparent'; ?> transition-colors"
          >
            <i data-lucide="qr-code" class="w-4 h-4 mr-3"></i> QR Absensi
          </a>
        </li>
      <?php endif; ?>

      <?php if ($logged_user && $logged_user['role'] === 'admin'): ?>
        <li>
          <a 
            href="officer-scanner.php" 
            onclick="closeSidebar()" 
            class="flex items-center px-6 py-3 text-[14px] <?php echo $current_page === 'officer-scanner.php' ? 'bg-surface-1 text-primary border-l-4 border-primary font-medium' : 'text-ink hover:bg-surface-1 hover:text-primary border-l-4 border-transparent'; ?> transition-colors"
          >
            <i data-lucide="qr-code" class="w-4 h-4 mr-3"></i> Pemindai Petugas
          </a>
        </li>
        <li>
          <a 
            href="admin-members.php" 
            onclick="closeSidebar()" 
            class="flex items-center px-6 py-3 text-[14px] <?php echo $current_page === 'admin-members.php' ? 'bg-surface-1 text-primary border-l-4 border-primary font-medium' : 'text-ink hover:bg-surface-1 hover:text-primary border-l-4 border-transparent'; ?> transition-colors"
          >
            <i data-lucide="users" class="w-4 h-4 mr-3"></i> Daftar Anggota
          </a>
        </li>
        <li>
          <a 
            href="admin-dashboard.php" 
            onclick="closeSidebar()" 
            class="flex items-center px-6 py-3 text-[14px] <?php echo $current_page === 'admin-dashboard.php' ? 'bg-surface-1 text-primary border-l-4 border-primary font-medium' : 'text-ink hover:bg-surface-1 hover:text-primary border-l-4 border-transparent'; ?> transition-colors"
          >
            <i data-lucide="settings" class="w-4 h-4 mr-3"></i> Admin Dasbor
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="p-4 border-t border-hairline bg-canvas">
    <a 
      href="logout.php"
      class="flex items-center w-full px-2 py-2 text-[14px] text-ink hover:text-semantic-error transition-colors"
    >
      <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Keluar
    </a>
  </div>
</aside>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (sidebar.classList.contains('-translate-x-full')) {
      sidebar.classList.remove('-translate-x-full');
      sidebar.classList.add('translate-x-0');
      backdrop.classList.remove('hidden');
    } else {
      closeSidebar();
    }
  }

  function closeSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (sidebar) {
      sidebar.classList.remove('translate-x-0');
      sidebar.classList.add('-translate-x-full');
    }
    if (backdrop) {
      backdrop.classList.add('hidden');
    }
  }
</script>
