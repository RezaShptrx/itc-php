<?php
$page_title = 'Dasbor - ITC Attendance System';
require_once __DIR__ . '/includes/auth_check.php';

$user = get_logged_user();
$is_admin = ($user['role'] === 'admin');

// Calculate stats for admin dashboard
$logs = db_get_attendance_logs();
$users_list = db_get_users();
$members_count = 0;
foreach ($users_list as $u) {
    if ($u['role'] === 'member') $members_count++;
}

$today_logs_count = db_get_today_attendance_count();
$weekly_chart_data = db_get_weekly_attendance();

$attendance_rate = $members_count > 0 ? round(($today_logs_count / $members_count) * 100) : 0;

// Member attendance status & history
$user_attended_today = db_has_user_attended_today($user['id']);
$user_history = db_get_user_attendance_history($user['id']);
$sessions_list = db_get_sessions();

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
      <div class="max-w-[1056px] mx-auto space-y-6 font-sans text-ink">
        <h1 class="text-[28px] font-light mb-6">Dasbor</h1>

        <?php if ($is_admin): ?>
          <!-- Admin View -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Stat 1 -->
            <div class="bg-canvas border border-hairline p-6">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-[14px] text-ink-muted">Presensi Hari Ini</h3>
                <i data-lucide="check-circle" class="w-5 h-5 text-semantic-success"></i>
              </div>
              <p class="text-[32px] font-light"><?php echo $today_logs_count; ?> Anggota</p>
            </div>
            
            <!-- Stat 2 -->
            <div class="bg-canvas border border-hairline p-6">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-[14px] text-ink-muted">Total Anggota Terdaftar</h3>
                <i data-lucide="users" class="w-5 h-5 text-primary"></i>
              </div>
              <p class="text-[32px] font-light"><?php echo $members_count; ?> Siswa</p>
            </div>

            <!-- Stat 3 -->
            <div class="bg-canvas border border-hairline p-6">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-[14px] text-ink-muted">Tingkat Kehadiran</h3>
                <i data-lucide="clock" class="w-5 h-5 text-ink-muted"></i>
              </div>
              <p class="text-[32px] font-light"><?php echo $attendance_rate; ?>%</p>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart Section -->
            <div class="lg:col-span-2 bg-canvas border border-hairline p-6">
              <h3 class="text-[16px] font-medium mb-6">Grafik Kehadiran Mingguan</h3>
              <div class="h-[300px] w-full relative">
                <canvas id="attendanceChart"></canvas>
              </div>
            </div>

            <!-- Recent Activity Feed -->
            <div class="bg-canvas border border-hairline p-6 flex flex-col h-[382px]">
              <h3 class="text-[16px] font-medium mb-4">Aktivitas Absensi Terbaru</h3>
              <div class="flex-1 overflow-y-auto space-y-3 pr-2 scrollbar-thin">
                <?php if (!empty($logs)): ?>
                  <?php foreach (array_slice($logs, 0, 7) as $log): ?>
                    <div class="flex justify-between items-center text-[13px] border-b border-hairline pb-2">
                      <div>
                        <span class="font-medium text-ink block"><?php echo htmlspecialchars($log['studentName']); ?></span>
                        <span class="text-[11px] text-ink-muted block">Presensi Sukses</span>
                      </div>
                      <span class="text-ink-muted font-mono"><?php echo htmlspecialchars($log['time']); ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="flex flex-col items-center justify-center h-full text-center py-12">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-ink-subtle mb-2"></i>
                    <p class="text-[12px] text-ink-muted">Belum ada absensi masuk hari ini.</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <script>
            document.addEventListener('DOMContentLoaded', () => {
              const ctx = document.getElementById('attendanceChart').getContext('2d');
              new Chart(ctx, {
                type: 'bar',
                data: {
                  labels: <?php echo json_encode($weekly_chart_data['labels']); ?>,
                  datasets: [{
                    label: 'Kehadiran',
                    data: <?php echo json_encode($weekly_chart_data['data']); ?>,
                    backgroundColor: '#0f62fe',
                    borderRadius: 0,
                    barThickness: 32
                  }]
                },
                options: {
                  responsive: true,
                  maintainAspectRatio: false,
                  plugins: {
                    legend: { display: false },
                    tooltip: {
                      callbacks: {
                        label: function(context) {
                          return context.parsed.y + ' Siswa Hadir';
                        }
                      }
                    }
                  },
                  scales: {
                    x: {
                      grid: { display: false },
                      ticks: { color: '#525252', font: { family: 'IBM Plex Sans', size: 12 } }
                    },
                    y: {
                      beginAtZero: true,
                      grid: { color: '#e0e0e0' },
                      ticks: { 
                        color: '#525252', 
                        font: { family: 'IBM Plex Sans', size: 12 },
                        precision: 0
                      }
                    }
                  }
                }
              });
            });
          </script>

        <?php else: ?>
          <!-- Member View -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
              <!-- QR Attendance Status Card -->
              <div class="p-6 border <?php echo $user_attended_today ? 'bg-[#def8e9] border-[#24a148]' : 'bg-canvas border-hairline'; ?>">
                <div class="flex items-start gap-4">
                  <?php if ($user_attended_today): ?>
                    <div class="p-3 bg-[#24a148] text-white rounded-none shrink-0">
                      <i data-lucide="check" class="w-6 h-6"></i>
                    </div>
                  <?php else: ?>
                    <div class="p-3 bg-[#f4f4f4] border border-hairline text-ink shrink-0">
                      <i data-lucide="qr-code" class="w-6 h-6"></i>
                    </div>
                  <?php endif; ?>

                  <div class="flex-1">
                    <h3 class="text-[18px] font-semibold mb-1">
                      <?php echo $user_attended_today ? 'Presensi Anda Terdaftar' : 'Presensi via QR Code'; ?>
                    </h3>
                    <p class="text-[14px] text-ink-muted leading-relaxed">
                      <?php if ($user_attended_today): ?>
                        Anda telah tercatat hadir hari ini. Terima kasih atas kehadiran Anda!
                      <?php else: ?>
                        Anda belum tercatat hadir hari ini. Silakan buka tab <strong>"QR Absensi"</strong> di sidebar dan tunjukkan QR Code Anda kepada petugas untuk melakukan presensi.
                      <?php endif; ?>
                    </p>
                  </div>
                </div>
              </div>

              <!-- History Table -->
              <div class="bg-canvas border border-hairline p-6">
                <h3 class="text-[16px] font-semibold mb-4">Riwayat Kehadiran Anda</h3>
                <div class="overflow-x-auto">
                  <table class="w-full text-left border-collapse text-[14px]">
                    <thead>
                      <tr class="border-b border-hairline text-ink-muted">
                        <th class="py-2.5 font-medium">Tanggal</th>
                        <th class="py-2.5 font-medium">Waktu</th>
                        <th class="py-2.5 font-medium">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (!empty($user_history)): ?>
                        <?php foreach ($user_history as $hist): ?>
                          <?php
                            $hist_time = !empty($hist['attended_at']) ? strtotime($hist['attended_at']) : time();
                            $days_id = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                            $months_id = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            $day_name = $days_id[date('l', $hist_time)] ?? date('l', $hist_time);
                            $month_name = $months_id[(int)date('n', $hist_time)] ?? date('F', $hist_time);
                            $formatted_date = $day_name . ', ' . date('j', $hist_time) . ' ' . $month_name . ' ' . date('Y', $hist_time);
                            $formatted_clock = date('H:i:s', $hist_time);
                            $is_hadir = in_array($hist['status'], ['Hadir', 'Terlambat']);
                          ?>
                          <tr class="border-b border-hairline hover:bg-surface-1">
                            <td class="py-3"><?php echo htmlspecialchars($formatted_date); ?></td>
                            <td class="py-3 font-mono"><?php echo htmlspecialchars($formatted_clock); ?></td>
                            <td class="py-3">
                              <span class="inline-block <?php echo $is_hadir ? 'bg-semantic-success/15 text-semantic-success' : 'bg-surface-2 text-ink-muted'; ?> text-[12px] px-2 py-0.5 font-medium">
                                <?php echo htmlspecialchars($hist['status']); ?>
                              </span>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="3" class="py-6 text-center text-ink-muted text-[13px]">
                            Belum ada riwayat kehadiran tercatat.
                          </td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
              <div class="bg-canvas border border-hairline p-6">
                <h3 class="text-[16px] font-semibold mb-4">Jadwal IT Club</h3>
                <div class="space-y-4">
                  <?php if (!empty($sessions_list)): ?>
                    <?php foreach (array_slice($sessions_list, 0, 5) as $sesi): ?>
                      <?php
                        $sesi_date = $sesi['date'];
                        $sesi_time = strtotime($sesi_date);
                        $today_str = date('Y-m-d');
                        $is_today = ($sesi_date === $today_str);
                        
                        $days_id = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                        $months_id = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $day_name = $days_id[date('l', $sesi_time)] ?? date('l', $sesi_time);
                        $month_name = $months_id[(int)date('n', $sesi_time)] ?? date('F', $sesi_time);
                        $date_display = $is_today ? 'Hari ini (' . date('j', $sesi_time) . ' ' . $month_name . ')' : $day_name . ', ' . date('j', $sesi_time) . ' ' . $month_name . ' ' . date('Y', $sesi_time);
                      ?>
                      <div class="border-l-2 <?php echo ($is_today && $sesi['status'] === 'active') ? 'border-primary' : 'border-hairline'; ?> pl-4 py-1">
                        <h4 class="text-[14px] font-medium text-ink"><?php echo htmlspecialchars($sesi['name']); ?></h4>
                        <p class="text-[12px] text-ink-muted mt-0.5"><?php echo htmlspecialchars($date_display); ?></p>
                        <?php if ($is_today && $sesi['status'] === 'active'): ?>
                          <span class="inline-block mt-2 bg-primary/10 text-primary text-[11px] px-2 py-0.5 font-medium">
                            Sedang Berlangsung
                          </span>
                        <?php elseif ($sesi['status'] === 'completed'): ?>
                          <span class="inline-block mt-2 bg-surface-2 text-ink-muted text-[11px] px-2 py-0.5 font-medium">
                            Selesai
                          </span>
                        <?php else: ?>
                          <span class="inline-block mt-2 bg-surface-2 text-ink-muted text-[11px] px-2 py-0.5 font-medium">
                            Akan Datang
                          </span>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <p class="text-[13px] text-ink-muted py-2">Belum ada jadwal pertemuan yang dibuat.</p>
                  <?php endif; ?>
                </div>
              </div>

              <div class="bg-canvas border border-hairline p-6 text-[13px] text-ink-muted leading-relaxed">
                <h4 class="font-semibold text-ink mb-2">Panduan Absensi</h4>
                <p class="mb-2">1. Buka menu <strong>"QR Absensi"</strong> di sidebar navigasi.</p>
                <p class="mb-2">2. QR Code unik Anda akan tampil secara otomatis di layar.</p>
                <p>3. Tunjukkan QR Code tersebut kepada petugas piket untuk dipindai dan mencatat kehadiran Anda.</p>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
