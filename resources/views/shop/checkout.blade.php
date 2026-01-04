@extends('layouts.app')
@section('title','Checkout')

@section('content')
<h4 class="fw-bold mb-3">Checkout</h4>

@php
  $cart = session('cart',[]);
  $subtotal = collect($cart)->sum(fn($i)=>$i['price']*$i['qty']);
  $shipping = 10000;
  $total = $subtotal + $shipping;
@endphp

<div class="row g-3">
  <div class="col-12 col-lg-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <form action="{{ url('/checkout') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input class="form-control" name="phone" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea class="form-control" name="address" rows="3" required></textarea>
          </div>

          <button class="btn btn-success w-100">Buat Order</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="fw-bold mb-2">Ringkasan</div>
        <div class="d-flex justify-content-between">
          <span>Subtotal</span>
          <span>Rp {{ number_format($subtotal,0,',','.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
          <span>Ongkir</span>
          <span>Rp {{ number_format($shipping,0,',','.') }}</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5">
          <span>Total</span>
          <span>Rp {{ number_format($total,0,',','.') }}</span>
        </div>

        <div class="text-muted small mt-2">
          Ongkir dibuat fixed untuk demo UAS. Bisa dibuat dinamis nanti.
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
