<?php
$page_title = 'QR Absensi Anda - ITC Attendance System';
require_once __DIR__ . '/includes/auth_check.php';

$user = get_logged_user();

require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen flex bg-surface-1">
  <!-- Sidebar Include -->
  <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

  <!-- Main Content -->
  <main class="flex-1 flex flex-col min-w-0">
    <header class="h-[48px] bg-canvas border-b border-hairline flex items-center px-4 md:px-6 justify-between md:justify-end">
      <div class="md:hidden flex items-center gap-3">
        <button onclick="toggleSidebar()" class="text-ink hover:text-primary transition-colors">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <span class="font-semibold text-[14px]">ITC System</span>
      </div>
      <div class="flex items-center text-[14px]">
        <span class="text-ink-muted mr-2">Halo,</span>
        <span class="font-medium text-ink"><?php echo htmlspecialchars($user['name']); ?></span>
      </div>
    </header>

    <div class="flex-1 p-4 md:p-6 overflow-y-auto flex items-center justify-center min-h-[calc(100vh-48px)]">
      <div class="bg-canvas border border-hairline p-8 max-w-sm w-full text-center font-sans text-ink">
        <h2 class="text-[20px] font-medium mb-2">QR Absensi Anda</h2>
        <p class="text-[14px] text-ink-muted mb-8 leading-[1.5]">
          Tunjukkan QR Code ini kepada petugas atau arahkan ke alat pemindai.
        </p>

        <div class="bg-white p-4 inline-block border border-hairline mb-6">
          <div id="qrcode" class="w-[200px] h-[200px] flex items-center justify-center"></div>
        </div>

        <div class="flex items-center justify-center text-[14px] text-ink-muted mb-6">
          <i id="refreshIcon" data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
          <span>Diperbarui dalam <strong id="timerText">30</strong> detik</span>
        </div>

        <button 
          type="button" 
          onclick="generateQR()" 
          class="w-full bg-ink text-white hover:bg-[#4d4d4d] py-[12px] px-[16px] text-[14px] font-normal tracking-[0.16px] transition-colors cursor-pointer"
        >
          Perbarui Sekarang
        </button>
      </div>
    </div>
  </main>
</div>

<script>
  const userId = '<?php echo $user['id']; ?>';
  let qrcodeObj = null;
  let timeLeft = 30;
  let timerInterval = null;

  function generateQR() {
    const timestamp = new Date().getTime();
    const qrValue = `ITC-ATT-${userId}-${timestamp}`;

    const container = document.getElementById('qrcode');
    container.innerHTML = '';
    qrcodeObj = new QRCode(container, {
      text: qrValue,
      width: 200,
      height: 200,
      colorDark : "#000000",
      colorLight : "#ffffff",
      correctLevel : QRCode.CorrectLevel.H
    });

    timeLeft = 30;
    updateTimerText();
  }

  function updateTimerText() {
    document.getElementById('timerText').innerText = timeLeft;
  }

  document.addEventListener('DOMContentLoaded', () => {
    generateQR();

    timerInterval = setInterval(() => {
      timeLeft--;
      if (timeLeft <= 0) {
        generateQR();
      } else {
        updateTimerText();
        const icon = document.getElementById('refreshIcon');
        if (timeLeft < 5) {
          icon.classList.add('text-semantic-error', 'animate-spin');
        } else {
          icon.classList.remove('text-semantic-error', 'animate-spin');
        }
      }
    }, 1000);
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
