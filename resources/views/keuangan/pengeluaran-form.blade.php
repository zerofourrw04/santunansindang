@extends('layouts.app')

@section('title', isset($pengeluaran) ? 'Edit Pengeluaran' : 'Tambah Pengeluaran')
@section('page-title', isset($pengeluaran) ? 'Edit Pengeluaran' : 'Tambah Pengeluaran Baru')
@section('breadcrumb', 'Beranda / Keuangan / Pengeluaran / Form')

@section('content')
<div style="max-width:560px;">
<div class="card">
    <div class="card-header">
        <i class="fa-solid fa-arrow-trend-down" style="color:#dc2626;"></i>
        <span class="card-title">Form Pengeluaran</span>
    </div>
    <div class="card-body">
        <form method="POST"
            action="{{ isset($pengeluaran) ? route('pengeluaran.update', $pengeluaran) : route('pengeluaran.store') }}">
            @csrf
            @if(isset($pengeluaran)) @method('PUT') @endif

            <div class="form-group">
                <label>Uraian <span style="color:#dc2626;">*</span></label>
                <input type="text" name="uraian"
                    class="form-control @error('uraian') is-invalid @enderror"
                    value="{{ old('uraian', $pengeluaran->uraian ?? '') }}"
                    placeholder="Keterangan pengeluaran">
                @error('uraian')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group">
                    <label>Jumlah (Rp) <span style="color:#dc2626;">*</span></label>
                    <input type="number" name="jumlah"
                        class="form-control @error('jumlah') is-invalid @enderror"
                        value="{{ old('jumlah', $pengeluaran->jumlah ?? '') }}"
                        placeholder="0" min="0">
                    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>Tanggal <span style="color:#dc2626;">*</span></label>
                    <input type="date" name="tanggal"
                        class="form-control @error('tanggal') is-invalid @enderror"
                        value="{{ old('tanggal', isset($pengeluaran) ? \Carbon\Carbon::parse($pengeluaran->tanggal)->format('Y-m-d') : today()->format('Y-m-d')) }}">
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>