@extends('template.layout')

@section('title', 'Laporan')

@section('content')
<div class="mb-4">

    <div class="d-flex align-items-center mb-2">
        <i class="bi bi-graph-up me-2 text-primary fs-4"></i>
        <h3 class="mb-0 fw-bold">Laporan Laba Rugi</h3>
    </div>

    <p class="text-muted mb-2">
        Analisis keuangan dan performa bisnis
    </p>

    <hr class="mt-2">
    
</div>
<div class="card p-3 mb-3 border-0 shadow-sm">
    <form method="GET" class="d-flex gap-2">

        <select name="month" class="form-select">
            @foreach ($months as $key => $m)
                <option value="{{ $key }}" {{ $month == $key ? 'selected' : '' }}>
                    {{ $m }}
                </option>
            @endforeach
        </select>

        <select name="year" class="form-select">
            @foreach ($years as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-primary">Filter</button>
        <a href="{{route('report.labaRugi')}}" class="btn btn-secondary">Reset</a>
    </form>
</div>

{{-- RINGKASAN TOP --}}
<div class="row g-3 mb-3">
    {{-- PENJUALAN --}}
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary text-uppercase">Penjualan</small>
                    <h4 class="fw-bold text-success mb-0">
                        + Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}
                    </h4>
                </div>
                <i class="bi bi-cash-stack fs-2 text-success"></i>
            </div>
        </div>
    </div>

    {{-- Pendapatan --}}
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary text-uppercase">Pendapatan</small>
                    <h4 class="fw-bold text-success mb-0">
                        + Rp {{ number_format($income ?? 0, 0, ',', '.') }}
                    </h4>
                </div>
                <i class="bi bi-cash-stack fs-2 text-success"></i>
            </div>
        </div>
    </div>

    {{-- HPP --}}
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary text-uppercase">HPP</small>
                    <h4 class="fw-bold text-danger mb-0">
                        - Rp {{ number_format($hpp ?? 0, 0, ',', '.') }}
                    </h4>
                </div>
                <i class="bi bi-box-seam fs-2 text-danger"></i>
            </div>
        </div>
    </div>

    {{-- OPERASIONAL --}}
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary text-uppercase">Operasional</small>
                    <h4 class="fw-bold text-danger mb-0">
                        - Rp {{ number_format($expense ?? 0, 0, ',', '.') }}
                    </h4>
                </div>
                <i class="bi bi-receipt fs-2 text-danger"></i>
            </div>
        </div>
    </div>
</div>

{{-- LABA --}}
<div class="row g-3 mb-3">
    {{-- LABA KOTOR --}}
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary text-uppercase">Laba Kotor</small>
                    <h4 class="fw-bold mb-0 {{ $labaKotor >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $labaKotor >= 0 ? '+' : '-' }} 
                        Rp {{ number_format(abs($labaKotor ?? 0), 0, ',', '.') }}
                    </h4>
                </div>
                <i class="bi bi-graph-up-arrow fs-2 {{ $labaKotor >= 0 ? 'text-success' : 'text-danger' }}"></i>
            </div>
        </div>
    </div>

    {{-- LABA BERSIH --}}
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary text-uppercase">Laba Bersih</small>
                    <h4 class="fw-bold mb-0 {{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $labaBersih >= 0 ? '+' : '-' }} 
                        Rp {{ number_format(abs($labaBersih ?? 0), 0, ',', '.') }}
                    </h4>
                </div>
                <i class="bi {{ $labaBersih >= 0 ? 'bi-emoji-smile' : 'bi-emoji-frown' }} fs-2 {{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}"></i>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="card p-3 shadow-sm border-0">
    <div class="fw-bold mb-3">
        <i class="bi bi-bar-chart-steps pe-2"></i>
        Analisis Laba Rugi {{ $year }}
    </div>
    <div style="height: 400px; position: relative;">
        <canvas id="profitChart"></canvas>
    </div>
</div>

<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white fw-bold">
        <i class="bi bi-table me-2"></i>
        Detail Per Bulan {{ $year }}
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Bulan</th>
                        <th>Pendapatan</th>
                        <th>Penjualan</th>
                        <th>HPP</th>
                        <th>Operasional</th>
                        <th>Laba Kotor</th>
                        <th>Laba Bersih</th>
                        <th>Margin</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($chartData as $data)

                    <tr>
                        <td>{{ $months[$data['month']] }}</td>

                        <td class="text-success fw-semibold">
                            + Rp {{ number_format($data['income'],0,',','.') }}
                        </td>

                        <td class="text-success fw-semibold">
                            + Rp {{ number_format($data['sales'],0,',','.') }}
                        </td>

                        <td class="text-danger">
                            - Rp {{ number_format($data['hpp'],0,',','.') }}
                        </td>

                        <td>
                            <button class="btn btn-sm btn-outline-secondary me-1"
                                onclick="toggleRow({{ $loop->index }})">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            Rp {{ number_format($data['expense'],0,',','.') }}
                        </td>

                        <td class="fw-semibold {{ $data['gross_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $data['gross_profit'] >= 0 ? '+' : '-' }}
                            Rp {{ number_format(abs($data['gross_profit']),0,',','.') }}
                        </td>

                        <td class="fw-bold {{ $data['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $data['net_profit'] >= 0 ? '+' : '-' }}
                            Rp {{ number_format(abs($data['net_profit']),0,',','.') }}
                        </td>

                        <td>
                            @if($data['sales'] > 0)
                                <span class="badge {{ ($data['net_profit']/$data['sales']) >= 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ number_format(($data['net_profit']/$data['sales'])*100, 2) }}%
                                </span>
                            @else
                                <span class="badge bg-secondary">0%</span>
                            @endif
                        </td>
                    </tr>

                    {{-- DETAIL --}}
                    <tr id="detail-{{ $loop->index }}" style="display: none;">
                        <td colspan="9" class="bg-light">

                            <div class="p-2">
                                <strong>Rincian Biaya:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($data['expense_details'] as $item)
                                        <li>
                                            {{ $item->category }} -
                                            Rp {{ number_format($item->total,0,',','.') }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </td>
                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js not loaded!');
        return;
    }
    
    const canvas = document.getElementById('profitChart');
    if (!canvas) return;
    
    const chartData = @json($chartData);
    const months = @json($months);
    
    if (!chartData || chartData.length === 0) return;
    
    const labels = [];
    const salesData = [];
    const hppData = [];
    const incomeData = [];
    const expenseData = [];
    const netProfitData = [];
    
    chartData.forEach(function(item) {
        if (item && item.month) {
            labels.push(months[item.month] ? months[item.month].substring(0, 3) : 'Unknown');
            salesData.push(item.sales || 0);
            incomeData.push(item.income || 0);
            hppData.push(-(item.hpp || 0));
            expenseData.push(-(item.expense || 0));
            netProfitData.push(item.net_profit || 0);
        }
    });
    
    if (window.profitChart instanceof Chart) {
        window.profitChart.destroy();
    }
    
    window.profitChart = new Chart(canvas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Penjualan',
                    data: salesData,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52,152,219,0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Pendapatan',
                    data: incomeData,
                    borderColor: '#1adb00',
                    backgroundColor: 'rgba(26, 219, 0, 0.295)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'HPP',
                    data: hppData,
                    borderColor: '#f39c12',
                    backgroundColor: 'rgba(243,156,18,0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Biaya Operasional',
                    data: expenseData,
                    borderColor: '#5bc0de',
                    backgroundColor: 'rgba(91,192,222,0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Laba Bersih',
                    data: netProfitData,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231,76,60,0.1)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 8 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + 
                                new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            }
        }
    });
});

function toggleRow(index) {
    const row = document.getElementById('detail-' + index);
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}
</script>
@endpush
@endsection