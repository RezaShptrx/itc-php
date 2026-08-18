<?php
$page_title = 'Lengkapi Profil - ITC Attendance System';
require_once __DIR__ . '/config.php';

$form_success = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $grade = trim($_POST['grade'] ?? '');
    $major = trim($_POST['major'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    $class_name = trim($grade . ' ' . $major);

    if (is_logged_in()) {
        $logged_user = get_logged_user();
        db_update_user($logged_user['id'], [
            'phone' => $phone,
            'class' => $class_name
        ]);
        if (!empty($reason)) {
            db_add_registration($logged_user['name'], $logged_user['email'], $class_name, $logged_user['division'] ?? 'Web Development', $reason, 'Lengkapi Profil');
        }
    }
    $form_success = true;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen bg-surface-1 flex flex-col justify-center items-center py-12 px-4">
  <div class="w-full max-w-md bg-canvas border border-hairline p-8">
    <div class="mb-8 text-center">
      <a href="index.php" class="inline-block text-ink font-semibold text-[20px]">ITC System</a>
    </div>

    <h2 class="text-[24px] mb-8 font-light text-ink">Lengkapi Profil</h2>

    <form method="POST" action="complete-profile.php" class="space-y-6">
      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Nomor HP / WhatsApp</label>
        <input
          type="tel"
          name="phone"
          required
          placeholder="081234567890"
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
        />
      </div>

      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Jenis Kelamin</label>
        <select 
          name="gender" 
          required
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
        >
          <option value="" disabled selected>Pilih Jenis Kelamin</option>
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Kelas</label>
          <select 
            name="grade" 
            required
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
          >
            <option value="" disabled selected>Pilih</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
          </select>
        </div>
        
        <div class="flex flex-col w-full">
          <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Jurusan</label>
          <select 
            name="major" 
            required
            class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
          >
            <option value="" disabled selected>Pilih</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="MM">MM</option>
          </select>
        </div>
      </div>

      <div class="flex flex-col w-full">
        <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Alasan Masuk ITC</label>
        <textarea
          name="reason"
          required
          rows="3"
          placeholder="Tuliskan alasan Anda..."
          class="bg-surface-1 text-ink text-[16px] tracking-carbon py-[11px] px-[16px] border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary resize-none h-24"
        ></textarea>
      </div>

      <button type="submit" class="w-full bg-primary hover:bg-blue-hover text-white py-[12px] px-[16px] text-[14px] font-normal tracking-[0.16px] transition-colors cursor-pointer">
        Selesai
      </button>
    </form>
  </div>
</div>

<script>
  <?php if ($form_success): ?>
    Swal.fire({
      icon: 'success',
      title: 'Profil Lengkap',
      text: 'Pendaftaran selesai, silakan masuk.',
      confirmButtonColor: '#0f62fe'
    }).then(() => {
      window.location.href = 'login.php';
    });
  <?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
