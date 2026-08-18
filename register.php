<?php
$page_title = 'Daftar Akun Baru - ITC Attendance System';
require_once __DIR__ . '/config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
$prefill_name = $_GET['name'] ?? '';
$prefill_email = $_GET['email'] ?? '';
$prefill_division = $_GET['division'] ?? 'Web Development';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $division = trim($_POST['division'] ?? 'Web Development');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($division)) {
        $error_message = 'Harap isi semua bidang formulir.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Kata sandi dan konfirmasi kata sandi tidak cocok.';
    } elseif (strlen($password) < 8) {
        $error_message = 'Kata sandi minimal harus 8 karakter.';
    } else {
        $existing = db_get_user_by_email($email);
        if ($existing) {
            $error_message = 'Email ini sudah terdaftar. Silakan masuk.';
        } else {
            db_add_user($name, $email, $password, 'member', 'XI RPL 1', $division);
            $register_success = true;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
$selected_division = $_POST['division'] ?? $prefill_division;
?>

<div class="min-h-screen bg-surface-1 flex flex-col justify-center items-center py-12 px-4">
  <div class="w-full max-w-md bg-canvas border border-hairline p-8">
    <div class="mb-8 text-center">
      <a href="index.php" class="inline-block text-ink font-semibold text-[20px] mb-2">ITC System</a>
    </div>

    <h2 class="text-[24px] mb-2 font-light text-ink">Daftar Akun Baru</h2>
    <p class="text-[14px] text-ink-muted mb-8">
      Sudah punya akun? <a href="login.php" class="text-primary hover:underline font-medium">Masuk</a>
    </p>

    <form method="POST" action="register.php" class="space-y-6">
      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Nama Lengkap</label>
        <input
          type="text"
          name="name"
          required
          value="<?php echo htmlspecialchars($_POST['name'] ?? $prefill_name); ?>"
          placeholder="Budi Santoso"
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
        />
      </div>

      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Alamat Email</label>
        <input
          type="email"
          name="email"
          required
          value="<?php echo htmlspecialchars($_POST['email'] ?? $prefill_email); ?>"
          placeholder="nama@email.com"
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
        />
      </div>

      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Pilihan Divisi</label>
        <select
          name="division"
          required
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary cursor-pointer"
        >
          <option value="Web Development" <?php echo ($selected_division === 'Web Development') ? 'selected' : ''; ?>>Web Development</option>
          <option value="Robotik" <?php echo ($selected_division === 'Robotik') ? 'selected' : ''; ?>>Robotik</option>
          <option value="Desain" <?php echo ($selected_division === 'Desain') ? 'selected' : ''; ?>>Desain</option>
        </select>
      </div>

      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Kata Sandi</label>
        <input
          type="password"
          name="password"
          required
          placeholder="••••••••"
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
        />
        <span class="text-[12px] text-ink-subtle mt-1 tracking-carbon">Minimal 8 karakter.</span>
      </div>

      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Konfirmasi Kata Sandi</label>
        <input
          type="password"
          name="confirm_password"
          required
          placeholder="••••••••"
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
        />
      </div>

      <button type="submit" class="w-full bg-primary hover:bg-blue-hover text-white py-[12px] px-[16px] text-[14px] font-normal tracking-[0.16px] transition-colors cursor-pointer">
        Daftar Sekarang
      </button>
    </form>
  </div>
</div>

<script>
  <?php if (!empty($error_message)): ?>
    Swal.fire({
      icon: 'error',
      title: 'Registrasi Gagal',
      text: '<?php echo addslashes($error_message); ?>',
      confirmButtonColor: '#0f62fe'
    });
  <?php endif; ?>

  <?php if (!empty($register_success)): ?>
    Swal.fire({
      icon: 'success',
      title: 'Pendaftaran Berhasil',
      text: 'Akun Anda berhasil dibuat. Silakan masuk!',
      confirmButtonColor: '#0f62fe'
    }).then(() => {
      window.location.href = 'login.php';
    });
  <?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
