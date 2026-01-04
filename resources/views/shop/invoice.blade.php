@extends('layouts.app')
@section('title','Invoice '.$order->invoice)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="fw-bold mb-0">Invoice</h4>
    <div class="text-muted">
      No: <span class="fw-semibold">{{ $order->invoice }}</span>
    </div>
  </div>
  <a href="{{ url('/') }}" class="btn btn-outline-secondary">Kembali Belanja</a>
</div>

@php
  $payment = $order->payment;
@endphp

<div class="row g-3">

  {{-- DATA + PEMBAYARAN --}}
  <div class="col-12 col-lg-7">
    <div class="card shadow-sm">
      <div class="card-body">

        {{-- DATA CUSTOMER --}}
        <div class="fw-bold mb-2">Data Customer</div>
        <div>Nama: <span class="fw-semibold">{{ $order->customer_name }}</span></div>
        <div>HP: <span class="fw-semibold">{{ $order->phone }}</span></div>
        <div class="mt-2">Alamat:</div>
        <div class="text-muted">{{ $order->address }}</div>

        <hr>

        {{-- STATUS PEMBAYARAN --}}
        <div class="fw-bold mb-2">Pembayaran</div>

        @if(!$payment)
          <span class="badge bg-warning text-dark">Unpaid</span>
        @elseif($payment->status === 'waiting')
          <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
        @elseif($payment->status === 'approved')
          <span class="badge bg-success">Paid</span>
        @elseif($payment->status === 'rejected')
          <span class="badge bg-danger">Ditolak</span>
        @endif

        {{-- REKENING --}}
        @if(!$payment || $payment->status !== 'approved')
          <div class="mt-3 small">
            <div class="fw-semibold">Transfer ke:</div>
            <ul class="mb-2">
              <li><b>DANA</b> : 0857-3279-2608</li>
              <li><b>Atas Nama</b> : EcoFiber Store</li>
            </ul>
          </div>
        @endif

        {{-- FORM UPLOAD --}}
        @if(!$payment || $payment->status !== 'approved')
          <form action="{{ url('/payment/'.$order->invoice) }}"
                method="POST"
                enctype="multipart/form-data"
                class="mt-2">
            @csrf
            <div class="mb-2">
              <input type="file" name="proof" class="form-control" accept="image/*" required>
            </div>
            <button class="btn btn-success">Upload Bukti Bayar</button>
          </form>
        @endif

        {{-- PREVIEW BUKTI --}}
        @if($payment && $payment->proof)
          <div class="mt-3">
            <div class="small text-muted">Bukti pembayaran:</div>
            <img src="{{ asset('storage/'.$payment->proof) }}"
                 class="img-fluid rounded mt-2"
                 style="max-height:240px;">
          </div>
        @endif

      </div>
    </div>
  </div>

  {{-- RINGKASAN --}}
  <div class="col-12 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="fw-bold mb-2">Ringkasan</div>

        <div class="d-flex justify-content-between">
          <span>Subtotal</span>
          <span>Rp {{ number_format($order->subtotal,0,',','.') }}</span>
        </div>

        <div class="d-flex justify-content-between">
          <span>Ongkir</span>
          <span>Rp {{ number_format(10000,0,',','.') }}</span>
        </div>

        <hr>

        <div class="d-flex justify-content-between fw-bold fs-5">
          <span>Total</span>
          <span>Rp {{ number_format($order->total,0,',','.') }}</span>
        </div>

        <div class="mt-3 small text-muted">
          Admin memverifikasi pembayaran melalui
          <b>/admin/payments</b> lalu set status <b>Approved</b>.
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
