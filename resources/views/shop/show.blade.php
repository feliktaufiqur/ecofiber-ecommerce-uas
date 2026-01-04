@extends('layouts.app')
@section('title',$product->name)

@section('content')
<div class="row g-3">
  <div class="col-12 col-lg-5">
    <div class="card shadow-sm">
      @if($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" class="w-100" style="height:360px;object-fit:cover">
      @else
        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center" style="height:360px;">
          <span class="text-muted">No Image</span>
        </div>
      @endif
    </div>
  </div>

  <div class="col-12 col-lg-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="fw-bold mb-1">{{ $product->name }}</h4>
        <div class="text-muted mb-2">{{ $product->material ?? '-' }}</div>

        <div class="fs-4 fw-bold mb-3">Rp {{ number_format($product->price,0,',','.') }}</div>

        <div class="mb-3">
          <span class="badge bg-success">Stok: {{ $product->stock ?? 0 }}</span>
          @if(isset($product->is_active) && !$product->is_active)
            <span class="badge bg-danger">Nonaktif</span>
          @endif
        </div>

        <p class="text-muted">{{ $product->description ?? '-' }}</p>

        <div class="d-flex gap-2">
          <a href="{{ url('/') }}" class="btn btn-outline-secondary">← Kembali</a>

          <form action="{{ url('/cart/add') }}" method="POST" class="ms-auto">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button class="btn btn-success" {{ (($product->stock ?? 0) <= 0) ? 'disabled' : '' }}>
              Tambah ke Cart
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
