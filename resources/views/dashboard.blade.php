{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard CRM')

@section('content')

    <!-- Welcome Section -->
    <x-welcome-sesion>
        <h2 class="text-3xl font-bold mb-2">Manajemen Proposal</h2>
        <p class="text-gray-200 text-lg">Kelola semua proposal yang sedang berjalan</p>
    </x-welcome-section>

    <!-- KPI Section -->
    <x-kpi>
        <x-kpi-card title="Total Customer" value="2,847" icon="fas fa-users" color="blue" change="+12%" />
        <x-kpi-card title="Proposal Terkirim" value="1,249" icon="fas fa-file-alt" color="purple" change="+8%" />
        <x-kpi-card title="Tingkat Konversi" value="68.4%" icon="fas fa-chart-line" color="green" change="+3.2%" />
        <x-kpi-card title="Total Pendapatan" value="Rp 8.4M" icon="fas fa-dollar-sign" color="yellow" change="+18%" />
        <x-kpi-card title="Total Pengunjung" value="100" icon="fas fa-user" color="blue" change="+10%" />
        <x-kpi-card title="Tim Aktif" value="12" icon="fas fa-signal" color="green" change="Online" />
    </x-kpi>

    <!-- Charts Section (dimatiin dulu) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <x-card title="Distribusi Geografis Customer">
        <x-chart 
            id="geoChart"
            type="doughnut"
            :labels="['Jakarta','Surabaya','Bandung','Medan','Makassar','Semarang','Lainnya']"
            :datasets="[
                [
                    'data' => [35,20,15,12,8,6,4],
                    'backgroundColor' => ['#3b82f6','#10b981','#f59e0b','#ef4444','#06b6d4','#8b5cf6','#6b7280'],
                    'borderWidth' => 0,
                    'hoverOffset' => 10
                ]
            ]"
            :options="[
                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                        'labels' => ['usePointStyle' => true, 'padding' => 20]
                    ]
                ]
            ]"
        />
    </x-card>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <x-card title="Distribusi Industri">
        <x-chart 
            id="industryChart"
            type="bar"
            :labels="['Teknologi','Keuangan','Manufaktur','Ritel','Pemerintahan','Pendidikan']"
            :datasets="[
                [
                    'label' => 'Jumlah Customer',
                    'data' => [40,25,20,15,10,5],
                    'backgroundColor' => '#3b82f6'
                ]
            ]"
        />
    </x-card>
</div>

@endsection
