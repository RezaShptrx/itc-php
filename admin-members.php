<?php
$page_title = 'Daftar Anggota - ITC Attendance System';
require_once __DIR__ . '/includes/auth_check.php';
require_role('admin');

$user = get_logged_user();

// Handle AJAX actions (add_member, edit_member, delete_member)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'add_member') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $class = trim($_POST['class'] ?? 'XI RPL 1');
        $division = trim($_POST['division'] ?? 'Web Development');
        $role = trim($_POST['role'] ?? 'member');
        $phone = trim($_POST['phone'] ?? '0812-0000-0000');

        if (!empty($name) && !empty($email)) {
            $new_user = db_add_user($name, $email, 'user123', $role, $class, $division, 'Aktif', $phone);
            echo json_encode(['success' => true, 'user' => $new_user]);
            exit();
        }
    } elseif ($action === 'edit_member') {
        $id = $_POST['id'] ?? '';
        $params = [];
        if (isset($_POST['role'])) $params['role'] = $_POST['role'];
        if (isset($_POST['status'])) $params['status'] = $_POST['status'];
        if (isset($_POST['class'])) $params['class'] = $_POST['class'];
        if (isset($_POST['division'])) $params['division'] = $_POST['division'];

        db_update_user($id, $params);
        echo json_encode(['success' => true]);
        exit();
    } elseif ($action === 'delete_member') {
        $id = $_POST['id'] ?? '';
        db_delete_user($id);
        echo json_encode(['success' => true]);
        exit();
    }
}

$users_list = db_get_users();

// Calculate Division Stats
$web_count = 0;
$robotik_count = 0;
$desain_count = 0;
foreach ($users_list as $u) {
    $div = $u['division'] ?? 'Web Development';
    if ($div === 'Web Development') $web_count++;
    elseif ($div === 'Robotik') $robotik_count++;
    elseif ($div === 'Desain') $desain_count++;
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
      <div class="space-y-6 font-sans text-ink">
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
          <div>
            <h1 class="text-[24px] font-light">Daftar Anggota</h1>
            <p class="text-[14px] text-ink-muted mt-1">Kelola data seluruh anggota IT Club SMKN 12 Jakarta</p>
          </div>
          <div class="flex space-x-2">
            <button 
              type="button" 
              onclick="exportMembersCSV()" 
              class="bg-surface-2 hover:bg-[#d0d0d0] text-ink border border-hairline py-[8px] px-[16px] text-[14px] font-normal tracking-[0.16px] flex items-center transition-colors cursor-pointer"
            >
              <i data-lucide="download" class="w-4 h-4 mr-2"></i> Export Data
            </button>
            <button 
              type="button" 
              onclick="handleNewMemberModal()" 
              class="bg-primary hover:bg-blue-hover text-white py-[8px] px-[16px] text-[14px] font-normal tracking-[0.16px] flex items-center transition-colors cursor-pointer"
            >
              <i data-lucide="user-plus" class="w-4 h-4 mr-2"></i> Tambah Anggota
            </button>
          </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-canvas border border-hairline p-4">
            <p class="text-[12px] text-ink-muted">Total Anggota</p>
            <p class="text-[24px] font-light mt-1"><?php echo count($users_list); ?> Siswa</p>
          </div>
          <div class="bg-canvas border border-hairline p-4">
            <p class="text-[12px] text-ink-muted">Web Development</p>
            <p class="text-[24px] font-light mt-1 text-primary"><?php echo $web_count; ?> Siswa</p>
          </div>
          <div class="bg-canvas border border-hairline p-4">
            <p class="text-[12px] text-ink-muted">Robotik</p>
            <p class="text-[24px] font-light mt-1 text-semantic-warning"><?php echo $robotik_count; ?> Siswa</p>
          </div>
          <div class="bg-canvas border border-hairline p-4">
            <p class="text-[12px] text-ink-muted">Desain UI/UX</p>
            <p class="text-[24px] font-light mt-1 text-semantic-success"><?php echo $desain_count; ?> Siswa</p>
          </div>
        </div>

        <!-- Members Table Card -->
        <div class="bg-canvas border border-hairline">
          <!-- Toolbar -->
          <div class="p-4 border-b border-hairline flex flex-col md:flex-row gap-4 justify-between bg-surface-1">
            <div class="relative w-full md:w-80">
              <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-ink-subtle"></i>
              <input 
                id="searchMemberInput"
                type="text"
                oninput="handleSearchChange()"
                placeholder="Cari nama, email, atau kelas..." 
                class="w-full bg-canvas text-[14px] py-2 pl-10 pr-4 border border-hairline focus:outline-none focus:border-primary"
              />
            </div>
            
            <div class="flex flex-wrap gap-2">
              <select 
                id="filterDivision"
                onchange="handleFilterChange()"
                class="bg-canvas text-ink text-[13px] py-2 px-3 border border-hairline focus:outline-none focus:border-primary cursor-pointer"
              >
                <option value="Semua">Semua Divisi</option>
                <option value="Web Development">Web Development</option>
                <option value="Robotik">Robotik</option>
                <option value="Desain">Desain</option>
              </select>

              <select 
                id="filterRole"
                onchange="handleFilterChange()"
                class="bg-canvas text-ink text-[13px] py-2 px-3 border border-hairline focus:outline-none focus:border-primary cursor-pointer"
              >
                <option value="Semua">Semua Peran</option>
                <option value="member">Anggota (Member)</option>
                <option value="admin">Administrator</option>
              </select>
            </div>
          </div>

          <!-- Members Table -->
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px]">
              <thead>
                <tr class="border-b border-hairline bg-surface-1 text-[12px] font-semibold text-ink">
                  <th class="py-3 px-4">ID</th>
                  <th class="py-3 px-4">Nama Lengkap</th>
                  <th class="py-3 px-4">Email</th>
                  <th class="py-3 px-4">Kelas</th>
                  <th class="py-3 px-4">Divisi</th>
                  <th class="py-3 px-4">Peran</th>
                  <th class="py-3 px-4">Status</th>
                  <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody id="membersTbody">
                <!-- Rendered dynamically via JS -->
              </tbody>
            </table>
          </div>

          <!-- Pagination Footer -->
          <div class="p-4 border-t border-hairline flex flex-col sm:flex-row justify-between items-center gap-3">
            <span id="paginationInfo" class="text-[12px] text-ink-muted">Menampilkan 1-10 data</span>
            <div id="paginationControls" class="flex space-x-1"></div>
          </div>
        </div>

      </div>
    </div>
  </main>
</div>

<script>
  let usersData = <?php echo json_encode($users_list); ?>;
  let searchQuery = '';
  let selectedDivision = 'Semua';
  let selectedRole = 'Semua';
  let currentPage = 1;
  const itemsPerPage = 10;

  function handleSearchChange() {
    searchQuery = document.getElementById('searchMemberInput').value.trim().toLowerCase();
    currentPage = 1;
    renderMembersTable();
  }

  function handleFilterChange() {
    selectedDivision = document.getElementById('filterDivision').value;
    selectedRole = document.getElementById('filterRole').value;
    currentPage = 1;
    renderMembersTable();
  }

  function getFilteredMembers() {
    return usersData.filter(u => {
      let matchesSearch = true;
      let matchesDiv = true;
      let matchesRole = true;

      if (searchQuery) {
        matchesSearch = (u.name && u.name.toLowerCase().includes(searchQuery)) || 
                        (u.email && u.email.toLowerCase().includes(searchQuery)) || 
                        (u.class && u.class.toLowerCase().includes(searchQuery));
      }

      if (selectedDivision !== 'Semua') {
        matchesDiv = (u.division || 'Web Development') === selectedDivision;
      }

      if (selectedRole !== 'Semua') {
        matchesRole = u.role === selectedRole;
      }

      return matchesSearch && matchesDiv && matchesRole;
    });
  }

  function renderMembersTable() {
    const filtered = getFilteredMembers();
    const totalItems = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const startIdx = (currentPage - 1) * itemsPerPage;
    const endIdx = Math.min(startIdx + itemsPerPage, totalItems);
    const paginated = filtered.slice(startIdx, endIdx);

    const tbody = document.getElementById('membersTbody');

    if (paginated.length > 0) {
      tbody.innerHTML = paginated.map(u => {
        const divName = u.division || 'Web Development';
        const className = u.class || 'XI RPL 1';
        const status = u.status || 'Aktif';
        const roleLabel = u.role === 'admin' ? 'Administrator' : 'Member';
        const roleBadge = u.role === 'admin' ? 'bg-primary/10 text-primary font-medium' : 'bg-surface-2 text-ink-muted';
        const statusBadge = status === 'Aktif' ? 'bg-semantic-success/15 text-semantic-success' : 'bg-semantic-error/15 text-semantic-error';

        return `
          <tr class="border-b border-hairline hover:bg-surface-1">
            <td class="py-3 px-4 text-[13px] text-ink-muted font-mono">${u.id}</td>
            <td class="py-3 px-4 text-[14px] font-medium text-ink">${escapeHtml(u.name)}</td>
            <td class="py-3 px-4 text-[13px] text-ink-muted">${escapeHtml(u.email)}</td>
            <td class="py-3 px-4 text-[13px] text-ink">${escapeHtml(className)}</td>
            <td class="py-3 px-4 text-[13px] text-ink-muted">${escapeHtml(divName)}</td>
            <td class="py-3 px-4 text-[13px]">
              <span class="px-2 py-0.5 text-[11px] ${roleBadge}">${roleLabel}</span>
            </td>
            <td class="py-3 px-4 text-[13px]">
              <span class="px-2 py-0.5 text-[11px] ${statusBadge}">${status}</span>
            </td>
            <td class="py-3 px-4 text-right space-x-2">
              <button onclick="handleEditMemberModal('${u.id}')" class="text-primary hover:underline text-[12px] cursor-pointer">Edit</button>
              ${u.role !== 'admin' ? `<button onclick="handleDeleteMember('${u.id}', '${escapeHtml(u.name)}')" class="text-semantic-error hover:underline text-[12px] cursor-pointer">Hapus</button>` : ''}
            </td>
          </tr>
        `;
      }).join('');
    } else {
      tbody.innerHTML = `<tr><td colSpan="8" class="py-8 text-center text-ink-muted text-[14px]">Tidak ada data anggota yang cocok.</td></tr>`;
    }

    // Pagination info
    document.getElementById('paginationInfo').innerText = totalItems > 0 
      ? `Menampilkan ${startIdx + 1}-${endIdx} dari ${totalItems} anggota` 
      : 'Tidak ada data';

    const controls = document.getElementById('paginationControls');
    if (totalPages > 1) {
      let pagesHtml = `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="px-3 py-1 text-[12px] bg-canvas border border-hairline text-ink disabled:opacity-50 cursor-pointer">Sebelumnya</button>`;
      for (let i = 1; i <= totalPages; i++) {
        pagesHtml += `<button onclick="changePage(${i})" class="px-3 py-1 text-[12px] border ${currentPage === i ? 'bg-primary text-white border-primary' : 'bg-canvas text-ink border-hairline'} cursor-pointer">${i}</button>`;
      }
      pagesHtml += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''} class="px-3 py-1 text-[12px] bg-canvas border border-hairline text-ink disabled:opacity-50 cursor-pointer">Selanjutnya</button>`;
      controls.innerHTML = pagesHtml;
    } else {
      controls.innerHTML = '';
    }
  }

  function changePage(p) {
    currentPage = p;
    renderMembersTable();
  }

  function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
  }

  function exportMembersCSV() {
    let csv = 'ID,Nama Lengkap,Email,Kelas,Divisi,Peran,Status\n';
    getFilteredMembers().forEach(u => {
      csv += `${u.id},"${u.name}",${u.email},"${u.class || 'XI RPL 1'}","${u.division || 'Web Development'}",${u.role},${u.status || 'Aktif'}\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'daftar_anggota_itc.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

    Swal.fire({
      icon: 'success',
      title: 'Export Berhasil',
      text: 'Data anggota berhasil diunduh.',
      confirmButtonColor: '#0f62fe'
    });
  }

  async function handleNewMemberModal() {
    const { value: formValues } = await Swal.fire({
      title: 'Tambah Anggota Baru',
      html: `
        <div style="text-align:left;">
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Nama Lengkap</label>
          <input id="swal-member-name" type="text" placeholder="Budi Santoso" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Email</label>
          <input id="swal-member-email" type="email" placeholder="budi@email.com" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Kelas</label>
          <input id="swal-member-class" type="text" placeholder="XI RPL 1" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />

          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Divisi</label>
          <select id="swal-member-div" style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;">
            <option value="Web Development">Web Development</option>
            <option value="Robotik">Robotik</option>
            <option value="Desain">Desain</option>
          </select>

          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Peran</label>
          <select id="swal-member-role" style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;">
            <option value="member">Member</option>
            <option value="admin">Administrator</option>
          </select>
        </div>
      `,
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#0f62fe',
      preConfirm: () => {
        const name = document.getElementById('swal-member-name').value.trim();
        const email = document.getElementById('swal-member-email').value.trim();
        const className = document.getElementById('swal-member-class').value.trim();
        const division = document.getElementById('swal-member-div').value;
        const role = document.getElementById('swal-member-role').value;

        if (!name || !email) {
          Swal.showValidationMessage('Nama dan Email wajib diisi.');
          return false;
        }
        return { name, email, class: className || 'XI RPL 1', division, role };
      }
    });

    if (formValues) {
      let formData = new FormData();
      formData.append('action', 'add_member');
      formData.append('name', formValues.name);
      formData.append('email', formValues.email);
      formData.append('class', formValues.class);
      formData.append('division', formValues.division);
      formData.append('role', formValues.role);

      fetch('admin-members.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          usersData.push(data.user);
          renderMembersTable();
          Swal.fire({
            icon: 'success',
            title: 'Anggota Ditambahkan',
            text: `${formValues.name} berhasil didaftarkan.`,
            confirmButtonColor: '#0f62fe'
          });
        }
      });
    }
  }

  async function handleEditMemberModal(id) {
    const member = usersData.find(u => String(u.id) === String(id));
    if (!member) return;

    const { value: formValues } = await Swal.fire({
      title: 'Edit Data Anggota',
      html: `
        <div style="text-align:left;">
          <p style="font-size:14px;color:#161616;margin-bottom:16px;">Anggota: <strong>${escapeHtml(member.name)}</strong></p>
          
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Kelas</label>
          <input id="swal-edit-class" type="text" value="${escapeHtml(member.class || 'XI RPL 1')}" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Divisi</label>
          <select id="swal-edit-div" style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;">
            <option value="Web Development" ${(member.division || 'Web Development') === 'Web Development' ? 'selected' : ''}>Web Development</option>
            <option value="Robotik" ${member.division === 'Robotik' ? 'selected' : ''}>Robotik</option>
            <option value="Desain" ${member.division === 'Desain' ? 'selected' : ''}>Desain</option>
          </select>

          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Peran</label>
          <select id="swal-edit-role" style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;">
            <option value="member" ${member.role === 'member' ? 'selected' : ''}>Member</option>
            <option value="admin" ${member.role === 'admin' ? 'selected' : ''}>Administrator</option>
          </select>

          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Status</label>
          <select id="swal-edit-status" style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;">
            <option value="Aktif" ${(member.status || 'Aktif') === 'Aktif' ? 'selected' : ''}>Aktif</option>
            <option value="Nonaktif" ${member.status === 'Nonaktif' ? 'selected' : ''}>Nonaktif</option>
          </select>
        </div>
      `,
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#0f62fe',
      preConfirm: () => {
        return {
          class: document.getElementById('swal-edit-class').value.trim(),
          division: document.getElementById('swal-edit-div').value,
          role: document.getElementById('swal-edit-role').value,
          status: document.getElementById('swal-edit-status').value
        };
      }
    });

    if (formValues) {
      let formData = new FormData();
      formData.append('action', 'edit_member');
      formData.append('id', id);
      formData.append('class', formValues.class);
      formData.append('division', formValues.division);
      formData.append('role', formValues.role);
      formData.append('status', formValues.status);

      fetch('admin-members.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          member.class = formValues.class;
          member.division = formValues.division;
          member.role = formValues.role;
          member.status = formValues.status;
          renderMembersTable();
          Swal.fire({
            icon: 'success',
            title: 'Data Diperbarui',
            text: `Data ${member.name} berhasil disimpan.`,
            confirmButtonColor: '#0f62fe'
          });
        }
      });
    }
  }

  function handleDeleteMember(id, name) {
    Swal.fire({
      title: 'Hapus Anggota?',
      text: `Apakah Anda yakin ingin menghapus ${name} dari daftar anggota?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#da1e28',
      cancelButtonColor: '#525252',
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        let formData = new FormData();
        formData.append('action', 'delete_member');
        formData.append('id', id);

        fetch('admin-members.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            usersData = usersData.filter(u => String(u.id) !== String(id));
            renderMembersTable();
            Swal.fire({
              icon: 'success',
              title: 'Berhasil Dihapus',
              text: `${name} telah dihapus.`,
              confirmButtonColor: '#0f62fe'
            });
          }
        });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderMembersTable();
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
