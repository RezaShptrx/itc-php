<?php
$page_title = 'Profil Saya - ITC Attendance System';
require_once __DIR__ . '/includes/auth_check.php';

$user = get_logged_user();
$user_id = $user['id'];

// Handle AJAX POST requests (Update profile / Update photo)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $class = trim($_POST['class'] ?? '');
        $division = trim($_POST['division'] ?? '');
        $new_password = trim($_POST['new_password'] ?? '');

        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Nama lengkap wajib diisi.']);
            exit();
        }

        $update_params = [
            'name' => $name,
            'phone' => $phone,
            'class' => $class,
            'division' => $division
        ];

        if (!empty($new_password)) {
            $update_params['password'] = $new_password;
        }

        $updated = db_update_user($user_id, $update_params);
        if ($updated) {
            // Update session data
            $_SESSION['user']['name'] = $name;
            echo json_encode([
                'success' => true,
                'message' => 'Profil berhasil diperbarui.',
                'user' => [
                    'name' => $name,
                    'phone' => $phone,
                    'class' => $class,
                    'division' => $division
                ]
            ]);
            exit();
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui profil di database.']);
            exit();
        }
    } elseif ($action === 'update_photo') {
        $photo = trim($_POST['photo'] ?? '');
        if (!empty($photo)) {
            $updated = db_update_user($user_id, ['photo' => $photo]);
            if ($updated) {
                $_SESSION['user']['photo'] = $photo;
                echo json_encode(['success' => true, 'message' => 'Foto profil berhasil diperbarui.']);
                exit();
            }
        }
        echo json_encode(['success' => false, 'message' => 'Data foto tidak valid.']);
        exit();
    }
}

// Fetch fresh user record from database
$user_db = db_get_user_by_id($user_id) ?? $user;
$user_registration = db_get_registration_by_email($user_db['email'] ?? $user['email']);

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
        <span id="headerUserName" class="font-medium text-ink"><?php echo htmlspecialchars($user_db['name']); ?></span>
      </div>
    </header>

    <div class="flex-1 p-4 md:p-6 overflow-y-auto">
      <div class="space-y-6 max-w-3xl font-sans text-ink">
        <h1 class="text-[24px] font-light mb-6">Profil Saya</h1>

        <div class="bg-canvas border border-hairline flex flex-col md:flex-row">
          <!-- Left: Photo & Summary -->
          <div class="p-8 border-b md:border-b-0 md:border-r border-hairline flex flex-col items-center justify-center min-w-[250px] bg-surface-1">
            <div class="w-28 h-28 bg-surface-2 rounded-none flex items-center justify-center mb-4 overflow-hidden relative border border-hairline">
              <?php if (!empty($user_db['photo'])): ?>
                <img id="profilePhoto" src="<?php echo htmlspecialchars($user_db['photo']); ?>" alt="Foto Profil" class="w-full h-full object-cover" />
                <i id="defaultUserIcon" data-lucide="user" class="w-14 h-14 text-ink-subtle hidden"></i>
              <?php else: ?>
                <img id="profilePhoto" src="" alt="Foto Profil" class="w-full h-full object-cover hidden" />
                <i id="defaultUserIcon" data-lucide="user" class="w-14 h-14 text-ink-subtle"></i>
              <?php endif; ?>
            </div>
            
            <h2 id="displayNameHeading" class="text-[18px] font-medium text-ink text-center"><?php echo htmlspecialchars($user_db['name']); ?></h2>
            <p class="text-[14px] text-ink-muted text-center mt-1">
              <?php echo $user_db['role'] === 'admin' ? 'Administrator' : 'Anggota ITC'; ?>
            </p>
            
            <input
              id="fileInput"
              type="file"
              accept="image/*"
              onchange="handlePhotoChange(event)"
              class="hidden"
            />
            <button 
              type="button" 
              onclick="document.getElementById('fileInput').click()" 
              class="mt-6 bg-transparent text-primary border border-primary hover:bg-primary hover:text-white py-[8px] px-[16px] text-[14px] leading-[1.29] tracking-carbon inline-flex items-center justify-center transition-colors cursor-pointer"
            >
              <i data-lucide="camera" class="w-4 h-4 mr-2"></i> Ganti Foto
            </button>
          </div>

          <!-- Right: Personal Info & Edit Form -->
          <div class="p-8 flex-1">
            <div class="flex justify-between items-center mb-6">
              <h3 class="text-[16px] font-medium">Informasi Personal</h3>
              <div id="editActionButtons">
                <button 
                  type="button" 
                  onclick="toggleEditMode(true)" 
                  class="bg-transparent text-primary hover:bg-surface-1 py-[8px] px-[12px] text-[14px] inline-flex items-center cursor-pointer font-medium"
                >
                  <i data-lucide="edit-2" class="w-4 h-4 mr-2"></i> Edit Data
                </button>
              </div>
            </div>

            <!-- Display Mode -->
            <div id="displayMode" class="space-y-4">
              <div class="flex items-start">
                <i data-lucide="user" class="w-4 h-4 text-ink-muted mr-3 mt-1 shrink-0"></i>
                <div>
                  <p class="text-[12px] text-ink-muted mb-0.5">Nama Lengkap</p>
                  <p id="displayName" class="text-[14px] text-ink font-medium"><?php echo htmlspecialchars($user_db['name']); ?></p>
                </div>
              </div>

              <div class="flex items-start">
                <i data-lucide="mail" class="w-4 h-4 text-ink-muted mr-3 mt-1 shrink-0"></i>
                <div>
                  <p class="text-[12px] text-ink-muted mb-0.5">Email</p>
                  <p id="displayEmail" class="text-[14px] text-ink"><?php echo htmlspecialchars($user_db['email']); ?></p>
                </div>
              </div>
              
              <div class="flex items-start">
                <i data-lucide="phone" class="w-4 h-4 text-ink-muted mr-3 mt-1 shrink-0"></i>
                <div>
                  <p class="text-[12px] text-ink-muted mb-0.5">Nomor HP / WhatsApp</p>
                  <p id="displayPhone" class="text-[14px] text-ink font-mono"><?php echo htmlspecialchars($user_db['phone'] ?: '-'); ?></p>
                </div>
              </div>

              <div class="flex items-start">
                <i data-lucide="book-open" class="w-4 h-4 text-ink-muted mr-3 mt-1 shrink-0"></i>
                <div>
                  <p class="text-[12px] text-ink-muted mb-0.5">Kelas / Pendidikan</p>
                  <p id="displayClass" class="text-[14px] text-ink"><?php echo htmlspecialchars($user_db['class'] ?: '-'); ?></p>
                </div>
              </div>

              <div class="flex items-start">
                <i data-lucide="code" class="w-4 h-4 text-ink-muted mr-3 mt-1 shrink-0"></i>
                <div>
                  <p class="text-[12px] text-ink-muted mb-0.5">Divisi</p>
                  <p id="displayDivision" class="text-[14px] text-ink"><?php echo htmlspecialchars($user_db['division'] ?: '-'); ?></p>
                </div>
              </div>

              <div class="flex items-start">
                <i data-lucide="shield-check" class="w-4 h-4 text-ink-muted mr-3 mt-1 shrink-0"></i>
                <div>
                  <p class="text-[12px] text-ink-muted mb-0.5">Status Keanggotaan</p>
                  <span id="displayStatus" class="inline-block px-2 py-0.5 text-[12px] font-medium <?php echo ($user_db['status'] ?? 'Aktif') === 'Aktif' ? 'bg-semantic-success/15 text-semantic-success' : 'bg-semantic-error/10 text-semantic-error'; ?>">
                    <?php echo htmlspecialchars($user_db['status'] ?? 'Aktif'); ?>
                  </span>
                </div>
              </div>
            </div>

            <!-- Edit Mode -->
            <form id="editMode" onsubmit="event.preventDefault(); saveEditData();" class="space-y-4 hidden">
              <div class="flex flex-col w-full">
                <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Nama Lengkap</label>
                <input
                  id="inputName"
                  type="text"
                  required
                  value="<?php echo htmlspecialchars($user_db['name']); ?>"
                  class="bg-surface-1 text-ink text-[14px] tracking-carbon py-[10px] px-[14px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
                />
              </div>

              <div class="flex flex-col w-full">
                <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Email (Tidak dapat diubah)</label>
                <input
                  type="email"
                  disabled
                  value="<?php echo htmlspecialchars($user_db['email']); ?>"
                  class="bg-surface-2 text-ink-subtle text-[14px] tracking-carbon py-[10px] px-[14px] w-full border-b border-hairline cursor-not-allowed"
                />
              </div>

              <div class="flex flex-col w-full">
                <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Nomor HP / WhatsApp</label>
                <input
                  id="inputPhone"
                  type="tel"
                  placeholder="Contoh: 0812-3456-7890"
                  value="<?php echo htmlspecialchars($user_db['phone'] ?? ''); ?>"
                  class="bg-surface-1 text-ink text-[14px] tracking-carbon py-[10px] px-[14px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
                />
              </div>

              <div class="flex flex-col w-full">
                <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Kelas / Pendidikan</label>
                <input
                  id="inputClass"
                  type="text"
                  placeholder="Contoh: XII RPL 1"
                  value="<?php echo htmlspecialchars($user_db['class'] ?? ''); ?>"
                  class="bg-surface-1 text-ink text-[14px] tracking-carbon py-[10px] px-[14px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
                />
              </div>

              <div class="flex flex-col w-full">
                <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Divisi Ekskul</label>
                <select
                  id="inputDivision"
                  class="bg-surface-1 text-ink text-[14px] tracking-carbon py-[10px] px-[14px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
                >
                  <?php 
                    $divisions = ['Web Development', 'UI/UX Design', 'Cyber Security', 'Networking & IoT', 'Mobile Development', 'Data Science & AI'];
                    $current_division = $user_db['division'] ?? 'Web Development';
                    foreach ($divisions as $div): 
                  ?>
                    <option value="<?php echo htmlspecialchars($div); ?>" <?php echo $current_division === $div ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($div); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="flex flex-col w-full pt-2">
                <label class="text-[12px] text-ink-muted mb-1 tracking-carbon">Ganti Password Baru (Opsional)</label>
                <input
                  id="inputPassword"
                  type="password"
                  placeholder="Biarkan kosong jika tidak ingin mengubah password"
                  class="bg-surface-1 text-ink text-[14px] tracking-carbon py-[10px] px-[14px] w-full border-b border-hairline focus:outline-none focus:border-b-2 focus:border-b-primary"
                />
              </div>
            </form>

            <?php if ($user_db['role'] !== 'admin'): ?>
              <div class="mt-8 pt-6 border-t border-hairline">
                <h3 class="text-[16px] font-medium mb-3">Alasan Bergabung ITC</h3>
                <?php if ($user_registration && !empty($user_registration['reason_join'])): ?>
                  <div class="bg-surface-1 p-4 border border-hairline space-y-2 text-[14px]">
                    <p class="text-ink leading-relaxed">
                      "<?php echo htmlspecialchars($user_registration['reason_join']); ?>"
                    </p>
                    <?php if (!empty($user_registration['division_reason'])): ?>
                      <p class="text-[12px] text-ink-muted pt-1 border-t border-hairline">
                        <strong>Alasan Pilihan Divisi:</strong> <?php echo htmlspecialchars($user_registration['division_reason']); ?>
                      </p>
                    <?php endif; ?>
                  </div>
                <?php else: ?>
                  <p class="text-[13px] text-ink-muted bg-surface-1 p-4 border border-hairline">
                    Belum mengisi formulir pendaftaran khusus atau didaftarkan langsung oleh Administrator.
                  </p>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
  let isSaving = false;

  function handlePhotoChange(e) {
    const file = e.target.files[0];
    if (!file) return;

    const img = new Image();
    const objectUrl = URL.createObjectURL(file);
    img.onload = () => {
      const MAX_SIZE = 250;
      let w = img.width;
      let h = img.height;
      if (w > h) { h = Math.round(h * MAX_SIZE / w); w = MAX_SIZE; }
      else { w = Math.round(w * MAX_SIZE / h); h = MAX_SIZE; }

      const canvas = document.createElement('canvas');
      canvas.width = w;
      canvas.height = h;
      canvas.getContext('2d').drawImage(img, 0, 0, w, h);
      const compressedBase64 = canvas.toDataURL('image/jpeg', 0.8);

      URL.revokeObjectURL(objectUrl);

      // Send to server database
      let formData = new FormData();
      formData.append('action', 'update_photo');
      formData.append('photo', compressedBase64);

      fetch('profile.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const photoEl = document.getElementById('profilePhoto');
          const icon = document.getElementById('defaultUserIcon');
          photoEl.src = compressedBase64;
          photoEl.classList.remove('hidden');
          icon.classList.add('hidden');

          Swal.fire({
            icon: 'success',
            title: 'Foto Diperbarui',
            text: 'Foto profil Anda berhasil disimpan ke database.',
            confirmButtonColor: '#0f62fe'
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: data.message || 'Gagal memperbarui foto profil.',
            confirmButtonColor: '#0f62fe'
          });
        }
      })
      .catch(err => {
        console.error(err);
        Swal.fire({
          icon: 'error',
          title: 'Kesalahan Jaringan',
          text: 'Gagal mengirim data foto ke server.',
          confirmButtonColor: '#0f62fe'
        });
      });
    };
    img.src = objectUrl;
  }

  function toggleEditMode(isEditing) {
    const displayMode = document.getElementById('displayMode');
    const editMode = document.getElementById('editMode');
    const editButtons = document.getElementById('editActionButtons');

    if (isEditing) {
      displayMode.classList.add('hidden');
      editMode.classList.remove('hidden');

      editButtons.innerHTML = `
        <div class="flex gap-2">
          <button type="button" onclick="toggleEditMode(false)" class="bg-transparent text-ink-muted hover:text-ink hover:bg-surface-2 py-[8px] px-[12px] text-[14px] inline-flex items-center cursor-pointer">
            Batal
          </button>
          <button type="button" onclick="saveEditData()" class="bg-primary hover:bg-blue-hover text-white py-[8px] px-[16px] text-[14px] inline-flex items-center cursor-pointer font-medium">
            Simpan
          </button>
        </div>
      `;
    } else {
      displayMode.classList.remove('hidden');
      editMode.classList.add('hidden');

      editButtons.innerHTML = `
        <button type="button" onclick="toggleEditMode(true)" class="bg-transparent text-primary hover:bg-surface-1 py-[8px] px-[12px] text-[14px] inline-flex items-center cursor-pointer font-medium">
          <i data-lucide="edit-2" class="w-4 h-4 mr-2"></i> Edit Data
        </button>
      `;
      if (typeof lucide !== 'undefined') lucide.createIcons();
    }
  }

  function saveEditData() {
    if (isSaving) return;

    const name = document.getElementById('inputName').value.trim();
    const phone = document.getElementById('inputPhone').value.trim();
    const className = document.getElementById('inputClass').value.trim();
    const division = document.getElementById('inputDivision').value;
    const newPassword = document.getElementById('inputPassword').value;

    if (!name) {
      Swal.fire({
        icon: 'warning',
        title: 'Nama Wajib Diisi',
        text: 'Harap masukkan nama lengkap Anda.',
        confirmButtonColor: '#0f62fe'
      });
      return;
    }

    isSaving = true;

    let formData = new FormData();
    formData.append('action', 'update_profile');
    formData.append('name', name);
    formData.append('phone', phone);
    formData.append('class', className);
    formData.append('division', division);
    if (newPassword) {
      formData.append('new_password', newPassword);
    }

    fetch('profile.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      isSaving = false;
      if (data.success) {
        // Update DOM display values
        document.getElementById('displayName').innerText = name;
        document.getElementById('displayNameHeading').innerText = name;
        document.getElementById('headerUserName').innerText = name;
        document.getElementById('displayPhone').innerText = phone || '-';
        document.getElementById('displayClass').innerText = className || '-';
        document.getElementById('displayDivision').innerText = division || '-';
        document.getElementById('inputPassword').value = '';

        toggleEditMode(false);

        Swal.fire({
          icon: 'success',
          title: 'Profil Diperbarui',
          text: 'Data profil Anda berhasil disimpan ke database.',
          confirmButtonColor: '#0f62fe'
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Gagal Menyimpan',
          text: data.message || 'Terjadi kesalahan saat menyimpan ke database.',
          confirmButtonColor: '#0f62fe'
        });
      }
    })
    .catch(err => {
      isSaving = false;
      console.error(err);
      Swal.fire({
        icon: 'error',
        title: 'Kesalahan Jaringan',
        text: 'Gagal terhubung ke server.',
        confirmButtonColor: '#0f62fe'
      });
    });
  }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
