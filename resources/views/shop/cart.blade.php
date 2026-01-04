@extends('layouts.app')
@section('title','Keranjang')

@section('content')
<h4 class="fw-bold mb-3">Keranjang</h4>

@php
  $cart = $cart ?? session('cart',[]);
  $subtotal = 0;
@endphp

@if(empty($cart))
  <div class="alert alert-info">Keranjang kosong. <a href="{{ url('/') }}">Belanja dulu</a>.</div>
@else
  <form action="{{ url('/cart/update') }}" method="POST">
    @csrf
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Produk</th>
                <th class="text-end">Harga</th>
                <th style="width:140px;">Qty</th>
                <th class="text-end">Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach($cart as $id => $item)
                @php
                  $line = $item['price'] * $item['qty'];
                  $subtotal += $line;
                @endphp
                <tr>
                  <td class="fw-semibold">{{ $item['name'] }}</td>
                  <td class="text-end">Rp {{ number_format($item['price'],0,',','.') }}</td>
                  <td>
                    <input type="number" min="1" class="form-control"
                      name="qty[{{ $id }}][qty]" value="{{ $item['qty'] }}">
                    {{-- NOTE: update controller kamu yang sederhana "session(['cart'=>$r->qty])"
                         membutuhkan struktur array yg sama. --}}
                    <input type="hidden" name="qty[{{ $id }}][name]" value="{{ $item['name'] }}">
                    <input type="hidden" name="qty[{{ $id }}][price]" value="{{ $item['price'] }}">
                  </td>
                  <td class="text-end">Rp {{ number_format($line,0,',','.') }}</td>
                  <td class="text-end">
                    <a href="{{ url('/cart/remove/'.$id) }}" class="btn btn-sm btn-outline-danger">Hapus</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end">
          <div class="text-end">
            <div class="text-muted">Subtotal</div>
            <div class="fs-5 fw-bold">Rp {{ number_format($subtotal,0,',','.') }}</div>
          </div>
        </div>

        <div class="d-flex gap-2 mt-3">
          <a href="{{ url('/') }}" class="btn btn-outline-secondary">← Lanjut Belanja</a>
          <button class="btn btn-outline-primary">Update Cart</button>
          <a href="{{ url('/checkout') }}" class="btn btn-success ms-auto">Checkout</a>
        </div>
      </div>
    </div>
  </form>
@endif
@endsection
