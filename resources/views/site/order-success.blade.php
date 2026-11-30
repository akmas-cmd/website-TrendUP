<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Status Pesanan — TRENDUP</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@if ($order->snap_token && $order->payment_status === 'pending')
<script src="{{ $snapUrl ?? config('midtrans.snap_url') }}" data-client-key="{{ $clientKey ?? config('midtrans.client_key') }}"></script>
@endif
<style>
  body { font-family: 'Work Sans', sans-serif; background: #f6f6f6; }
  .success-wrap { max-width: 640px; margin: 50px auto; padding: 0 16px; }
  .success-card { background: #fff; border-radius: 16px; padding: 40px 32px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
  .status-icon { width: 80px; height: 80px; border-radius: 50%; display:flex; align-items:center; justify-content:center; font-size: 36px; margin: 0 auto 20px; }
  .status-icon.paid { background: #d6f5d6; color: #1a7d1a; }
  .status-icon.pending { background: #fff3cd; color: #856404; }
  .status-icon.cod { background: #e2e3e5; color: #383d41; }
  .order-number-box { background: #f6f6f6; border-radius: 12px; padding: 16px; margin: 24px 0; }
  .order-number-box .label { font-size: 13px; color: #888; }
  .order-number-box .value { font-family: 'Anton', sans-serif; font-size: 22px; letter-spacing: 1px; }
  .item-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #eee; text-align:left; }
  .item-row:last-child { border-bottom:none; }
  .total-row { display:flex; justify-content:space-between; padding-top:14px; font-weight:700; font-size:18px; }
  .badge-status { display: inline-block; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
  .badge-status.paid { background: #d4edda; color: #155724; }
  .badge-status.pending { background: #fff3cd; color: #856404; }
  .btn-group-actions { display:flex; gap:12px; margin-top: 28px; flex-wrap: wrap; }
  .btn-group-actions a, .btn-group-actions button { flex:1; min-width: 140px; padding:12px; border-radius:999px; font-weight:600; text-decoration:none; text-align:center; border:none; cursor: pointer; }
  .btn-primary-trendup { background:#111; color:#fff; display: inline-block; }
  .btn-primary-trendup:hover { background:#333; color:#fff; }
  .btn-outline-trendup { border:2px solid #111 !important; color:#111; background: transparent; display: inline-block; }
  .btn-outline-trendup:hover { background:#111; color:#fff; }
  .btn-pay-now { background: #ff9800; color: #fff; font-size: 15px; font-weight: 700; border: none; }
  .btn-pay-now:hover { background: #e68900; color: #fff; }
</style>
</head>
<body>

<div class="success-wrap">
  <div class="success-card">
    @if ($order->payment_status === 'paid' || $order->status === 'processing')
      <div class="status-icon paid"><i class="fa-solid fa-check"></i></div>
      <span class="badge-status paid">Pembayaran Berhasil</span>
      <h2 style="font-family:'Anton',sans-serif;">Pembayaran Diterima!</h2>
      <p style="color:#666;">Terima kasih, {{ $order->name }}. Pesananmu sudah lunas dan sedang kami proses.</p>
    @elseif ($order->payment_method === 'COD')
      <div class="status-icon cod"><i class="fa-solid fa-truck"></i></div>
      <span class="badge-status pending">Menunggu Pengiriman</span>
      <h2 style="font-family:'Anton',sans-serif;">Pesanan COD Dibuat!</h2>
      <p style="color:#666;">Terima kasih, {{ $order->name }}. Siapkan uang pas saat kurir mengantarkan pesananmu.</p>
    @else
      <div class="status-icon pending"><i class="fa-solid fa-clock"></i></div>
      <span class="badge-status pending">Menunggu Pembayaran</span>
      <h2 style="font-family:'Anton',sans-serif;">Selesaikan Pembayaran</h2>
      <p style="color:#666;">Halo {{ $order->name }}, segera selesaikan pembayaranmu agar pesanan dapat segera kami proses.</p>
    @endif

    <div class="order-number-box">
      <div class="label">Nomor Pesanan</div>
      <div class="value">{{ $order->order_number }}</div>
    </div>

    <div style="text-align:left;">
      @foreach ($order->items as $item)
        <div class="item-row">
          <div>
            <div style="font-weight:600;">{{ $item->name }}</div>
            <div style="font-size:13px;color:#888;">x{{ $item->qty }}</div>
          </div>
          <div>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</div>
        </div>
      @endforeach

      <div class="item-row">
        <div>Subtotal</div>
        <div>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</div>
      </div>
      <div class="item-row">
        <div>
          <div>Ongkos Kirim</div>
          @if ($order->courier)
            <div style="font-size:12px;color:#888;">{{ $order->courier }} &bull; {{ $order->courier_service }}</div>
          @endif
        </div>
        <div>Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</div>
      </div>
      <div class="total-row">
        <div>Total</div>
        <div>Rp {{ number_format($order->total, 0, ',', '.') }}</div>
      </div>
    </div>

    @if ($order->address)
      <div style="font-size:13px;color:#555;margin-top:18px;background:#f8f8f8;padding:12px 14px;border-radius:10px;text-align:left;">
        <i class="fa-solid fa-location-dot me-1" style="color:#111;"></i> <strong>Alamat Pengiriman:</strong><br>
        {{ $order->address }}, {{ $order->city }}{{ $order->province ? ', ' . $order->province : '' }} {{ $order->zip }}
      </div>
    @endif

    <p style="font-size:13px;color:#888;margin-top:20px;">
      Metode pembayaran: <strong>{{ $order->payment_method }}</strong>
      @if ($order->payment_type)
        ({{ strtoupper($order->payment_type) }})
      @endif
      <br>
      Kamu bisa cek status pesanan ini kapan saja lewat halaman Riwayat Pesanan pakai nomor di atas.
    </p>

    <div class="btn-group-actions">
      @if ($order->snap_token && $order->payment_status === 'pending' && $order->payment_method !== 'COD')
        <button type="button" class="btn-pay-now" id="payNowBtn" onclick="payNow()">
          <i class="fa-solid fa-credit-card"></i> Bayar Sekarang
        </button>
      @endif
      <a href="{{ route('home') }}" class="btn-outline-trendup">Kembali ke Beranda</a>
      <a href="{{ route('profile') }}#tab-orders" class="btn-primary-trendup">Riwayat Pesanan</a>
    </div>
  </div>
</div>

@if ($order->snap_token && $order->payment_status === 'pending')
<script>
function payNow() {
  if (typeof window.snap !== 'undefined') {
    window.snap.pay("{{ $order->snap_token }}", {
      onSuccess: function(result) {
        window.location.reload();
      },
      onPending: function(result) {
        window.location.reload();
      },
      onError: function(result) {
        alert("Pembayaran gagal!");
      },
      onClose: function() {
        // Biarkan tetap di halaman invoice
      }
    });
  } else {
    alert("Sistem pembayaran sedang memuat, silakan coba beberapa saat lagi.");
  }
}
</script>
@endif

</body>
</html>
