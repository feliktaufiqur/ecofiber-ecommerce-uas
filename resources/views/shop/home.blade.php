@extends('layouts.app')
@section('title','EcoFiber Store')

@php
  use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="fw-bold mb-0">Produk EcoFiber</h4>
    <div class="text-muted">Produk ramah lingkungan EcoFiber</div>
  </div>
  <a href="{{ url('/cart') }}" class="btn btn-success">Keranjang</a>
</div>

<div class="row g-3">
  @forelse($products as $p)
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 shadow-sm">

        {{-- GAMBAR FIX --}}
        @if($p->image)
          <img src="{{ Storage::url($p->image) }}"
               class="card-img-top"
               style="height:200px;object-fit:cover;">
        @else
          <div class="bg-secondary d-flex align-items-center justify-content-center"
               style="height:200px;">
            <span class="text-white">No Image</span>
          </div>
        @endif

        <div class="card-body">
          <div class="fw-semibold">{{ $p->name }}</div>
          <div class="text-muted small mb-1">{{ $p->material }}</div>

          <div class="fw-bold mb-2">
            Rp {{ number_format($p->price,0,',','.') }}
          </div>

          <div class="small mb-3">
            Stok:
            <b class="{{ $p->stock <= 0 ? 'text-danger' : '' }}">
              {{ $p->stock }}
            </b>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ url('/product/'.$p->id) }}"
               class="btn btn-outline-success w-100">
              Detail
            </a>

            <form action="{{ url('/cart/add') }}" method="POST" class="w-100">
              @csrf
              <input type="hidden" name="product_id" value="{{ $p->id }}">
              <button class="btn btn-success w-100"
                      {{ $p->stock <= 0 ? 'disabled' : '' }}>
                + Cart
              </button>
            </form>
          </div>

        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="alert alert-warning">
        Belum ada produk aktif.
      </div>
    </div>
  @endforelse
</div>
@endsection
