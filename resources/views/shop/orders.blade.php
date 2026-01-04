@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Riwayat Pesanan</h3>

    @if($orders->count() == 0)
        <p>Belum ada pesanan.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Nama</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                <tr>
                    <td>{{ $o->invoice }}</td>
                    <td>{{ $o->customer_name }}</td>
                    <td>Rp {{ number_format($o->total) }}</td>
                    <td>
                        <span class="badge bg-info">{{ $o->status }}</span>
                    </td>
                    <td>
                        <a href="{{ url('/invoice/'.$o->invoice) }}" class="btn btn-sm btn-primary">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
