<?php
$page_title = 'Verifikasi Email - ITC Attendance System';
require_once __DIR__ . '/config.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen bg-surface-1 flex flex-col justify-center items-center py-12 px-4">
  <div class="w-full max-w-md bg-canvas border border-hairline p-8">
    <div class="mb-8 text-center">
      <a href="index.php" class="inline-block text-ink font-semibold text-[20px] mb-2">ITC System</a>
    </div>

    <h2 class="text-[24px] mb-2 font-light text-ink">Verifikasi Email</h2>
    <p class="text-[14px] text-ink-muted mb-8 leading-[1.5]">
      Kami telah mengirimkan 6 digit kode OTP ke email Anda. Masukkan kode tersebut di bawah ini.
    </p>

    <form id="otpForm" onsubmit="handleOtpSubmit(event)" class="space-y-8">
      <div class="flex justify-between space-x-2">
        <?php for ($i = 0; $i < 6; $i++): ?>
          <input
            type="text"
            maxlength="1"
            class="otp-input w-12 h-12 text-center text-[20px] bg-surface-1 border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
            data-index="<?php echo $i; ?>"
          />
        <?php endfor; ?>
      </div>

      <button 
        type="submit" 
        id="submitBtn" 
        disabled
        class="w-full bg-primary disabled:opacity-50 disabled:pointer-events-none hover:bg-blue-hover text-white py-[12px] px-[16px] text-[14px] font-normal tracking-[0.16px] transition-colors cursor-pointer"
      >
        Verifikasi
      </button>
    </form>
    
    <div class="mt-6 text-center">
      <button onclick="resendOtp()" class="text-[14px] text-primary hover:underline bg-transparent border-none cursor-pointer">
        Kirim Ulang Kode
      </button>
    </div>
  </div>
</div>

<script>
  const inputs = document.querySelectorAll('.otp-input');
  const submitBtn = document.getElementById('submitBtn');

  inputs.forEach((input, index) => {
    input.addEventListener('input', (e) => {
      const value = e.target.value;
      if (isNaN(value)) {
        e.target.value = '';
        return;
      }
      if (value && index < inputs.length - 1) {
        inputs[index + 1].focus();
      }
      checkOtpFilled();
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && !e.target.value && index > 0) {
        inputs[index - 1].focus();
      }
    });
  });

  function checkOtpFilled() {
    let filled = true;
    inputs.forEach(input => {
      if (!input.value) filled = false;
    });
    submitBtn.disabled = !filled;
  }

  function handleOtpSubmit(e) {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.innerText = 'Memverifikasi...';

    setTimeout(() => {
      Swal.fire({
        icon: 'success',
        title: 'Email Terverifikasi',
        text: 'Silakan lengkapi profil Anda.',
        confirmButtonColor: '#0f62fe'
      }).then(() => {
        window.location.href = 'complete-profile.php';
      });
    }, 1000);
  }

  function resendOtp() {
    Swal.fire({
      icon: 'info',
      title: 'Kode Dikirim',
      text: 'Kode OTP baru telah dikirimkan ke email Anda.',
      confirmButtonColor: '#0f62fe'
    });
  }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
