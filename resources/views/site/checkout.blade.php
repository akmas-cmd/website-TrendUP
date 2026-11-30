<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ __('site.checkout_title') }} — TRENDUP</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/checkout.css') }}" rel="stylesheet">
<!-- Midtrans Snap SDK -->
<script src="{{ $snapUrl ?? config('midtrans.snap_url') }}" data-client-key="{{ $clientKey ?? config('midtrans.client_key') }}"></script>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-trendup">
  <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
    <a href="{{ route('home') }}" class="brand-logo">TREND<span>UP</span></a>
    <div class="lang-switch-toggle">
        <a href="{{ route('lang.switch', 'id') }}" class="lang-switch-option {{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
        <a href="{{ route('lang.switch', 'en') }}" class="lang-switch-option {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
      </div>
  </div>
</nav>

<!-- ===== PAGE HEADER ===== -->
<div class="page-header">
  <div class="container">
    <div class="breadcrumb-trendup">
      <a href="{{ route('home') }}">{{ __('site.nav_home') }}</a> / <a href="{{ route('cart') }}">{{ __('site.breadcrumb_cart') }}</a> / <span class="current">{{ __('site.checkout_title') }}</span>
    </div>
    <h1>{{ __('site.checkout_title') }}</h1>
    <div class="stepper">
      <div class="step done"><span class="num"><i class="fa-solid fa-check"></i></span> {{ __('site.step_cart') }}</div>
      <div class="step-divider"></div>
      <div class="step active"><span class="num">2</span> {{ __('site.step_checkout') }}</div>
      <div class="step-divider"></div>
      <div class="step"><span class="num">3</span> {{ __('site.step_done') }}</div>
    </div>
  </div>
</div>

<!-- ===== CHECKOUT FORM ===== -->
<section class="section-pad">
  <div class="container">
    <div class="row g-4">

      <div class="col-lg-7">
        <form id="checkoutForm" novalidate onsubmit="return false;">

          <!-- 1. DATA PEMBELI & ALAMAT -->
          <div class="form-card">
            <h3><span class="step-num">1</span> {{ __('site.checkout_buyer_data') }}</h3>

            <div class="mb-field">
              <label class="form-label-trendup">{{ __('site.label_fullname') }}</label>
              <input type="text" class="form-control-trendup" id="buyerName" value="{{ $buyer->name }}" placeholder="{{ __('site.placeholder_fullname') }}">
              <div class="error-msg" id="nameError">{{ __('site.err_name_required') }}</div>
            </div>

            <div class="form-row">
              <div>
                <label class="form-label-trendup">{{ __('site.label_phone') }}</label>
                <input type="text" class="form-control-trendup" id="buyerPhone" value="{{ $buyer->phone }}" placeholder="08xxxxxxxxxx">
                <div class="error-msg" id="phoneError">{{ __('site.err_phone_short') }}</div>
              </div>
              <div>
                <label class="form-label-trendup">{{ __('site.label_email') }}</label>
                <input type="email" class="form-control-trendup" id="buyerEmail" value="{{ $buyer->email }}" placeholder="nama@email.com">
                <div class="error-msg" id="emailError">{{ __('site.err_email_invalid') }}</div>
              </div>
            </div>

            <div class="mb-field">
              <label class="form-label-trendup">{{ __('site.label_address') }}</label>
              <textarea class="form-control-trendup" id="buyerAddress" rows="3" placeholder="{{ __('site.placeholder_address') }}">{{ $buyer->address }}</textarea>
              <div class="error-msg" id="addressError">{{ __('site.err_address_required') }}</div>
            </div>

            <!-- PROVINSI & KOTA RAJAONGKIR -->
            <div class="form-row">
              <div>
                <label class="form-label-trendup">{{ __('site.label_province') }}</label>
                <select class="form-control-trendup" id="buyerProvince" onchange="onProvinceChange()">
                  <option value="">{{ __('site.placeholder_province') }}</option>
                  @foreach ($provinces as $prov)
                    <option value="{{ $prov['id'] }}" data-name="{{ $prov['name'] }}">{{ $prov['name'] }}</option>
                  @endforeach
                </select>
                <div class="error-msg" id="provinceError">{{ __('site.err_province_required') }}</div>
              </div>
              <div>
                <label class="form-label-trendup">{{ __('site.label_city') }}</label>
                <select class="form-control-trendup" id="buyerCity" onchange="onCityChange()" disabled>
                  <option value="">{{ __('site.placeholder_city') }}</option>
                </select>
                <div class="error-msg" id="cityError">{{ __('site.err_city_required') }}</div>
              </div>
            </div>

            <div class="mb-field" style="margin-bottom:0;">
              <label class="form-label-trendup">{{ __('site.label_zip') }}</label>
              <input type="text" class="form-control-trendup" id="buyerZip" placeholder="{{ __('site.placeholder_zip') }}">
              <div class="error-msg" id="zipError">{{ __('site.err_zip_required') }}</div>
            </div>
          </div>

          <!-- 2. PILIH KURIR & ONGKIR (RAJAONGKIR) -->
          <div class="form-card" id="shippingCard">
            <h3><span class="step-num">2</span> {{ __('site.checkout_shipping_method') }}</h3>
            
            <div class="mb-3">
              <span class="origin-badge">
                <i class="fa-solid fa-store"></i> {{ __('site.shipping_origin_note', ['origin' => $originCityName]) }}
              </span>
            </div>

            <div class="mb-3">
              <label class="form-label-trendup">{{ __('site.label_courier') }}</label>
              <div class="courier-selector">
                @foreach ($couriers as $code => $name)
                  <div class="courier-pill {{ $loop->first ? 'active' : '' }}" data-courier="{{ $code }}" onclick="selectCourier('{{ $code }}')">
                    <i class="fa-solid {{ $code === 'pos' ? 'fa-envelope-open-text' : ($code === 'tiki' ? 'fa-paper-plane' : 'fa-truck-fast') }}"></i>
                    <span>{{ $name }}</span>
                  </div>
                @endforeach
              </div>
            </div>

            <div class="mb- field">
              <label class="form-label-trendup">{{ __('site.label_shipping_service') }}</label>
              <div id="shippingServicesList">
                <div class="shipping-hint-box" id="shippingHintBox">
                  <i class="fa-solid fa-location-dot"></i> {{ __('site.shipping_select_city_first') }}
                </div>
              </div>
              <div class="error-msg" id="shippingServiceError">{{ __('site.err_shipping_service_required') }}</div>
            </div>
          </div>

        </form>
      </div>

      <!-- RINGKASAN PESANAN -->
      <div class="col-lg-5">
        <div class="summary-card">
          <h3>{{ __('site.checkout_summary_title') }}</h3>
          <div id="summaryItems"></div>

          <div class="summary-row">
            <span>{{ __('site.summary_subtotal') }}</span>
            <span id="subtotalVal">Rp 0</span>
          </div>

          <div class="summary-row">
            <div>
              <span>{{ __('site.summary_shipping') }}</span>
              <div id="shippingCourierNote" style="font-size:12px;color:var(--cool-gray);font-weight:600;">Belum dipilih</div>
            </div>
            <span id="shippingVal">Rp 0</span>
          </div>

          <div class="summary-row total">
            <span>{{ __('site.checkout_total') }}</span>
            <span id="totalVal">Rp 0</span>
          </div>

          <button class="btn-confirm" id="confirmBtn" onclick="submitOrder()">
            {{ __('site.checkout_confirm_btn') }} <i class="fa-solid fa-arrow-right"></i>
          </button>
          <div class="secure-note"><i class="fa-solid fa-lock"></i> {{ __('site.checkout_secure_note') }}</div>
        </div>
      </div>

    </div>
  </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>

const I18N = {
  processing: @json(__('site.checkout_processing')),
  confirmBtn: @json(__('site.checkout_confirm_btn')),
  selectCityFirst: @json(__('site.shipping_select_city_first')),
  loadingServices: @json(__('site.shipping_loading_services')),
  noServices: @json(__('site.shipping_no_services')),
};

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

// Keranjang dibaca dari localStorage
const cart = JSON.parse(localStorage.getItem("trendup_cart") || "[]");

const selectedPaymentMethod = "Midtrans";
let selectedCourier = "jne";
let selectedShippingService = null;
let selectedShippingFee = 0;

function formatRupiah(num){
  return "Rp " + Number(num || 0).toLocaleString("id-ID");
}

function renderSummary(){
  const container = document.getElementById("summaryItems");

  if(cart.length === 0){
    container.innerHTML = `<p style="color:var(--cool-gray);">Keranjang kamu masih kosong. <a href="{{ route('shop') }}" style="color:var(--jet);font-weight:700;text-decoration:underline;">Belanja dulu yuk</a>.</p>`;
    document.getElementById("confirmBtn").disabled = true;
    document.getElementById("subtotalVal").textContent = "Rp 0";
    document.getElementById("shippingVal").textContent = "Rp 0";
    document.getElementById("totalVal").textContent = "Rp 0";
    return;
  }

  container.innerHTML = cart.map(item => `
    <div class="summary-item">
      <div class="thumb">${item.img ? `<img src="${item.img}" alt="${item.name}">` : `<i class="${item.icon || 'fa-solid fa-box'}"></i>`}</div>
      <div>
        <div class="name">${item.name}</div>
        <div class="meta">x${item.qty}</div>
      </div>
      <div class="price">${formatRupiah(item.price * item.qty)}</div>
    </div>
  `).join("");

  const subtotal = cart.reduce((a, b) => a + (b.price * b.qty), 0);
  const total = subtotal + selectedShippingFee;

  document.getElementById("subtotalVal").textContent = formatRupiah(subtotal);
  document.getElementById("shippingVal").textContent = formatRupiah(selectedShippingFee);
  document.getElementById("totalVal").textContent = formatRupiah(total);

  const courierNoteEl = document.getElementById("shippingCourierNote");
  if (selectedShippingService) {
    courierNoteEl.textContent = `${selectedShippingService.courier_name} - ${selectedShippingService.service}`;
    courierNoteEl.style.color = "var(--jet)";
  } else {
    courierNoteEl.textContent = "Belum dipilih";
    courierNoteEl.style.color = "var(--cool-gray)";
  }
}

// ===== 1. PILIH PROVINSI (LOAD KOTA VIA AJAX) =====
async function onProvinceChange(){
  const provSelect = document.getElementById("buyerProvince");
  const citySelect = document.getElementById("buyerCity");
  const provId = provSelect.value;

  citySelect.innerHTML = `<option value="">${I18N.loadingServices}</option>`;
  citySelect.disabled = true;
  document.getElementById("provinceError").classList.remove("show");
  provSelect.classList.remove("error");

  // Reset ongkir & layanan
  resetShippingServices();

  if(!provId){
    citySelect.innerHTML = `<option value="">{{ __('site.placeholder_city') }}</option>`;
    return;
  }

  try {
    const res = await fetch(`{{ url('/checkout/cities') }}/${provId}`);
    const json = await res.json();
    const cities = json.data || [];

    let html = `<option value="">{{ __('site.placeholder_city') }}</option>`;
    cities.forEach(c => {
      html += `<option value="${c.id}" data-name="${c.name}" data-postal="${c.postal_code || ''}">${c.name}</option>`;
    });

    citySelect.innerHTML = html;
    citySelect.disabled = false;
  } catch (err) {
    console.error("Gagal memuat daftar kota:", err);
    citySelect.innerHTML = `<option value="">Gagal memuat kota. Coba lagi.</option>`;
  }
}

// ===== 2. PILIH KOTA (HITUNG ONGKIR RAJAONGKIR) =====
function onCityChange(){
  const citySelect = document.getElementById("buyerCity");
  const opt = citySelect.options[citySelect.selectedIndex];
  document.getElementById("cityError").classList.remove("show");
  citySelect.classList.remove("error");

  if(opt && opt.dataset.postal){
    const zipInput = document.getElementById("buyerZip");
    if(!zipInput.value.trim()){
      zipInput.value = opt.dataset.postal;
      document.getElementById("zipError").classList.remove("show");
      zipInput.classList.remove("error");
    }
  }

  calculateShippingCost();
}

// ===== 3. PILIH KURIR (JNE / POS / TIKI) =====
function selectCourier(courier){
  selectedCourier = courier;
  document.querySelectorAll(".courier-pill").forEach(pill => {
    if(pill.dataset.courier === courier){
      pill.classList.add("active");
    } else {
      pill.classList.remove("active");
    }
  });

  calculateShippingCost();
}

function resetShippingServices(){
  selectedShippingService = null;
  selectedShippingFee = 0;
  document.getElementById("shippingServicesList").innerHTML = `
    <div class="shipping-hint-box" id="shippingHintBox">
      <i class="fa-solid fa-location-dot"></i> ${I18N.selectCityFirst}
    </div>
  `;
  renderSummary();
}

// ===== 4. HITUNG ONGKIR DARI RAJAONGKIR =====
let costAbortController = null;

async function calculateShippingCost(){
  const citySelect = document.getElementById("buyerCity");
  const cityId = citySelect ? citySelect.value : "";
  const servicesContainer = document.getElementById("shippingServicesList");

  if(!cityId){
    resetShippingServices();
    return;
  }

  if(cart.length === 0){
    return;
  }

  // Tampilkan loading spinner
  servicesContainer.innerHTML = `
    <div class="shipping-loading-box">
      <i class="fa-solid fa-spinner fa-spin me-2"></i> ${I18N.loadingServices}
    </div>
  `;

  if(costAbortController){
    costAbortController.abort();
  }
  costAbortController = new AbortController();

  try {
    const res = await fetch("{{ route('checkout.shipping-cost') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": CSRF_TOKEN,
        "Accept": "application/json",
      },
      signal: costAbortController.signal,
      body: JSON.stringify({
        city_id: cityId,
        courier: selectedCourier,
        items: cart,
      }),
    });

    const data = await res.json();
    const costs = data.costs || [];

    if(costs.length === 0){
      servicesContainer.innerHTML = `
        <div class="shipping-hint-box" style="color:#d33;">
          <i class="fa-solid fa-circle-exclamation"></i> ${I18N.noServices}
        </div>
      `;
      selectedShippingService = null;
      selectedShippingFee = 0;
      renderSummary();
      return;
    }

    // Render daftar layanan pengiriman
    servicesContainer.innerHTML = costs.map((item, idx) => `
      <div class="shipping-service-card ${idx === 0 ? 'selected' : ''}" 
           data-service="${item.service}" 
           data-courier="${item.courier}" 
           data-courier-name="${item.courier_name}" 
           data-fee="${item.cost}" 
           data-desc="${item.description}" 
           data-etd="${item.etd}" 
           onclick="selectShippingService(this)">
        <div class="radio-dot"></div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="service-name">${item.courier_name} &bull; ${item.service}</span>
            <span class="service-price">${formatRupiah(item.cost)}</span>
          </div>
          <div class="service-desc">${item.description} &bull; Estimasi tiba: ${item.etd}</div>
        </div>
      </div>
    `).join("");

    // Otomatis pilih layanan pertama
    const firstOption = costs[0];
    selectedShippingService = {
      courier: firstOption.courier,
      courier_name: firstOption.courier_name,
      service: firstOption.service,
      cost: firstOption.cost,
    };
    selectedShippingFee = firstOption.cost;

    document.getElementById("shippingServiceError").classList.remove("show");
    renderSummary();

  } catch (err) {
    if(err.name === 'AbortError') return;
    console.error("Gagal menghitung ongkos kirim:", err);
    servicesContainer.innerHTML = `
      <div class="shipping-hint-box" style="color:#d33;">
        <i class="fa-solid fa-triangle-exclamation"></i> Gagal menghubungi RajaOngkir. Coba kurir lain atau ulangi sesaat lagi.
      </div>
    `;
  }
}

// ===== 5. KLIK OPSI LAYANAN ONGKIR =====
function selectShippingService(el){
  document.querySelectorAll(".shipping-service-card").forEach(c => c.classList.remove("selected"));
  el.classList.add("selected");

  selectedShippingService = {
    courier: el.dataset.courier,
    courier_name: el.dataset.courierName,
    service: el.dataset.service,
    cost: parseInt(el.dataset.fee, 10),
  };
  selectedShippingFee = selectedShippingService.cost;

  document.getElementById("shippingServiceError").classList.remove("show");
  renderSummary();
}

function isValidEmail(email){ return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email); }
function isValidPhone(phone){ return /^[0-9]{10,14}$/.test(phone); }

// ===== 6. SUBMIT PESANAN KE BACKEND =====
function submitOrder(){
  if(cart.length === 0){
    document.getElementById("summaryItems").scrollIntoView({behavior:"smooth", block:"start"});
    return;
  }

  const provSelect = document.getElementById("buyerProvince");
  const citySelect = document.getElementById("buyerCity");

  const fields = [
    {input: document.getElementById("buyerName"), errId:"nameError", valid: v => v.trim().length >= 3},
    {input: document.getElementById("buyerPhone"), errId:"phoneError", valid: isValidPhone},
    {input: document.getElementById("buyerEmail"), errId:"emailError", valid: isValidEmail},
    {input: document.getElementById("buyerAddress"), errId:"addressError", valid: v => v.trim().length >= 10},
    {input: provSelect, errId:"provinceError", valid: v => Boolean(v)},
    {input: citySelect, errId:"cityError", valid: v => Boolean(v)},
    {input: document.getElementById("buyerZip"), errId:"zipError", valid: v => v.trim().length >= 4},
  ];

  let valid = true;
  fields.forEach(f => {
    const ok = f.valid(f.input.value);
    const err = document.getElementById(f.errId);
    if(!ok){
      f.input.classList.add("error");
      err.classList.add("show");
      valid = false;
    } else {
      f.input.classList.remove("error");
      err.classList.remove("show");
    }
  });

  if(!selectedShippingService || selectedShippingFee < 0){
    document.getElementById("shippingServiceError").classList.add("show");
    valid = false;
  } else {
    document.getElementById("shippingServiceError").classList.remove("show");
  }

  if(!valid){
    document.getElementById("checkoutForm").scrollIntoView({behavior:"smooth", block:"start"});
    return;
  }

  const selectedProvOption = provSelect.options[provSelect.selectedIndex];
  const selectedCityOption = citySelect.options[citySelect.selectedIndex];

  const btn = document.getElementById("confirmBtn");
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + I18N.processing;

  const payload = {
    name: document.getElementById("buyerName").value.trim(),
    phone: document.getElementById("buyerPhone").value.trim(),
    email: document.getElementById("buyerEmail").value.trim(),
    address: document.getElementById("buyerAddress").value.trim(),
    province: selectedProvOption.dataset.name || selectedProvOption.text,
    province_id: parseInt(provSelect.value, 10),
    city: selectedCityOption.dataset.name || selectedCityOption.text,
    city_id: parseInt(citySelect.value, 10),
    zip: document.getElementById("buyerZip").value.trim(),
    courier: selectedShippingService.courier,
    courier_service: selectedShippingService.service,
    shipping_fee: selectedShippingFee,
    payment_method: selectedPaymentMethod,
    items: cart.map(item => ({
      id: item.id,
      name: item.name,
      price: item.price,
      qty: item.qty,
      icon: item.icon,
      img: item.img,
    })),
  };

  fetch("{{ route('checkout.store') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": CSRF_TOKEN,
      "Accept": "application/json",
    },
    body: JSON.stringify(payload),
  })
  .then(async res => {
    const data = await res.json().catch(() => null);
    if(!res.ok){
      console.error("Checkout gagal:", res.status, data);
      let msg = (data && data.message) || "Gagal membuat pesanan, coba lagi.";
      if(data && data.errors){
        msg = Object.values(data.errors).flat().join("\n");
      }
      throw new Error(msg);
    }
    return data;
  })
  .then(data => {
    localStorage.removeItem("trendup_cart");

    if (data.snap_token) {
      window.snap.pay(data.snap_token, {
        onSuccess: function(result) {
          window.location.href = data.redirect;
        },
        onPending: function(result) {
          window.location.href = data.redirect;
        },
        onError: function(result) {
          window.location.href = data.redirect;
        },
        onClose: function() {
          window.location.href = data.redirect;
        }
      });
    } else {
      window.location.href = data.redirect;
    }
  })
  .catch(err => {
    btn.disabled = false;
    btn.innerHTML = I18N.confirmBtn + ' <i class="fa-solid fa-arrow-right"></i>';
    alert(err.message || "Gagal membuat pesanan, coba lagi.");
  });
}

renderSummary();
</script>
</body>
</html>
