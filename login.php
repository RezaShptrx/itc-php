<?php
$page_title = 'Masuk - ITC Attendance System';
require_once __DIR__ . '/config.php';

// Redirect if already logged in
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        $user = db_get_user_by_email($email);
        if ($user && ($user['password'] === $password || password_verify($password, $user['password']))) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = 'Email atau password salah';
        }
    } else {
        $error_message = 'Harap isi alamat email dan kata sandi.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen bg-surface-1 flex flex-col justify-center items-center py-12 px-4">
  <div class="w-full max-w-md bg-canvas border border-hairline p-8">
    <div class="mb-8 text-center">
      <a href="index.php" class="inline-block text-ink font-semibold text-[20px] mb-2">ITC System</a>
    </div>

    <div class="font-sans text-ink">
      <h2 class="text-[42px] font-light leading-[1.20] tracking-normal mb-4 text-ink">
        Masuk
      </h2>
      
      <p class="text-[16px] font-normal leading-[1.50] tracking-[0.16px] text-ink-muted mb-8">
        Belum punya akun? <a href="register.php" class="text-primary hover:underline transition-colors">Daftar</a>
      </p>

      <form method="POST" action="login.php" class="space-y-[24px]">
        <!-- Email Input -->
        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">
            Alamat Email
          </label>
          <input
            type="email"
            name="email"
            required
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            placeholder="nama@email.com"
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
          />
        </div>

        <!-- Password Input -->
        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">
            Kata Sandi
          </label>
          <div class="relative">
            <input
              id="passwordInput"
              type="password"
              name="password"
              required
              placeholder="••••••••"
              class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary pr-[44px]"
            />
            <button
              type="button"
              onclick="togglePasswordVisibility()"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-muted hover:text-ink transition-colors focus:outline-none"
              aria-label="Tampilkan/Sembunyikan sandi"
            >
              <i id="eyeIcon" data-lucide="eye" class="w-[18px] h-[18px]"></i>
            </button>
          </div>
        </div>

        <button 
          type="submit" 
          class="w-full rounded-none bg-primary hover:bg-[#0043ce] text-white px-[16px] py-[12px] text-[14px] font-normal tracking-[0.16px] transition-colors cursor-pointer"
        >
          Masuk
        </button>
      </form>

      <div class="mt-8 border-t border-hairline pt-6">
        <p class="text-[12px] font-normal leading-[1.33] tracking-[0.32px] text-ink-subtle">
          Gunakan <span class="font-semibold text-ink">admin@itc.com</span> (admin123) atau <span class="font-semibold text-ink">user@itc.com</span> (user123) untuk ujicoba.
        </p>
      </div>
    </div>
  </div>
</div>

<script>
  function togglePasswordVisibility() {
    const input = document.getElementById('passwordInput');
    const eyeIcon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
      input.type = 'text';
      eyeIcon.setAttribute('data-lucide', 'eye-off');
    } else {
      input.type = 'password';
      eyeIcon.setAttribute('data-lucide', 'eye');
    }
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  <?php if (!empty($error_message)): ?>
    Swal.fire({
      icon: 'error',
      title: 'Gagal Masuk',
      text: '<?php echo addslashes($error_message); ?>',
      confirmButtonColor: '#0f62fe'
    });
  <?php endif; ?>

  // Check URL query parameters for ?expired=true
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('expired') === 'true') {
    Swal.fire({
      icon: 'warning',
      title: 'Sesi Berakhir',
      text: 'Sesi Anda telah habis. Silakan masuk kembali.',
      confirmButtonColor: '#0f62fe'
    });
  }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
