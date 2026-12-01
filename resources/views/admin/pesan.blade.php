<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Pesan Masuk — TRENDUP Admin</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/admin/ulasan.css') }}" rel="stylesheet">
<style>
.message-subject-admin{font-weight:700;color:var(--jet);max-width:220px;}
.message-preview-admin{
  max-width:340px;color:#444;font-size:13px;line-height:1.5;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
  cursor:pointer;
}
.message-preview-admin:hover{color:var(--jet);text-decoration:underline;}
.modal-content{border:2px solid var(--jet);border-radius:18px;}
.modal-header{border-bottom:2px solid var(--jet);}
.modal-title{font-family:'Anton',sans-serif;text-transform:uppercase;letter-spacing:.5px;}
.message-detail-meta{
  display:grid;grid-template-columns:100px 1fr;gap:8px 14px;font-size:13px;
  padding:14px 16px;background:var(--soft-gray);border-radius:12px;margin-bottom:16px;
}
.message-detail-meta .label{color:var(--cool-gray);font-weight:700;text-transform:uppercase;font-size:11px;letter-spacing:.4px;}
.message-detail-meta .value{font-weight:600;color:var(--jet);word-break:break-word;}
.message-detail-body{
  background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:16px;
  font-size:14px;line-height:1.65;color:var(--jet);white-space:pre-wrap;word-break:break-word;
}
</style>
</head>
<body>

<div class="admin-layout">

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">TREND<span>UP</span> <span style="font-size:12px;color:var(--cool-gray);display:block;letter-spacing:2px;margin-top:2px;">ADMIN PANEL</span></div>

    <span class="sidebar-section-label">Menu Utama</span>
    <ul class="sidebar-nav">
      <li><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li><a href="{{ route('admin.produk') }}"><i class="fa-solid fa-box"></i> Produk</a></li>
      <li><a href="{{ route('admin.kategori') }}"><i class="fa-solid fa-tags"></i> Kategori</a></li>
      <li>
        <a href="{{ route('admin.pesanan') }}">
          <i class="fa-solid fa-receipt"></i> Pesanan
          @if($pendingOrdersBadge > 0)
          <span class="badge rounded-pill" style="background:var(--lime);color:var(--jet);font-size:10px;margin-left:auto;">{{ $pendingOrdersBadge }}</span>
          @endif
        </a>
      </li>
      <li><a href="{{ route('admin.pelanggan') }}"><i class="fa-solid fa-users"></i> Pelanggan</a></li>
      <li><a href="{{ route('admin.ulasan') }}"><i class="fa-solid fa-star"></i> Ulasan</a></li>
      <li><a href="{{ route('admin.pesan') }}" class="active"><i class="fa-solid fa-envelope"></i> Pesan Masuk</a></li>
      <li><a href="{{ route('admin.laporan') }}"><i class="fa-solid fa-chart-line"></i> Laporan Penjualan</a></li>
    </ul>

    <span class="sidebar-section-label">Lainnya</span>
    <ul class="sidebar-nav">
      <li><a href="{{ route('admin.pengaturan') }}"><i class="fa-solid fa-gear"></i> Pengaturan</a></li>
      <li><a href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website</a></li>
    </ul>

    <div class="sidebar-bottom">
      <div class="admin-mini">
        <div class="admin-avatar">A</div>
        <div>
          <div class="admin-name">Admin TRENDUP</div>
          <div class="admin-role">admin@trendup.com</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
      </form>
    </div>
  </aside>

  <div class="main-content">
    <div class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
        <h1>Pesan Masuk</h1>
      </div>
      <span class="badge rounded-pill" id="totalMessagesBadge" style="background:var(--jet);color:var(--lime);font-size:12px;padding:8px 14px;"></span>
    </div>

    <div class="content-pad">

      <div class="filter-bar">
        <input type="text" class="search-input-admin" id="searchInput" placeholder="Cari nama, email, subjek, atau isi pesan...">

        <div class="custom-select-wrap" data-target="pageSizeSelect">
          <button type="button" class="custom-select-toggle"><span>10 / halaman</span><i class="fa-solid fa-chevron-down"></i></button>
          <ul class="custom-select-menu"></ul>
        </div>
        <select class="select-admin" id="pageSizeSelect" style="display:none;">
          <option value="5">5 / halaman</option>
          <option value="10" selected>10 / halaman</option>
          <option value="20">20 / halaman</option>
        </select>
      </div>

      <div class="panel">
        <div style="overflow-x:auto;">
          <table class="table-trendup">
            <thead>
              <tr>
                <th>No</th>
                <th class="sortable" data-sort="name">Pengirim <i class="fa-solid fa-sort sort-icon"></i></th>
                <th class="sortable" data-sort="subject">Subjek <i class="fa-solid fa-sort sort-icon"></i></th>
                <th>Pesan</th>
                <th class="sortable" data-sort="date">Tanggal <i class="fa-solid fa-sort sort-icon"></i></th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="messagesTableBody"></tbody>
          </table>
        </div>
        <div class="pagination-bar">
          <span id="showingInfo"></span>
          <div class="pagination-controls" id="paginationControls"></div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="messageDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalSubject">Detail Pesan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="message-detail-meta">
          <span class="label">Pengirim</span><span class="value" id="detailName"></span>
          <span class="label">Email</span><span class="value"><a id="detailEmailLink" href="#" style="color:var(--jet);text-decoration:underline;"></a></span>
          <span class="label">Subjek</span><span class="value" id="detailSubject"></span>
          <span class="label">Dikirim</span><span class="value" id="detailDate"></span>
        </div>
        <div class="message-detail-body" id="detailMessage"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--soft-gray);">
        <a id="detailReplyBtn" href="#" class="btn btn-dark btn-sm fw-bold px-3" style="border-radius:999px;">
          <i class="fa-solid fa-reply me-1"></i> Balas via Email
        </a>
        <button type="button" id="detailDeleteBtn" class="btn btn-outline-danger btn-sm fw-bold px-3" style="border-radius:999px;">
          <i class="fa-solid fa-trash me-1"></i> Hapus
        </button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let messages = @json($messagesData);

let currentPage = 1;
let pageSize = 10;
let sortKey = "date";
let sortDir = "desc";
let activeModalId = null;

const detailModalEl = document.getElementById("messageDetailModal");
const detailModal = new bootstrap.Modal(detailModalEl);

function escapeHtml(value){
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function initials(name){
  return String(name || "?").trim().split(/\s+/).map(w => w[0] || "").join("").substring(0,2).toUpperCase() || "?";
}

function getFilteredSorted(){
  const search = document.getElementById("searchInput").value.toLowerCase().trim();

  let result = messages.filter(m => {
    if(!search) return true;
    return (
      String(m.name || "").toLowerCase().includes(search) ||
      String(m.email || "").toLowerCase().includes(search) ||
      String(m.subject || "").toLowerCase().includes(search) ||
      String(m.message || "").toLowerCase().includes(search)
    );
  });

  result.sort((a,b) => {
    let valA = a[sortKey] ?? "";
    let valB = b[sortKey] ?? "";
    if(typeof valA === "string") valA = valA.toLowerCase();
    if(typeof valB === "string") valB = valB.toLowerCase();
    if(valA < valB) return sortDir === "asc" ? -1 : 1;
    if(valA > valB) return sortDir === "asc" ? 1 : -1;
    return 0;
  });

  return result;
}

function renderTable(){
  const filtered = getFilteredSorted();
  const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
  if(currentPage > totalPages) currentPage = totalPages;

  const start = (currentPage - 1) * pageSize;
  const pageItems = filtered.slice(start, start + pageSize);

  document.getElementById("totalMessagesBadge").textContent = `${messages.length} Pesan`;

  const tbody = document.getElementById("messagesTableBody");
  if(pageItems.length === 0){
    tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesan masuk.</td></tr>`;
  } else {
    tbody.innerHTML = pageItems.map((m, i) => `
      <tr>
        <td>${start + i + 1}</td>
        <td>
          <div class="d-flex align-items-center gap-3">
            <div class="customer-avatar">${escapeHtml(initials(m.name))}</div>
            <div>
              <div class="customer-name">${escapeHtml(m.name)}</div>
              <div class="customer-email">${escapeHtml(m.email)}</div>
            </div>
          </div>
        </td>
        <td><div class="message-subject-admin">${escapeHtml(m.subject)}</div></td>
        <td>
          <div class="message-preview-admin" onclick="openMessage(${m.id})" title="Klik untuk baca pesan lengkap">${escapeHtml(m.message)}</div>
        </td>
        <td style="white-space:nowrap;">${escapeHtml(m.date_label)}</td>
        <td style="white-space:nowrap;">
          <button class="action-btn me-1" onclick="openMessage(${m.id})" title="Baca pesan">
            <i class="fa-solid fa-eye"></i>
          </button>
          <button class="action-btn danger" onclick="deleteMessage(${m.id})" title="Hapus pesan">
            <i class="fa-solid fa-trash"></i>
          </button>
        </td>
      </tr>
    `).join("");
  }

  document.getElementById("showingInfo").textContent =
    filtered.length === 0
      ? "Tidak ada data"
      : `Menampilkan ${start + 1}-${Math.min(start + pageSize, filtered.length)} dari ${filtered.length} pesan`;

  renderPagination(totalPages);
  updateSortIcons();
}

function renderPagination(totalPages){
  const container = document.getElementById("paginationControls");
  let html = `<button class="page-btn" onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? "disabled" : ""}><i class="fa-solid fa-chevron-left"></i></button>`;

  for(let i = 1; i <= totalPages; i++){
    if(totalPages > 7 && (i > 2 && i < totalPages - 1 && Math.abs(i - currentPage) > 1)){
      if(i === 3 || i === totalPages - 2) html += `<span class="page-btn" style="border:none;">...</span>`;
      continue;
    }
    html += `<button class="page-btn ${i === currentPage ? "active" : ""}" onclick="goToPage(${i})">${i}</button>`;
  }

  html += `<button class="page-btn" onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? "disabled" : ""}><i class="fa-solid fa-chevron-right"></i></button>`;
  container.innerHTML = html;
}

function goToPage(page){
  currentPage = page;
  renderTable();
}

function updateSortIcons(){
  document.querySelectorAll("th.sortable").forEach(th => {
    const key = th.dataset.sort;
    const icon = th.querySelector(".sort-icon");
    th.classList.remove("sort-active");
    icon.className = "fa-solid fa-sort sort-icon";
    if(key === sortKey){
      th.classList.add("sort-active");
      icon.className = sortDir === "asc" ? "fa-solid fa-sort-up sort-icon" : "fa-solid fa-sort-down sort-icon";
    }
  });
}

function openMessage(id){
  const m = messages.find(x => x.id === id);
  if(!m) return;

  activeModalId = id;
  document.getElementById("detailModalSubject").textContent = m.subject || "Detail Pesan";
  document.getElementById("detailName").textContent = m.name;
  const emailLink = document.getElementById("detailEmailLink");
  emailLink.textContent = m.email;
  emailLink.href = `mailto:${m.email}`;
  document.getElementById("detailSubject").textContent = m.subject;
  document.getElementById("detailDate").textContent = m.date_label;
  document.getElementById("detailMessage").textContent = m.message;

  const replyBtn = document.getElementById("detailReplyBtn");
  replyBtn.href = `mailto:${encodeURIComponent(m.email)}?subject=${encodeURIComponent("Re: " + (m.subject || ""))}`;

  detailModal.show();
}

document.getElementById("detailDeleteBtn").addEventListener("click", () => {
  if(activeModalId !== null){
    deleteMessage(activeModalId, true);
  }
});

async function deleteMessage(id, closeModalOnSuccess = false){
  const m = messages.find(x => x.id === id);
  if(!m) return;
  if(!confirm(`Hapus pesan dari "${m.name}" dengan subjek "${m.subject}"? Tindakan ini tidak dapat dibatalkan.`)) return;

  try {
    const res = await fetch(`/admin/pesan/${id}`, {
      method: "DELETE",
      headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" },
    });
    const data = await res.json();

    if(!res.ok){
      alert(data.message || "Gagal menghapus pesan.");
      return;
    }

    messages = messages.filter(x => x.id !== id);
    if(closeModalOnSuccess){
      detailModal.hide();
      activeModalId = null;
    }
    renderTable();
  } catch(err){
    alert("Gagal menghapus pesan. Coba lagi.");
  }
}

document.querySelectorAll("th.sortable").forEach(th => {
  th.addEventListener("click", () => {
    const key = th.dataset.sort;
    if(sortKey === key){
      sortDir = sortDir === "asc" ? "desc" : "asc";
    } else {
      sortKey = key;
      sortDir = "asc";
    }
    currentPage = 1;
    renderTable();
  });
});

document.getElementById("searchInput").addEventListener("input", () => { currentPage = 1; renderTable(); });
document.getElementById("pageSizeSelect").addEventListener("change", (e) => {
  pageSize = parseInt(e.target.value, 10);
  currentPage = 1;
  renderTable();
});

function initCustomSelects(){
  document.querySelectorAll(".custom-select-wrap").forEach(wrap => {
    const selectId = wrap.dataset.target;
    const select = document.getElementById(selectId);
    if(!select) return;
    const toggle = wrap.querySelector(".custom-select-toggle");
    const label = toggle.querySelector("span");
    const menu = wrap.querySelector(".custom-select-menu");

    menu.innerHTML = Array.from(select.options).map(opt =>
      `<li data-value="${opt.value}" class="${opt.selected ? "active" : ""}">${opt.textContent}</li>`
    ).join("");
    label.textContent = select.options[select.selectedIndex]?.textContent || "";

    toggle.addEventListener("click", (e) => {
      e.stopPropagation();
      document.querySelectorAll(".custom-select-wrap.open").forEach(w => { if(w !== wrap) w.classList.remove("open"); });
      wrap.classList.toggle("open");
    });

    menu.querySelectorAll("li").forEach(li => {
      li.addEventListener("click", () => {
        select.value = li.dataset.value;
        menu.querySelectorAll("li").forEach(el => el.classList.remove("active"));
        li.classList.add("active");
        label.textContent = li.textContent;
        wrap.classList.remove("open");
        select.dispatchEvent(new Event("change", { bubbles: true }));
      });
    });
  });

  document.addEventListener("click", () => {
    document.querySelectorAll(".custom-select-wrap.open").forEach(w => w.classList.remove("open"));
  });
}

renderTable();
initCustomSelects();
</script>
</body>
</html>
