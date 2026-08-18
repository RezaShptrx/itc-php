<?php
$page_title = 'Pendaftaran IT Club SMKN 12 Jakarta';
require_once __DIR__ . '/config.php';

$error_message = '';
$form_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $class_name = trim($_POST['className'] ?? '');
    $division = trim($_POST['division'] ?? '');
    $reason_join = trim($_POST['reasonJoin'] ?? '');
    $division_reason = trim($_POST['divisionReason'] ?? '');

    if (empty($full_name) || empty($email) || empty($class_name) || empty($division) || empty($reason_join) || empty($division_reason)) {
        $error_message = 'Harap lengkapi seluruh field yang disediakan.';
    } else {
        db_add_registration($full_name, $email, $class_name, $division, $reason_join, $division_reason);
        $form_success = true;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen bg-surface-1 flex flex-col justify-center items-center py-12 px-4">
  <div class="w-full max-w-lg bg-canvas border border-hairline p-8">
    <div class="mb-6 text-center">
      <a href="index.php" class="inline-block text-ink font-semibold text-[20px]">ITC System</a>
    </div>

    <div class="font-sans text-ink">
      <h2 class="text-[32px] font-light leading-[1.20] tracking-normal mb-2 text-ink">
        Pendaftaran IT Club
      </h2>
      <p class="text-[14px] leading-[1.50] tracking-[0.16px] text-ink-muted mb-8">
        Lengkapi formulir pendaftaran ekskul IT Club SMKN 12 Jakarta sebelum membuat akun login.
      </p>

      <form method="POST" action="daftar-ekskul.php" class="space-y-[24px]">
        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Nama Lengkap</label>
          <input
            type="text"
            name="fullName"
            required
            value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>"
            placeholder="Masukkan nama lengkap"
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
          />
        </div>

        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Alamat Email (Digunakan untuk login nanti)</label>
          <input
            type="email"
            name="email"
            required
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            placeholder="nama@email.com"
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
          />
        </div>

        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Kelas</label>
          <input
            type="text"
            name="className"
            required
            value="<?php echo htmlspecialchars($_POST['className'] ?? ''); ?>"
            placeholder="Contoh: XI RPL 1"
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
          />
        </div>

        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Pilihan Divisi</label>
          <select
            name="division"
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary cursor-pointer"
          >
            <option value="Web Development" <?php echo (($_POST['division'] ?? '') === 'Web Development') ? 'selected' : ''; ?>>Web Development</option>
            <option value="Robotik" <?php echo (($_POST['division'] ?? '') === 'Robotik') ? 'selected' : ''; ?>>Robotik</option>
            <option value="Desain" <?php echo (($_POST['division'] ?? '') === 'Desain') ? 'selected' : ''; ?>>Desain</option>
          </select>
        </div>

        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Alasan Bergabung IT Club</label>
          <textarea
            name="reasonJoin"
            rows="3"
            required
            placeholder="Tuliskan alasan Anda tertarik bergabung dengan IT Club..."
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary resize-none"
          ><?php echo htmlspecialchars($_POST['reasonJoin'] ?? ''); ?></textarea>
        </div>

        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Mengapa Memilih Divisi Tersebut?</label>
          <textarea
            name="divisionReason"
            rows="3"
            required
            placeholder="Tuliskan alasan atau ketertarikan Anda pada divisi yang Anda pilih..."
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary resize-none"
          ><?php echo htmlspecialchars($_POST['divisionReason'] ?? ''); ?></textarea>
        </div>

        <button 
          type="submit" 
          class="w-full bg-primary hover:bg-[#0043ce] text-white px-[16px] py-[12px] text-[14px] font-normal tracking-[0.16px] transition-colors cursor-pointer"
        >
          Kirim & Lanjutkan Pendaftaran Akun
        </button>
      </form>

      <div class="mt-8 border-t border-hairline pt-6 text-center">
        <p class="text-[14px] text-ink-muted">
          Sudah punya akun? <a href="login.php" class="text-primary hover:underline font-semibold">Masuk di sini</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
  <?php if (!empty($error_message)): ?>
    Swal.fire({
      icon: 'error',
      title: 'Formulir Belum Lengkap',
      text: '<?php echo addslashes($error_message); ?>',
      confirmButtonColor: '#0f62fe'
    });
  <?php endif; ?>

  <?php if (!empty($form_success)): ?>
    Swal.fire({
      icon: 'success',
      title: 'Registrasi Ekskul Berhasil',
      text: 'Silakan lanjutkan untuk membuat akun login Anda!',
      confirmButtonColor: '#0f62fe'
    }).then(() => {
      const name = encodeURIComponent('<?php echo addslashes($full_name); ?>');
      const email = encodeURIComponent('<?php echo addslashes($email); ?>');
      const division = encodeURIComponent('<?php echo addslashes($division); ?>');
      window.location.href = `register.php?name=${name}&email=${email}&division=${division}`;
    });
  <?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
