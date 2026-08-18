<?php
$page_title = 'Pemindai Petugas - ITC Attendance System';
require_once __DIR__ . '/includes/auth_check.php';
require_role('admin');

$user = get_logged_user();

// Handle AJAX scan post request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'record_scan') {
    header('Content-Type: application/json');
    $qr_code = trim($_POST['qrCode'] ?? '');
    
    // Parse student ID from QR code string: ITC-ATT-{userId}-{timestamp}
    $parts = explode('-', $qr_code);
    $student_id = $parts[2] ?? '1';

    // Find student name
    $student_name = 'Anggota';
    $users_list = db_get_users();
    foreach ($users_list as $u) {
        if ((string)$u['id'] === (string)$student_id) {
            $student_name = $u['name'];
            break;
        }
    }

    $time_str = date('H:i:s');
    db_add_attendance_log($student_id, $student_name, 'Hadir');
    $_SESSION['attended_today_' . $student_id] = true;

    echo json_encode([
        'success' => true,
        'studentName' => $student_name,
        'time' => $time_str
    ]);
    exit();
}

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

    <div class="flex-1 p-4 md:p-6 overflow-y-auto">
      <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 font-sans text-ink">
        <div>
          <h1 class="text-[24px] font-light mb-6">Pemindai Kehadiran</h1>
          <div class="bg-canvas border border-hairline p-4">
            <!-- Camera Box Container -->
            <div class="relative w-full max-w-sm mx-auto aspect-square overflow-hidden rounded-sm bg-black flex items-center justify-center">
              <video id="videoFeed" playsinline autoplay muted class="absolute inset-0 w-full h-full object-cover"></video>
              <canvas id="hiddenCanvas" class="hidden"></canvas>
              
              <!-- Scanning Line Overlay -->
              <div id="scanOverlay" class="absolute inset-8 md:inset-12 border-2 border-dashed border-semantic-success/50 pointer-events-none animate-pulse"></div>
            </div>
          </div>
        </div>

        <div>
          <h2 class="text-[16px] font-medium mb-4 mt-2">Status Pemindaian</h2>
          
          <div id="statusBox">
            <div class="bg-surface-1 border border-hairline p-6 flex flex-col items-center justify-center text-center mb-6 h-[180px]">
              <i data-lucide="camera" class="w-8 h-8 text-ink-subtle mb-4"></i>
              <p class="text-[14px] text-ink-muted">Mengarahkan kamera ke QR Code...</p>
            </div>
          </div>

          <div class="bg-canvas border border-hairline p-4">
            <h3 class="text-[14px] font-medium border-b border-hairline pb-2 mb-4">Aktivitas Terbaru</h3>
            <div id="recentActivityList" class="space-y-3">
              <?php 
                $recent_scanner_logs = db_get_attendance_logs(5);
                foreach ($recent_scanner_logs as $log): 
              ?>
                <div class="flex justify-between items-center text-[12px]">
                  <span class="font-medium text-ink"><?php echo htmlspecialchars($log['studentName']); ?></span>
                  <span class="text-ink-muted"><?php echo htmlspecialchars($log['time']); ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
  let video = document.getElementById('videoFeed');
  let canvas = document.getElementById('hiddenCanvas');
  let ctx = canvas.getContext('2d');
  let isPaused = false;
  let scanInterval = null;

  async function startCamera() {
    try {
      let stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment', width: { ideal: 720 }, height: { ideal: 720 } }
      });
      video.srcObject = stream;
      scanInterval = setInterval(captureFrame, 300);
    } catch (err) {
      console.error('Kamera gagal diakses:', err);
      document.getElementById('statusBox').innerHTML = `
        <div class="bg-semantic-error/10 border border-semantic-error p-6 text-center mb-6">
          <p class="text-[14px] text-semantic-error">Izin kamera ditolak atau tidak tersedia. Harap izinkan akses kamera pada browser Anda.</p>
        </div>
      `;
    }
  }

  function captureFrame() {
    if (isPaused || video.readyState !== video.HAVE_ENOUGH_DATA) return;

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    let imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    let code = jsQR(imageData.data, imageData.width, imageData.height);

    if (code && code.data && code.data.startsWith('ITC-ATT-')) {
      handleSuccessScan(code.data);
    }
  }

  function handleSuccessScan(qrCode) {
    isPaused = true;
    document.getElementById('scanOverlay').classList.add('hidden');

    let formData = new FormData();
    formData.append('action', 'record_scan');
    formData.append('qrCode', qrCode);

    fetch('officer-scanner.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('statusBox').innerHTML = `
          <div class="bg-semantic-success/10 border border-semantic-success p-6 flex flex-col items-center justify-center text-center mb-6">
            <i data-lucide="check-circle" class="w-12 h-12 text-semantic-success mb-4"></i>
            <h3 class="text-[18px] text-ink font-medium">Scan Berhasil</h3>
            <p class="text-[14px] text-ink-muted mt-2">${data.studentName} (${data.time})</p>
          </div>
        `;
        if (typeof lucide !== 'undefined') lucide.createIcons();

        // Update list
        const list = document.getElementById('recentActivityList');
        const newItem = document.createElement('div');
        newItem.className = 'flex justify-between items-center text-[12px]';
        newItem.innerHTML = `<span class="font-medium text-ink">${data.studentName}</span><span class="text-ink-muted">${data.time}</span>`;
        list.insertBefore(newItem, list.firstChild);

        Swal.fire({
          icon: 'success',
          title: 'Verifikasi Absensi Sukses',
          text: `${data.studentName} berhasil diabsen oleh petugas!`,
          confirmButtonColor: '#0f62fe'
        }).then(() => {
          isPaused = false;
          document.getElementById('scanOverlay').classList.remove('hidden');
        });
      }
    })
    .catch(err => {
      console.error(err);
      isPaused = false;
      document.getElementById('scanOverlay').classList.remove('hidden');
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    startCamera();
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
