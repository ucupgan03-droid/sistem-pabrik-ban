@extends('layouts.app')

@section('content')
<div style="padding: 10px;">
    
    <!-- Banner Selamat Datang -->
    <div style="background-color: #18181b; border: 1px solid #27272a; border-radius: 12px; padding: 30px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
        <div>
            <h3 style="color: #ffffff; font-weight: bold; margin: 0; font-size: 24px;">Halo, Administrator! 👋</h3>
            <p style="color: #a1a1aa; margin: 10px 0 0 0;">Selamat datang di sistem manajemen produksi <span style="color: #06b6d4; font-weight: bold;">PT Ban Motor Jaya</span>.</p>
        </div>
        <div>
            <!-- Animasi Gear -->
            <i class="fas fa-cog fa-spin" style="font-size: 50px; color: #06b6d4; filter: drop-shadow(0 0 10px #06b6d4);"></i>
        </div>
    </div>

    <!-- Kartu Ringkasan (Grid Manual) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        
        <!-- Total Stok -->
        <div style="background-color: #18181b; border: 1px solid #27272a; border-left: 4px solid #3b82f6; border-radius: 12px; padding: 20px;">
            <h3 style="color: #a1a1aa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Total Stok Ban</h3>
            <p style="color: #ffffff; font-size: 32px; font-weight: bold; margin: 10px 0 0 0;">{{ number_format($total_stok) }} <span style="color: #3b82f6; font-size: 16px;">Pcs</span></p>
        </div>

        <!-- Jenis Ban -->
        <div style="background-color: #18181b; border: 1px solid #27272a; border-left: 4px solid #06b6d4; border-radius: 12px; padding: 20px;">
            <h3 style="color: #a1a1aa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Jenis Ban Terdaftar</h3>
            <p style="color: #ffffff; font-size: 32px; font-weight: bold; margin: 10px 0 0 0;">{{ $total_jenis }} <span style="color: #06b6d4; font-size: 16px;">Model</span></p>
        </div>

        <!-- Nilai Inventaris -->
        <div style="background-color: #18181b; border: 1px solid #27272a; border-left: 4px solid #a855f7; border-radius: 12px; padding: 20px;">
            <h3 style="color: #a1a1aa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Estimasi Nilai Inventaris</h3>
            <p style="color: #ffffff; font-size: 32px; font-weight: bold; margin: 10px 0 0 0;">Rp {{ number_format($total_harga, 0, ',', '.') }}</p>
        </div>

    </div>

    <!-- Menu Cepat -->
    <div style="background-color: #18181b; border: 1px solid #27272a; border-radius: 12px; padding: 20px;">
        <h3 style="color: #ffffff; font-size: 18px; font-weight: bold; margin: 0 0 15px 0;">Menu Cepat</h3>
        <a href="{{ route('bans.index') }}" style="display: inline-block; background-color: #2563eb; color: #ffffff; text-decoration: none; font-weight: bold; padding: 12px 24px; border-radius: 8px; box-shadow: 0 0 15px rgba(37,99,235,0.4); transition: 0.3s;">
            <i class="fas fa-boxes" style="margin-right: 8px;"></i> Kelola Data Stok Ban
        </a>
    </div>

</div>
@endsection