@extends('layouts.app')

@section('title', isset($pemasukan) ? 'Edit Pemasukan' : 'Tambah Pemasukan')
@section('page-title', isset($pemasukan) ? 'Edit Pemasukan' : 'Tambah Pemasukan')
@section('breadcrumb', 'Beranda / Keuangan / ' . (isset($pemasukan) ? 'Edit' : 'Tambah'))

@section('content')

<div class="card" style="max-width:600px;">
    <div class="card-header">
        <i class="fa-solid fa-arrow-trend-up" style="color:#1e6f5c;"></i>
        <span class="card-title">{{ isset($pemasukan) ? 'Edit Data Pemasukan' : 'Form Tambah Pemasukan' }}</span>
    </div>
    <div style="padding:24px;">

        @if(isset($pemasukan))
            <form action="{{ route('pemasukan.update', $pemasukan) }}" method="POST">
            @method('PUT')
        @else
            <form action="{{ route('pemasukan.store') }}" method="POST">
        @endif
        @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Uraian</label>
                <input type="text" name="uraian" class="form-control"
                    value="{{ old('uraian', $pemasukan->uraian ?? '') }}"
                    placeholder="Keterangan pemasukan" required>
                @error('uraian')<div style="color:#dc2626; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Jumlah (Rp)</label>
                <input type="number" name="jumlah" class="form-control"
                    value="{{ old('jumlah', $pemasukan->jumlah ?? '') }}"
                    placeholder="0" min="0" required>
                @error('jumlah')<div style="color:#dc2626; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                    value="{{ old('tanggal', isset($pemasukan) ? \Carbon\Carbon::parse($pemasukan->tanggal)->format('Y-m-d') : today()->format('Y-m-d')) }}"
                    required>
                @error('tanggal')<div style="color:#dc2626; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">
                    Donatur <span style="color:#9db8ac;">(opsional)</span>
                </label>
                <select name="donatur_id" class="form-control" style="padding:8px 12px;">
                    <option value="">— Tanpa Donatur —</option>
                    @foreach($donatur as $d)
                        <option value="{{ $d->id }}"
                            {{ old('donatur_id', $pemasukan->donatur_id ?? '') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama }}
                        </option>
                    @endforeach
                </select>
                @error('donatur_id')<div style="color:#dc2626; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    {{ isset($pemasukan) ? 'Update' : 'Simpan' }}
                </button>
                <a href="{{ route('pemasukan.index') }}" class="btn btn-outline">Batal</a>
            </div>

        </form>
    </div>
</div>

@endsection