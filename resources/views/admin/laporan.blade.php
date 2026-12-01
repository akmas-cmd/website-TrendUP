<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Laporan Penjualan — TRENDUP Admin</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/admin/laporan.css') }}" rel="stylesheet">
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
      <li><a href="{{ route('admin.pesan') }}"><i class="fa-solid fa-envelope"></i> Pesan Masuk</a></li>
      <li><a href="{{ route('admin.laporan') }}" class="active"><i class="fa-solid fa-chart-line"></i> Laporan Penjualan</a></li>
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
        <h1>Laporan Penjualan</h1>
      </div>
      <button class="btn-export" onclick="exportReport()"><i class="fa-solid fa-download"></i> Export CSV</button>
    </div>

    <div class="content-pad">

      <div class="generate-card">
        <div class="generate-head">
          <div class="generate-head-top">
            <div>
              <h3>Buat Laporan Baru</h3>
              <p>Pilih rentang tanggal dan kategori untuk melihat statistik atau menyimpan laporan.</p>
            </div>
            <div class="range-presets" id="rangePresets">
              <button type="button" class="range-preset-btn" data-preset="7d">7 Hari</button>
              <button type="button" class="range-preset-btn active" data-preset="30d">30 Hari</button>
              <button type="button" class="range-preset-btn" data-preset="3m">3 Bulan</button>
              <button type="button" class="range-preset-btn" data-preset="1y">1 Tahun</button>
              <button type="button" class="range-preset-btn" data-preset="all">Semua</button>
            </div>
          </div>
        </div>
        <div class="generate-form">
          <div class="field">
            <label class="form-label-trendup">Dari Tanggal</label>
            <div class="date-field-wrap">
              <input type="date" class="form-control-trendup" id="startDate">
              <i class="fa-solid fa-calendar-days date-icon"></i>
            </div>
          </div>
          <div class="field">
            <label class="form-label-trendup">Sampai Tanggal</label>
            <div class="date-field-wrap">
              <input type="date" class="form-control-trendup" id="endDate">
              <i class="fa-solid fa-calendar-days date-icon"></i>
            </div>
          </div>
          <div class="field">
            <label class="form-label-trendup">Kategori</label>
            <div class="custom-select-wrap select-wrap-form" data-target="reportCategory">
              <button type="button" class="custom-select-toggle"><span>Semua Kategori</span><i class="fa-solid fa-chevron-down"></i></button>
              <ul class="custom-select-menu"></ul>
            </div>
            <select class="form-control-trendup" id="reportCategory" style="display:none;">
              <option value="">Semua Kategori</option>
              @foreach($categoriesData as $catLabel)
                <option>{{ $catLabel }}</option>
              @endforeach
            </select>
          </div>
          <button class="btn-generate" onclick="generateReport()"><i class="fa-solid fa-plus"></i> Buat Laporan</button>
        </div>
        <div class="error-msg" id="dateError">Tanggal mulai tidak boleh lebih besar dari tanggal akhir.</div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
          <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value" id="statRevenue" style="font-size:22px;">Rp 0</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-receipt"></i></div>
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-value" id="statOrders">0</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-label">Rata-rata / Pesanan</div>
            <div class="stat-value" id="statAvg" style="font-size:20px;">Rp 0</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <div class="stat-label">Produk Terjual</div>
            <div class="stat-value" id="statUnits">0</div>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-7">
          <div class="panel">
            <div class="panel-head">
              <div>
                <h3 id="chartTitle">Grafik Pendapatan</h3>
                <span class="chart-subtitle" id="chartSubtitle"></span>
              </div>
              <div class="chart-controls">
                <div class="custom-select-wrap" id="chartCategoryWrap" data-target="chartCategory" style="min-width:155px;">
                  <button type="button" class="custom-select-toggle"><span>Semua Kategori</span><i class="fa-solid fa-chevron-down"></i></button>
                  <ul class="custom-select-menu"></ul>
                </div>
                <select id="chartCategory" style="display:none;">
                  <option value="">Semua Kategori</option>
                  @foreach($categoriesData as $catLabel)
                    <option>{{ $catLabel }}</option>
                  @endforeach
                </select>
                <div class="chart-period-tabs" id="chartPeriodTabs" role="tablist" aria-label="Filter periode grafik">
                  <button type="button" class="chart-period-btn" data-granularity="day">Harian</button>
                  <button type="button" class="chart-period-btn active" data-granularity="week">Mingguan</button>
                  <button type="button" class="chart-period-btn" data-granularity="month">Bulanan</button>
                </div>
                <div class="chart-month-tabs" id="chartMonthRangeTabs" role="tablist" aria-label="Rentang bulan" hidden>
                  <button type="button" class="chart-month-btn active" data-months="6">6 Bulan</button>
                  <button type="button" class="chart-month-btn" data-months="12">12 Bulan</button>
                </div>
              </div>
            </div>
            <div class="chart-canvas-wrap">
              <canvas id="revenueChart"></canvas>
              <div class="empty-chart" id="chartEmpty" hidden>
                <i class="fa-solid fa-chart-column"></i>
                <span>Tidak ada data pendapatan pada periode dan kategori ini.</span>
              </div>
            </div>
            <div class="chart-summary-strip" id="chartSummary"></div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="panel">
            <div class="panel-head">
              <div>
                <h3>Produk Terlaris</h3>
                <span class="chart-subtitle" id="topProductsSubtitle">Klik produk untuk lihat rincian tanggal & pesanan</span>
              </div>
              <span class="result-count" id="topProductsMeta"></span>
            </div>
            <div class="top-products-list" id="topProductsList"></div>
          </div>
        </div>
      </div>

      <div class="panel mb-4">
        <div class="panel-head">
          <h3>Detail Transaksi</h3>
          <span class="result-count" id="transCount"></span>
        </div>
        <div style="overflow-x:auto;">
          <table class="table-trendup">
            <thead>
              <tr>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Item</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody id="transactionsBody"></tbody>
          </table>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">
          <h3>Riwayat Laporan Dibuat</h3>
        </div>
        <div style="overflow-x:auto;">
          <table class="table-trendup">
            <thead>
              <tr>
                <th>Periode</th>
                <th>Kategori</th>
                <th>Total Pendapatan</th>
                <th>Jumlah Pesanan</th>
                <th>Dibuat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="savedReportsBody"></tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const allTransactions = @json($transactionsData);
let savedReports = @json($savedReportsData);

let chartGranularity = "week";
let chartMonthRange = 6;
let revenueChartInstance = null;
let isSyncingCategory = false;

function formatRupiah(num){ return "Rp " + Math.round(num).toLocaleString("id-ID"); }

function formatCompactRupiah(num){
  if(num >= 1000000000){
    const v = (num / 1000000000).toFixed(1).replace(/\.0$/, "").replace(".", ",");
    return "Rp " + v + "M";
  }
  if(num >= 1000000){
    const v = (num / 1000000).toFixed(1).replace(/\.0$/, "").replace(".", ",");
    return "Rp " + v + "jt";
  }
  if(num >= 1000){
    return "Rp " + Math.round(num / 1000) + "rb";
  }
  return "Rp " + num;
}

function parseLocalDate(dateStr){
  const [y, m, d] = dateStr.split("-").map(Number);
  return new Date(y, m - 1, d);
}

function toYmd(date){
  const y = date.getFullYear();
  const m = String(date.getMonth() + 1).padStart(2, "0");
  const d = String(date.getDate()).padStart(2, "0");
  return `${y}-${m}-${d}`;
}

function formatDateLabel(dateStr){
  const d = parseLocalDate(dateStr);
  return d.toLocaleDateString("id-ID", {day:"numeric", month:"short"});
}

function formatDateFull(dateStr){
  const d = parseLocalDate(dateStr);
  return d.toLocaleDateString("id-ID", {day:"numeric", month:"short", year:"numeric"});
}

function escapeHtml(str){
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function getFilteredTransactions(start, end, cat){
  return allTransactions.filter(t => {
    const inRange = t.date >= start && t.date <= end;
    const matchCat = !cat || t.cat === cat;
    return inRange && matchCat;
  });
}

function countTransactionUnits(t){
  if(Array.isArray(t.itemDetails) && t.itemDetails.length){
    return t.itemDetails.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
  }
  if(!t.items) return 0;
  return t.items.split(",").reduce((sum, raw) => {
    const match = raw.trim().match(/\sx(\d+)$/i);
    return sum + (match ? Number(match[1]) : 1);
  }, 0);
}

function buildChartBuckets(anchorStr, cat, granularity){
  const anchorDate = anchorStr ? parseLocalDate(anchorStr) : new Date();
  const buckets = [];
  const catFiltered = allTransactions.filter(t => !cat || t.cat === cat);

  if(granularity === "day"){
    // 7 hari kebelakang (anchorDate - 6 hari s/d anchorDate)
    for(let i = 6; i >= 0; i--){
      const d = new Date(anchorDate.getFullYear(), anchorDate.getMonth(), anchorDate.getDate() - i);
      const key = toYmd(d);
      buckets.push({
        key,
        startYmd: key,
        endYmd: key,
        label: d.toLocaleDateString("id-ID", {day:"numeric", month:"short"}),
        fullLabel: d.toLocaleDateString("id-ID", {weekday:"long", day:"numeric", month:"short", year:"numeric"}),
        revenue: 0, orders: 0, units: 0, catTotals: {},
      });
    }
  } else if(granularity === "week"){
    // 4 minggu kebelakang (4 blok @ 7 hari berakhir di anchorDate)
    for(let w = 3; w >= 0; w--){
      const wEnd = new Date(anchorDate.getFullYear(), anchorDate.getMonth(), anchorDate.getDate() - (w * 7));
      const wStart = new Date(wEnd.getFullYear(), wEnd.getMonth(), wEnd.getDate() - 6);
      const startYmd = toYmd(wStart);
      const endYmd = toYmd(wEnd);
      const sLbl = wStart.toLocaleDateString("id-ID", {day:"numeric", month:"short"});
      const eLbl = wEnd.toLocaleDateString("id-ID", {day:"numeric", month:"short"});
      const sameMonth = wStart.getMonth() === wEnd.getMonth() && wStart.getFullYear() === wEnd.getFullYear();
      const shortLabel = sameMonth
        ? `${wStart.getDate()}–${wEnd.getDate()} ${wEnd.toLocaleDateString("id-ID", {month:"short"})}`
        : `${sLbl}–${eLbl}`;
      buckets.push({
        key: startYmd,
        startYmd,
        endYmd,
        label: shortLabel,
        fullLabel: `Minggu (${sLbl} – ${eLbl} ${wEnd.getFullYear()})`,
        revenue: 0, orders: 0, units: 0, catTotals: {},
      });
    }
  } else {
    // 6 atau 12 bulan kebelakang (berakhir di bulan anchorDate)
    for(let m = chartMonthRange - 1; m >= 0; m--){
      const d = new Date(anchorDate.getFullYear(), anchorDate.getMonth() - m, 1);
      const y = d.getFullYear();
      const mo = String(d.getMonth() + 1).padStart(2, "0");
      const lastDay = new Date(y, d.getMonth() + 1, 0).getDate();
      const key = `${y}-${mo}`;
      buckets.push({
        key,
        startYmd: `${key}-01`,
        endYmd: `${key}-${String(lastDay).padStart(2, "0")}`,
        label: d.toLocaleDateString("id-ID", {month:"short", year:"2-digit"}),
        fullLabel: d.toLocaleDateString("id-ID", {month:"long", year:"numeric"}),
        revenue: 0, orders: 0, units: 0, catTotals: {},
      });
    }
  }

  catFiltered.forEach(t => {
    const target = buckets.find(b => t.date >= b.startYmd && t.date <= b.endYmd);
    if(!target) return;
    target.revenue += Number(t.total) || 0;
    target.orders += 1;
    target.units += countTransactionUnits(t);
    const catName = t.cat || "Lainnya";
    target.catTotals[catName] = (target.catTotals[catName] || 0) + (Number(t.total) || 0);
  });

  return buckets;
}

function renderRevenueChart(anchorStr, cat){
  const canvas = document.getElementById("revenueChart");
  const emptyEl = document.getElementById("chartEmpty");
  const summaryEl = document.getElementById("chartSummary");
  const subtitleEl = document.getElementById("chartSubtitle");

  const buckets = buildChartBuckets(anchorStr, cat, chartGranularity);
  const firstBucket = buckets[0];
  const lastBucket = buckets[buckets.length - 1];
  const rangeDesc = chartGranularity === "day"
    ? `7 Hari Terakhir (${formatDateFull(firstBucket.startYmd)} – ${formatDateFull(lastBucket.endYmd)})`
    : (chartGranularity === "week"
      ? `4 Minggu Terakhir (${formatDateFull(firstBucket.startYmd)} – ${formatDateFull(lastBucket.endYmd)})`
      : `${chartMonthRange} Bulan Terakhir (${firstBucket.label} – ${lastBucket.label})`);
  const catLabel = cat || "Semua Kategori";
  subtitleEl.textContent = `${rangeDesc} • ${catLabel}`;

  // Selalu tampilkan grafik & label waktu meski semua data bernilai 0
  canvas.style.display = "block";
  emptyEl.hidden = true;

  const maxRevenue = Math.max(...buckets.map(b => b.revenue), 0);
  const peakBucket = buckets.reduce((best, b) => (b.revenue > best.revenue ? b : best), buckets[0]);
  const totalRevenue = buckets.reduce((sum, b) => sum + b.revenue, 0);
  const totalOrders = buckets.reduce((sum, b) => sum + b.orders, 0);
  const totalUnits = buckets.reduce((sum, b) => sum + b.units, 0);
  const avgPerBucket = buckets.length ? Math.round(totalRevenue / buckets.length) : 0;
  const avgPerBucketOrders = buckets.length ? (totalOrders / buckets.length).toFixed(1).replace(/\.0$/, "") : "0";
  const unitNoun = chartGranularity === "month" ? "Bulan" : (chartGranularity === "week" ? "Minggu" : "Hari");

  summaryEl.innerHTML = `
    <div class="chart-summary-item">
      <div class="cs-label">${unitNoun} Tertinggi</div>
      <div class="cs-value">${formatRupiah(peakBucket.revenue)}</div>
      <div class="cs-sub" title="${escapeHtml(peakBucket.fullLabel)}">${maxRevenue > 0 ? `${escapeHtml(peakBucket.label)} (${peakBucket.orders} pesanan)` : "Belum ada transaksi"}</div>
    </div>
    <div class="chart-summary-item">
      <div class="cs-label">Rata-rata / ${unitNoun}</div>
      <div class="cs-value">${formatRupiah(avgPerBucket)}</div>
      <div class="cs-sub">${avgPerBucketOrders} pesanan / ${unitNoun.toLowerCase()}</div>
    </div>
    <div class="chart-summary-item">
      <div class="cs-label">Total Periode</div>
      <div class="cs-value">${formatRupiah(totalRevenue)}</div>
      <div class="cs-sub">${totalOrders} transaksi • ${totalUnits} pcs</div>
    </div>
  `;

  if(typeof window.Chart === "undefined"){
    return;
  }

  const labels = buckets.map(b => b.label);
  const values = buckets.map(b => b.revenue);
  const bgColors = buckets.map(b => (maxRevenue > 0 && b.key === peakBucket.key) ? "#111111" : "#222222");

  if(revenueChartInstance){
    revenueChartInstance.destroy();
  }

  revenueChartInstance = new Chart(canvas.getContext("2d"), {
    type: "bar",
    data: {
      labels,
      datasets: [{
        label: "Pendapatan",
        data: values,
        backgroundColor: bgColors,
        hoverBackgroundColor: "#C6FF00",
        hoverBorderColor: "#111111",
        hoverBorderWidth: 2,
        borderRadius: 8,
        borderSkipped: false,
        categoryPercentage: 0.85,
        barPercentage: 0.9,
        maxBarThickness: 34,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: "index",
        intersect: false,
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: "#111111",
          titleColor: "#C6FF00",
          bodyColor: "#FFFFFF",
          padding: 12,
          cornerRadius: 12,
          displayColors: false,
          titleFont: { family: "'Work Sans', sans-serif", size: 12, weight: "700" },
          bodyFont: { family: "'Work Sans', sans-serif", size: 12, weight: "500" },
          callbacks: {
            title(items){
              const idx = items[0]?.dataIndex ?? 0;
              return buckets[idx]?.fullLabel || "";
            },
            label(ctx){
              const b = buckets[ctx.dataIndex];
              if(!b) return "";
              const avgOrder = b.orders > 0 ? Math.round(b.revenue / b.orders) : 0;
              const lines = [
                `Pendapatan: ${formatRupiah(b.revenue)}`,
                `Pesanan: ${b.orders} transaksi`,
                `Produk Terjual: ${b.units} pcs`,
                `Rata-rata/Order: ${formatRupiah(avgOrder)}`,
              ];
              const topCats = Object.entries(b.catTotals).sort((a, c) => c[1] - a[1]).slice(0, 2);
              if(topCats.length){
                lines.push(`Kategori: ${topCats.map(([k, v]) => `${k} (${formatCompactRupiah(v)})`).join(", ")}`);
              }
              return lines;
            },
          },
        },
      },
      scales: {
        x: {
          grid: { display: false },
          border: { display: false },
          ticks: {
            color: "#8A8A8A",
            font: { family: "'Work Sans', sans-serif", size: 11, weight: "700" },
            maxRotation: 0,
            autoSkip: false,
          },
        },
        y: {
          beginAtZero: true,
          suggestedMax: maxRevenue === 0 ? 100000 : undefined,
          border: { display: false },
          grid: { color: "rgba(17, 17, 17, 0.06)" },
          ticks: {
            maxTicksLimit: 6,
            precision: 0,
            color: "#8A8A8A",
            font: { family: "'Work Sans', sans-serif", size: 11, weight: "600" },
            callback(val){
              return formatCompactRupiah(val);
            },
          },
        },
      },
    },
  });
}

function buildTopProducts(transactions){
  const productMap = {};

  transactions.forEach(t => {
    const itemsList = (Array.isArray(t.itemDetails) && t.itemDetails.length)
      ? t.itemDetails
      : (t.items ? t.items.split(",").map(raw => {
          const match = raw.trim().match(/^(.*?)(?:\sx(\d+))?$/i);
          return {
            name: (match ? match[1] : raw).trim(),
            cat: t.cat || "Lainnya",
            qty: match && match[2] ? Number(match[2]) : 1,
            subtotal: 0,
            icon: "fa-solid fa-box",
          };
        }) : []);

    const seenOrdersForProduct = new Set();

    itemsList.forEach(item => {
      const name = item.name;
      if(!name) return;

      if(!productMap[name]){
        productMap[name] = {
          name,
          cat: item.cat || t.cat || "Lainnya",
          icon: item.icon || "fa-solid fa-box",
          qty: 0,
          revenue: 0,
          ordersSet: new Set(),
          datesMap: {},
          entries: [],
        };
      }

      const p = productMap[name];
      const qty = Number(item.qty) || 1;
      const subtotal = Number(item.subtotal) || 0;

      p.qty += qty;
      p.revenue += subtotal;
      p.ordersSet.add(t.id);
      if(!p.datesMap[t.date]){
        p.datesMap[t.date] = { date: t.date, qty: 0, revenue: 0 };
      }
      p.datesMap[t.date].qty += qty;
      p.datesMap[t.date].revenue += subtotal;

      if(!seenOrdersForProduct.has(name)){
        seenOrdersForProduct.add(name);
      }
      p.entries.push({
        orderId: t.id,
        date: t.date,
        time: t.time || "",
        customer: t.customer || "",
        qty,
        subtotal,
      });
    });
  });

  return Object.values(productMap)
    .map(p => {
      const sortedDates = Object.values(p.datesMap).sort((a, b) => b.date.localeCompare(a.date));
      const sortedEntries = p.entries.sort((a, b) => (b.date + b.time).localeCompare(a.date + a.time));
      return {
        name: p.name,
        cat: p.cat,
        icon: p.icon,
        qty: p.qty,
        revenue: p.revenue,
        ordersCount: p.ordersSet.size,
        dates: sortedDates,
        entries: sortedEntries,
        lastDate: sortedDates[0]?.date || "",
      };
    })
    .sort((a, b) => (b.qty - a.qty) || (b.revenue - a.revenue) || b.lastDate.localeCompare(a.lastDate));
}

function renderTopProducts(transactions){
  const listEl = document.getElementById("topProductsList");
  const metaEl = document.getElementById("topProductsMeta");
  const allProducts = buildTopProducts(transactions);
  const topProducts = allProducts.slice(0, 5);

  const totalUnitsAll = allProducts.reduce((s, p) => s + p.qty, 0);
  metaEl.textContent = allProducts.length
    ? `${allProducts.length} produk • ${totalUnitsAll} pcs`
    : "0 produk";

  if(!topProducts.length){
    listEl.innerHTML = `<div class="empty-chart" style="position:static;padding:40px 12px;"><i class="fa-solid fa-box-open"></i><span>Belum ada data produk terjual pada periode ini.</span></div>`;
    return;
  }

  listEl.innerHTML = topProducts.map((p, idx) => {
    const visibleDates = p.dates.slice(0, 2);
    const extraDatesCount = Math.max(0, p.dates.length - 2);
    const revText = p.revenue > 0 ? formatRupiah(p.revenue) : "";

    const dateChipsHtml = visibleDates.map(d =>
      `<span class="tp-date-chip"><i class="fa-regular fa-calendar"></i> ${formatDateFull(d.date)} <strong>(${d.qty})</strong></span>`
    ).join("") + (extraDatesCount > 0 ? `<span class="tp-date-chip more">+${extraDatesCount} tgl</span>` : "");

    const breakdownHtml = p.entries.map(e => `
      <div class="tp-breakdown-row">
        <div>
          <span class="tp-bd-date">${formatDateFull(e.date)}</span>
          <span class="tp-bd-order">${e.time ? e.time + " • " : ""}${escapeHtml(e.orderId)}${e.customer ? " • " + escapeHtml(e.customer) : ""}</span>
        </div>
        <div class="tp-bd-qty">${e.qty} pcs${e.subtotal > 0 ? " • " + formatCompactRupiah(e.subtotal) : ""}</div>
      </div>
    `).join("");

    return `
      <div class="top-product-item" onclick="this.classList.toggle('open')">
        <div class="tp-main">
          <div class="tp-rank ${idx === 0 ? "top1" : ""}">#${idx + 1}</div>
          <div class="tp-thumb"><i class="${escapeHtml(p.icon)}"></i></div>
          <div class="tp-info">
            <div class="tp-name" title="${escapeHtml(p.name)}">${escapeHtml(p.name)}</div>
            <div class="tp-meta">
              <span class="tp-cat-pill">${escapeHtml(p.cat)}</span>
              <span>${p.ordersCount} pesanan</span>
              ${revText ? `<span>• ${revText}</span>` : ""}
            </div>
          </div>
          <div class="tp-sold">
            <div class="num">${p.qty}</div>
            <div class="label">Terjual</div>
          </div>
        </div>
        <div class="tp-dates-row">
          <div class="tp-date-chips">${dateChipsHtml}</div>
          <span class="tp-toggle-hint">Rincian <i class="fa-solid fa-chevron-down"></i></span>
        </div>
        <div class="tp-breakdown" onclick="event.stopPropagation()">
          <div class="tp-breakdown-title">Riwayat Tanggal Terjual (${p.entries.length} transaksi)</div>
          ${breakdownHtml}
        </div>
      </div>
    `;
  }).join("");
}

function renderReport(transactions, title, startStr, endStr, cat){
  const revenue = transactions.reduce((a,b) => a + b.total, 0);
  const orders = transactions.length;
  const avg = orders > 0 ? Math.round(revenue / orders) : 0;
  const units = transactions.reduce((sum, t) => sum + countTransactionUnits(t), 0);

  document.getElementById("statRevenue").textContent = formatRupiah(revenue);
  document.getElementById("statOrders").textContent = orders;
  document.getElementById("statAvg").textContent = formatRupiah(avg);
  document.getElementById("statUnits").textContent = units;
  document.getElementById("chartTitle").textContent = "Grafik Pendapatan";
  document.getElementById("transCount").textContent = orders + " transaksi";

  renderRevenueChart(endStr, cat);
  renderTopProducts(transactions);

  document.getElementById("transactionsBody").innerHTML = transactions.length
    ? transactions.map(t => `
        <tr>
          <td class="order-id">${escapeHtml(t.id)}</td>
          <td class="order-date">${formatDateFull(t.date)}</td>
          <td><span class="prod-cat-tag">${escapeHtml(t.cat)}</span></td>
          <td class="trans-items">${escapeHtml(t.items)}</td>
          <td>${formatRupiah(t.total)}</td>
        </tr>
      `).join("")
    : `<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>`;

  return {revenue, orders};
}

function refreshView(){
  const start = document.getElementById("startDate").value;
  const end = document.getElementById("endDate").value;
  const cat = document.getElementById("reportCategory").value;
  const errorMsg = document.getElementById("dateError");

  if(!start || !end) return;
  if(start > end){
    errorMsg.textContent = "Tanggal mulai tidak boleh lebih besar dari tanggal akhir.";
    errorMsg.classList.add("show");
    return;
  }
  errorMsg.classList.remove("show");

  const transactions = getFilteredTransactions(start, end, cat);
  const title = formatDateLabel(start) + " - " + formatDateLabel(end);
  renderReport(transactions, title, start, end, cat);
}

async function generateReport(){
  const start = document.getElementById("startDate").value;
  const end = document.getElementById("endDate").value;
  const cat = document.getElementById("reportCategory").value;
  const errorMsg = document.getElementById("dateError");

  if(!start || !end){
    errorMsg.textContent = "Pilih tanggal mulai dan tanggal akhir terlebih dahulu.";
    errorMsg.classList.add("show");
    return;
  }
  if(start > end){
    errorMsg.textContent = "Tanggal mulai tidak boleh lebih besar dari tanggal akhir.";
    errorMsg.classList.add("show");
    return;
  }
  errorMsg.classList.remove("show");

  const transactions = getFilteredTransactions(start, end, cat);
  const title = formatDateLabel(start) + " - " + formatDateLabel(end);
  renderReport(transactions, title, start, end, cat);

  try {
    const res = await fetch("{{ route('admin.laporan.store') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
        "Accept": "application/json",
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ start_date: start, end_date: end, category: cat || null }),
    });
    const data = await res.json();

    if(!res.ok){
      alert(data.message || "Gagal menyimpan laporan.");
      return;
    }

    savedReports.unshift(data.report);
    renderSavedReports();
  } catch (err) {
    alert("Gagal menyimpan laporan. Cek koneksi Anda.");
  }
}

function renderSavedReports(){
  const body = document.getElementById("savedReportsBody");
  body.innerHTML = savedReports.length
    ? savedReports.map((r) => `
        <tr>
          <td class="order-id">${escapeHtml(r.period)}</td>
          <td><span class="prod-cat-tag">${escapeHtml(r.cat)}</span></td>
          <td>${formatRupiah(r.revenue)}</td>
          <td>${r.orders}</td>
          <td class="order-date">${escapeHtml(r.createdAt)}</td>
          <td>
            <button class="action-btn danger" onclick="deleteReport(${r.id})"><i class="fa-solid fa-trash"></i></button>
          </td>
        </tr>
      `).join("")
    : `<tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan dibuat.</td></tr>`;
}

async function deleteReport(id){
  try {
    const res = await fetch(`/admin/laporan/${id}`, {
      method: "DELETE",
      headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" },
    });
    const data = await res.json();

    if(!res.ok){
      alert(data.message || "Gagal menghapus laporan.");
      return;
    }

    savedReports = savedReports.filter(r => r.id !== id);
    renderSavedReports();
  } catch (err) {
    alert("Gagal menghapus laporan. Cek koneksi Anda.");
  }
}

function exportReport(){
  const rows = [["No. Pesanan","Tanggal","Kategori","Item","Total"]];
  document.querySelectorAll("#transactionsBody tr").forEach(tr => {
    const cols = tr.querySelectorAll("td");
    if(cols.length === 5){
      rows.push(Array.from(cols).map(c => c.textContent.trim()));
    }
  });
  const csvContent = rows.map(r => r.map(c => `"${c.replace(/"/g,'""')}"`).join(",")).join("\n");
  const blob = new Blob([csvContent], {type:"text/csv;charset=utf-8;"});
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "laporan-penjualan-trendup.csv";
  link.click();
}

function syncCustomSelectUI(selectId, value){
  const select = document.getElementById(selectId);
  const wrap = document.querySelector(`.custom-select-wrap[data-target="${selectId}"]`);
  if(!select || !wrap) return;
  select.value = value;
  const label = wrap.querySelector(".custom-select-toggle span");
  const menu = wrap.querySelector(".custom-select-menu");
  menu.querySelectorAll("li").forEach(li => {
    const match = li.dataset.value === value;
    li.classList.toggle("active", match);
    if(match) label.textContent = li.textContent;
  });
}

// ===== CUSTOM SELECT (replaces native <select> look with site-styled dropdown) =====
function initCustomSelects(){
  document.querySelectorAll(".custom-select-wrap").forEach(wrap => {
    const selectId = wrap.dataset.target;
    const select = document.getElementById(selectId);
    if(!select) return;
    const toggle = wrap.querySelector(".custom-select-toggle");
    const label = toggle.querySelector("span");
    const menu = wrap.querySelector(".custom-select-menu");

    menu.innerHTML = Array.from(select.options).map(opt =>
      `<li data-value="${escapeHtml(opt.value)}" class="${opt.selected ? "active" : ""}">${escapeHtml(opt.textContent)}</li>`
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

function applyRangePreset(preset){
  const now = new Date();
  let start = new Date(now);

  if(preset === "7d"){
    start.setDate(now.getDate() - 6);
    chartGranularity = "day";
  } else if(preset === "30d"){
    start.setDate(now.getDate() - 30);
    chartGranularity = "week";
  } else if(preset === "3m"){
    start.setMonth(now.getMonth() - 3);
    chartGranularity = "week";
  } else if(preset === "1y"){
    start.setFullYear(now.getFullYear() - 1);
    chartGranularity = "month";
  } else if(preset === "all"){
    const earliest = allTransactions.reduce((min, t) => (!min || t.date < min ? t.date : min), "");
    start = earliest ? parseLocalDate(earliest) : new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
    chartGranularity = "month";
  }

  document.getElementById("startDate").value = toYmd(start);
  document.getElementById("endDate").value = toYmd(now);

  document.querySelectorAll("#rangePresets .range-preset-btn").forEach(btn => {
    btn.classList.toggle("active", btn.dataset.preset === preset);
  });
  document.querySelectorAll("#chartPeriodTabs .chart-period-btn").forEach(btn => {
    btn.classList.toggle("active", btn.dataset.granularity === chartGranularity);
  });
  syncMonthTabsVisibility();

  refreshView();
}

function syncMonthTabsVisibility(){
  const tabs = document.getElementById("chartMonthRangeTabs");
  if(tabs){
    tabs.hidden = chartGranularity !== "month";
  }
}

document.querySelectorAll("#chartPeriodTabs .chart-period-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    chartGranularity = btn.dataset.granularity;
    document.querySelectorAll("#chartPeriodTabs .chart-period-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    syncMonthTabsVisibility();
    refreshView();
  });
});

document.querySelectorAll("#chartMonthRangeTabs .chart-month-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    chartMonthRange = Number(btn.dataset.months) || 6;
    document.querySelectorAll("#chartMonthRangeTabs .chart-month-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    refreshView();
  });
});

document.querySelectorAll("#rangePresets .range-preset-btn").forEach(btn => {
  btn.addEventListener("click", () => applyRangePreset(btn.dataset.preset));
});

document.getElementById("startDate").addEventListener("change", () => {
  document.querySelectorAll("#rangePresets .range-preset-btn").forEach(b => b.classList.remove("active"));
  refreshView();
});

document.getElementById("endDate").addEventListener("change", () => {
  document.querySelectorAll("#rangePresets .range-preset-btn").forEach(b => b.classList.remove("active"));
  refreshView();
});

document.getElementById("reportCategory").addEventListener("change", (e) => {
  if(isSyncingCategory) return;
  isSyncingCategory = true;
  syncCustomSelectUI("chartCategory", e.target.value);
  isSyncingCategory = false;
  refreshView();
});

document.getElementById("chartCategory").addEventListener("change", (e) => {
  if(isSyncingCategory) return;
  isSyncingCategory = true;
  syncCustomSelectUI("reportCategory", e.target.value);
  isSyncingCategory = false;
  refreshView();
});

const today = new Date();
const monthAgo = new Date();
monthAgo.setDate(today.getDate() - 30);
document.getElementById("endDate").value = toYmd(today);
document.getElementById("startDate").value = toYmd(monthAgo);

initCustomSelects();
refreshView();
renderSavedReports();
</script>
</body>
</html>