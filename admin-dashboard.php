<?php
$page_title = 'Admin Dasbor - ITC Attendance System';
require_once __DIR__ . '/includes/auth_check.php';
require_role('admin');

$user = get_logged_user();

// Handle AJAX actions (create session / edit log status / export)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'add_session') {
        $name = trim($_POST['name'] ?? '');
        $date = trim($_POST['date'] ?? '');
        $status = trim($_POST['status'] ?? 'active');

        if (!empty($name) && !empty($date)) {
            db_add_session($name, $date, $status);
            echo json_encode(['success' => true]);
            exit();
        }
    } elseif ($action === 'edit_log_status') {
        $log_id = $_POST['logId'] ?? '';
        $new_status = $_POST['status'] ?? '';

        db_update_log_status($log_id, $new_status);
        echo json_encode(['success' => true]);
        exit();
    } elseif ($action === 'edit_session_status') {
        $session_id = $_POST['sessionId'] ?? '';
        $new_status = trim($_POST['status'] ?? 'active');

        if (!empty($session_id) && in_array($new_status, ['active', 'completed', 'inactive'])) {
            db_update_session_status($session_id, $new_status);
            echo json_encode(['success' => true]);
            exit();
        }
        echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        exit();
    } elseif ($action === 'edit_session') {
        $session_id = $_POST['sessionId'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $date = trim($_POST['date'] ?? '');
        $status = trim($_POST['status'] ?? 'active');

        if (!empty($session_id) && !empty($name) && !empty($date)) {
            db_update_session($session_id, $name, $date, $status);
            echo json_encode(['success' => true]);
            exit();
        }
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
        exit();
    }
}

$attendance_logs = db_get_attendance_logs();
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
      <div class="space-y-6 font-sans text-ink">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
          <h1 class="text-[24px] font-light">Dasbor Administrator</h1>
          <div class="flex space-x-2">
            <button 
              type="button" 
              onclick="handleExport()" 
              class="bg-surface-2 hover:bg-[#d0d0d0] text-ink border border-hairline py-[8px] px-[16px] text-[14px] font-normal tracking-[0.16px] flex items-center transition-colors cursor-pointer"
            >
              <i data-lucide="download" class="w-4 h-4 mr-2"></i> Export Data
            </button>
            <button 
              type="button" 
              onclick="handleNewSessionModal()" 
              class="bg-primary hover:bg-blue-hover text-white py-[8px] px-[16px] text-[14px] font-normal tracking-[0.16px] flex items-center transition-colors cursor-pointer"
            >
              <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Sesi Baru
            </button>
          </div>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-hairline">
          <button 
            id="tabLogsBtn"
            onclick="switchTab('logs')" 
            class="px-6 py-3 text-[14px] font-medium tracking-carbon text-ink border-b-2 border-primary focus:outline-none cursor-pointer"
          >
            Log Kehadiran
          </button>
          <button 
            id="tabSessionsBtn"
            onclick="switchTab('sessions')" 
            class="px-6 py-3 text-[14px] font-medium tracking-carbon text-ink-muted hover:text-ink focus:outline-none cursor-pointer"
          >
            Sesi Pertemuan
          </button>
        </div>

        <!-- Content Box -->
        <div class="bg-canvas border border-hairline mt-4">
          <!-- Toolbar -->
          <div class="p-4 border-b border-hairline flex flex-col md:flex-row gap-4 justify-between bg-surface-1">
            <div class="relative w-full md:w-72">
              <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-ink-subtle"></i>
              <input 
                id="searchInput"
                type="text"
                oninput="handleSearchFilterChange()"
                placeholder="Cari nama atau ID..." 
                class="w-full bg-canvas text-[14px] py-2 pl-10 pr-4 border border-hairline focus:outline-none focus:border-primary"
              />
            </div>
            <div class="relative">
              <button 
                id="filterBtn"
                onclick="toggleFilterMenu()"
                class="flex items-center bg-canvas border border-hairline text-ink py-2 px-4 text-[14px] cursor-pointer"
              >
                <i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter
                <span id="filterBadge" class="ml-2 bg-primary text-white text-[11px] px-1.5 py-0.5 hidden">Semua</span>
              </button>

              <div id="filterDropdown" class="absolute right-0 top-full mt-1 bg-canvas border border-hairline shadow-md z-20 min-w-[160px] hidden">
                <!-- Dynamic Filter Options -->
              </div>
            </div>
          </div>

          <!-- Logs Table Container -->
          <div id="logsTableWrapper" class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
              <thead>
                <tr class="border-b border-hairline bg-surface-1">
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">ID</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">Nama Anggota</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">Waktu</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">Status</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink text-right">Aksi</th>
                </tr>
              </thead>
              <tbody id="logsTbody">
                <!-- Rendered dynamically -->
              </tbody>
            </table>
          </div>

          <!-- Sessions Table Container -->
          <div id="sessionsTableWrapper" class="overflow-x-auto hidden">
            <table class="w-full text-left border-collapse min-w-[600px]">
              <thead>
                <tr class="border-b border-hairline bg-surface-1">
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">ID Sesi</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">Nama Pertemuan</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">Tanggal</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink">Status</th>
                  <th class="py-3 px-4 text-[12px] font-semibold text-ink text-right">Aksi</th>
                </tr>
              </thead>
              <tbody id="sessionsTbody">
                <!-- Rendered dynamically -->
              </tbody>
            </table>
          </div>

          <!-- Pagination Bar -->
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
  let logsData = <?php echo json_encode($attendance_logs); ?>;
  let sessionsData = <?php echo json_encode($sessions_list); ?>;
  
  let activeTab = 'logs';
  let searchQuery = '';
  let activeFilter = 'Semua';
  let currentPage = 1;
  const itemsPerPage = 10;

  function switchTab(tab) {
    activeTab = tab;
    currentPage = 1;
    searchQuery = '';
    activeFilter = 'Semua';
    document.getElementById('searchInput').value = '';

    const logsBtn = document.getElementById('tabLogsBtn');
    const sessionsBtn = document.getElementById('tabSessionsBtn');
    const logsWrapper = document.getElementById('logsTableWrapper');
    const sessionsWrapper = document.getElementById('sessionsTableWrapper');

    if (tab === 'logs') {
      logsBtn.className = 'px-6 py-3 text-[14px] font-medium tracking-carbon text-ink border-b-2 border-primary focus:outline-none cursor-pointer';
      sessionsBtn.className = 'px-6 py-3 text-[14px] font-medium tracking-carbon text-ink-muted hover:text-ink focus:outline-none cursor-pointer';
      logsWrapper.classList.remove('hidden');
      sessionsWrapper.classList.add('hidden');
    } else {
      sessionsBtn.className = 'px-6 py-3 text-[14px] font-medium tracking-carbon text-ink border-b-2 border-primary focus:outline-none cursor-pointer';
      logsBtn.className = 'px-6 py-3 text-[14px] font-medium tracking-carbon text-ink-muted hover:text-ink focus:outline-none cursor-pointer';
      sessionsWrapper.classList.remove('hidden');
      logsWrapper.classList.add('hidden');
    }

    updateFilterDropdownMenu();
    renderTableData();
  }

  function toggleFilterMenu() {
    const dd = document.getElementById('filterDropdown');
    dd.classList.toggle('hidden');
  }

  function setFilterOption(option) {
    activeFilter = option;
    currentPage = 1;
    document.getElementById('filterDropdown').classList.add('hidden');
    
    const badge = document.getElementById('filterBadge');
    if (activeFilter !== 'Semua') {
      badge.innerText = activeFilter;
      badge.classList.remove('hidden');
    } else {
      badge.classList.add('hidden');
    }

    renderTableData();
  }

  function updateFilterDropdownMenu() {
    const options = activeTab === 'logs' 
      ? ['Semua', 'Hadir', 'Terlambat', 'Tidak Hadir'] 
      : ['Semua', 'Aktif', 'Tidak Aktif', 'Selesai'];
    const dd = document.getElementById('filterDropdown');
    dd.innerHTML = options.map(opt => `
      <button 
        type="button" 
        onclick="setFilterOption('${opt}')" 
        class="block w-full text-left px-4 py-2.5 text-[13px] hover:bg-surface-1 transition-colors ${activeFilter === opt ? 'text-primary font-medium bg-primary/5' : 'text-ink'}"
      >
        ${opt}
      </button>
    `).join('');
  }

  function handleSearchFilterChange() {
    searchQuery = document.getElementById('searchInput').value.trim().toLowerCase();
    currentPage = 1;
    renderTableData();
  }

  function getFilteredData() {
    const data = activeTab === 'logs' ? logsData : sessionsData;
    return data.filter(item => {
      let matchesSearch = true;
      let matchesFilter = true;

      if (searchQuery) {
        if (activeTab === 'logs') {
          matchesSearch = item.studentName.toLowerCase().includes(searchQuery) || String(item.id).includes(searchQuery);
        } else {
          matchesSearch = item.name.toLowerCase().includes(searchQuery) || `SES-${item.id}`.toLowerCase().includes(searchQuery);
        }
      }

      if (activeFilter !== 'Semua') {
        if (activeTab === 'logs') {
          matchesFilter = item.status === activeFilter;
        } else {
          if (activeFilter === 'Aktif') {
            matchesFilter = item.status === 'active';
          } else if (activeFilter === 'Tidak Aktif') {
            matchesFilter = item.status === 'inactive';
          } else if (activeFilter === 'Selesai') {
            matchesFilter = item.status === 'completed';
          }
        }
      }

      return matchesSearch && matchesFilter;
    });
  }

  function getSessionStatusBadge(status) {
    if (status === 'active') {
      return '<span class="px-2 py-1 text-[12px] font-medium bg-semantic-success/15 text-semantic-success">Aktif</span>';
    } else if (status === 'inactive') {
      return '<span class="px-2 py-1 text-[12px] font-medium bg-semantic-error/10 text-semantic-error">Tidak Aktif</span>';
    } else {
      return '<span class="px-2 py-1 text-[12px] font-medium bg-surface-2 text-ink-muted">Selesai</span>';
    }
  }

  function renderTableData() {
    const filtered = getFilteredData();
    const totalItems = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const startIdx = (currentPage - 1) * itemsPerPage;
    const endIdx = Math.min(startIdx + itemsPerPage, totalItems);
    const paginated = filtered.slice(startIdx, endIdx);

    if (activeTab === 'logs') {
      const tbody = document.getElementById('logsTbody');
      if (paginated.length > 0) {
        tbody.innerHTML = paginated.map(log => `
          <tr class="border-b border-hairline hover:bg-surface-1">
            <td class="py-3 px-4 text-[14px] text-ink-muted">${log.id}</td>
            <td class="py-3 px-4 text-[14px] text-ink">${log.studentName}</td>
            <td class="py-3 px-4 text-[14px] text-ink-muted font-mono">${log.time}</td>
            <td class="py-3 px-4 text-[14px]">
              <span class="px-2 py-1 text-[12px] ${getLogStatusClass(log.status)}">${log.status}</span>
            </td>
            <td class="py-3 px-4 text-right">
              <button onclick="handleEditLogModal(${log.id})" class="text-primary hover:underline text-[12px] cursor-pointer">Edit</button>
            </td>
          </tr>
        `).join('');
      } else {
        tbody.innerHTML = `<tr><td colSpan="5" class="py-8 text-center text-ink-muted text-[14px]">Tidak ada data yang cocok.</td></tr>`;
      }
    } else {
      const tbody = document.getElementById('sessionsTbody');
      if (paginated.length > 0) {
        tbody.innerHTML = paginated.map(s => `
          <tr class="border-b border-hairline hover:bg-surface-1">
            <td class="py-3 px-4 text-[14px] text-ink-muted">SES-${s.id}</td>
            <td class="py-3 px-4 text-[14px] text-ink font-medium">${s.name}</td>
            <td class="py-3 px-4 text-[14px] text-ink-muted">${s.date}</td>
            <td class="py-3 px-4 text-[14px]">
              ${getSessionStatusBadge(s.status)}
            </td>
            <td class="py-3 px-4 text-right">
              <button onclick="handleEditSessionModal('${s.id}')" class="text-primary hover:underline text-[12px] font-medium cursor-pointer">Edit</button>
            </td>
          </tr>
        `).join('');
      } else {
        tbody.innerHTML = `<tr><td colSpan="5" class="py-8 text-center text-ink-muted text-[14px]">Tidak ada sesi yang cocok.</td></tr>`;
      }
    }

    // Update Pagination UI
    document.getElementById('paginationInfo').innerText = totalItems > 0 
      ? `Menampilkan ${startIdx + 1}-${endIdx} dari ${totalItems} data` 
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

  function changePage(page) {
    currentPage = page;
    renderTableData();
  }

  function getLogStatusClass(status) {
    switch (status) {
      case 'Hadir': return 'bg-semantic-success/10 text-semantic-success';
      case 'Terlambat': return 'bg-semantic-warning/10 text-semantic-warning';
      case 'Tidak Hadir': return 'bg-semantic-error/10 text-semantic-error';
      default: return 'bg-surface-2 text-ink-muted';
    }
  }

  function handleExport() {
    let csvContent = '';
    if (activeTab === 'logs') {
      csvContent = 'ID,Nama Anggota,Waktu,Status\n';
      getFilteredData().forEach(log => {
        csvContent += `${log.id},"${log.studentName}",${log.time},${log.status}\n`;
      });
    } else {
      csvContent = 'ID Sesi,Nama Pertemuan,Tanggal,Status\n';
      getFilteredData().forEach(s => {
        let label = 'Selesai';
        if (s.status === 'active') label = 'Aktif';
        else if (s.status === 'inactive') label = 'Tidak Aktif';
        csvContent += `SES-${s.id},"${s.name}",${s.date},${label}\n`;
      });
    }

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = activeTab === 'logs' ? 'log_kehadiran.csv' : 'sesi_pertemuan.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

    Swal.fire({
      icon: 'success',
      title: 'Export Berhasil',
      text: `Data ${activeTab === 'logs' ? 'log kehadiran' : 'sesi pertemuan'} berhasil diunduh.`,
      confirmButtonColor: '#0f62fe'
    });
  }

  async function handleNewSessionModal() {
    const { value: formValues } = await Swal.fire({
      title: 'Buat Sesi Baru',
      html: `
        <div style="text-align:left;">
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Nama Pertemuan</label>
          <input id="swal-session-name" type="text" placeholder="Contoh: Pertemuan Rutin 5" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Tanggal</label>
          <input id="swal-session-date" type="date" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Status Sesi</label>
          <select id="swal-session-status"
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;">
            <option value="active">Aktif</option>
            <option value="inactive">Tidak Aktif</option>
            <option value="completed">Selesai</option>
          </select>
        </div>
      `,
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#0f62fe',
      preConfirm: () => {
        const name = document.getElementById('swal-session-name').value.trim();
        const date = document.getElementById('swal-session-date').value;
        const status = document.getElementById('swal-session-status').value;
        if (!name || !date) {
          Swal.showValidationMessage('Nama dan tanggal wajib diisi');
          return false;
        }
        return { name, date, status };
      }
    });

    if (formValues) {
      let formData = new FormData();
      formData.append('action', 'add_session');
      formData.append('name', formValues.name);
      formData.append('date', formValues.date);
      formData.append('status', formValues.status);

      fetch('admin-dashboard.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          sessionsData.unshift({
            id: String(sessionsData.length + 1),
            name: formValues.name,
            date: formValues.date,
            status: formValues.status
          });
          renderTableData();
          Swal.fire({
            icon: 'success',
            title: 'Sesi Dibuat',
            text: `Sesi "${formValues.name}" berhasil ditambahkan.`,
            confirmButtonColor: '#0f62fe'
          });
        }
      });
    }
  }

  async function handleEditSessionModal(sessionId) {
    const session = sessionsData.find(s => String(s.id) === String(sessionId));
    if (!session) return;

    const { value: formValues } = await Swal.fire({
      title: 'Edit Sesi Pertemuan',
      html: `
        <div style="text-align:left;">
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Nama Pertemuan</label>
          <input id="swal-edit-session-name" type="text" value="${session.name.replace(/"/g, '&quot;')}" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Tanggal</label>
          <input id="swal-edit-session-date" type="date" value="${session.date}" 
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;margin-bottom:16px;" />
          
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Status Sesi</label>
          <select id="swal-edit-session-status"
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;">
            <option value="active" ${session.status === 'active' ? 'selected' : ''}>Aktif</option>
            <option value="inactive" ${session.status === 'inactive' ? 'selected' : ''}>Tidak Aktif</option>
            <option value="completed" ${session.status === 'completed' ? 'selected' : ''}>Selesai</option>
          </select>
        </div>
      `,
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan Perubahan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#0f62fe',
      preConfirm: () => {
        const name = document.getElementById('swal-edit-session-name').value.trim();
        const date = document.getElementById('swal-edit-session-date').value;
        const status = document.getElementById('swal-edit-session-status').value;
        if (!name || !date) {
          Swal.showValidationMessage('Nama dan tanggal wajib diisi');
          return false;
        }
        return { name, date, status };
      }
    });

    if (formValues) {
      let formData = new FormData();
      formData.append('action', 'edit_session');
      formData.append('sessionId', sessionId);
      formData.append('name', formValues.name);
      formData.append('date', formValues.date);
      formData.append('status', formValues.status);

      fetch('admin-dashboard.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          session.name = formValues.name;
          session.date = formValues.date;
          session.status = formValues.status;
          renderTableData();
          Swal.fire({
            icon: 'success',
            title: 'Sesi Diperbarui',
            text: `Sesi "${formValues.name}" berhasil diperbarui.`,
            confirmButtonColor: '#0f62fe'
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: data.message || 'Gagal memperbarui sesi.',
            confirmButtonColor: '#0f62fe'
          });
        }
      })
      .catch(err => {
        console.error(err);
        Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', text: 'Koneksi gagal.', confirmButtonColor: '#0f62fe' });
      });
    }
  }

  async function handleEditLogModal(logId) {
    const log = logsData.find(l => String(l.id) === String(logId));
    if (!log) return;

    const { value: newStatus } = await Swal.fire({
      title: 'Edit Status Kehadiran',
      html: `
        <div style="text-align:left;">
          <p style="font-size:14px;color:#161616;margin-bottom:16px;">Anggota: <strong>${log.studentName}</strong></p>
          <label style="display:block;font-size:12px;color:#525252;margin-bottom:4px;">Status</label>
          <select id="swal-log-status"
            style="width:100%;padding:11px 16px;border:none;border-bottom:1px solid #e0e0e0;font-size:14px;background:#f4f4f4;outline:none;">
            <option value="Hadir" ${log.status === 'Hadir' ? 'selected' : ''}>Hadir</option>
            <option value="Terlambat" ${log.status === 'Terlambat' ? 'selected' : ''}>Terlambat</option>
            <option value="Tidak Hadir" ${log.status === 'Tidak Hadir' ? 'selected' : ''}>Tidak Hadir</option>
          </select>
        </div>
      `,
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#0f62fe',
      preConfirm: () => {
        return document.getElementById('swal-log-status').value;
      }
    });

    if (newStatus) {
      let formData = new FormData();
      formData.append('action', 'edit_log_status');
      formData.append('logId', logId);
      formData.append('status', newStatus);

      fetch('admin-dashboard.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          log.status = newStatus;
          renderTableData();
          Swal.fire({
            icon: 'success',
            title: 'Status Diperbarui',
            text: `Status ${log.studentName} diubah menjadi "${newStatus}".`,
            confirmButtonColor: '#0f62fe'
          });
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    updateFilterDropdownMenu();
    renderTableData();
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
