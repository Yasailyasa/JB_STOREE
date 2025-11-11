@extends('layouts.master')
@section('content')

<!-- Dashboard Header -->
<div class="dashboard-header mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="dashboard-title">🌿 JB STORE Admin Dashboard</h1>
            <p class="dashboard-subtitle">Monitor your store performance and manage operations</p>
        </div>
        <div class="col-lg-4 text-end">
            <div class="date-time">
                <div class="current-date">{{ date('l, F j, Y') }}</div>
                <div class="current-time" id="currentTime">{{ date('H:i:s') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm quick-actions-card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="mdi mdi-flash text-warning me-2"></i>
                    Quick Actions
                </h5>
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('produk.create') }}" class="btn btn-success btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-plus-circle me-2"></i>
                            Add Product
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('penjualan-order.index') }}" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-shopping-cart me-2"></i>
                            View Orders
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('user.index') }}" class="btn btn-info btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-account-group me-2"></i>
                            Manage Users
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="#" class="btn btn-secondary btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-chart-bar me-2"></i>
                            Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-shopping-cart text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ \App\Models\PenjualanOrder::count() }}">0</h3>
                        <p class="stat-label mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-package-variant text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ \App\Models\Produk::count() }}">0</h3>
                        <p class="stat-label mb-0">Total Products</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-account-group text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ \App\Models\User::where('role', 'user')->count() }}">0</h3>
                        <p class="stat-label mb-0">Total Customers</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-cash text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ \App\Models\PenjualanOrder::where('status', 'delivered')->sum('total_harga') }}">0</h3>
                        <p class="stat-label mb-0">Total Revenue</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-chart-bar text-success me-2"></i>
                    Revenue Growth
                </h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Status Pie Chart -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-chart-pie text-info me-2"></i>
                    Order Status
                </h5>
            </div>
            <div class="card-body">
                <canvas id="orderStatusChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Top Products and Low Stock Alerts Row -->
<div class="row mb-4">
    <!-- Top Products -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-trophy text-warning me-2"></i>
                    Top Products
                </h5>
            </div>
            <div class="card-body">
                @php
                    $topProducts = \App\Models\DetailPenjualan::with('produk')
                        ->selectRaw('produk_id, SUM(jumlah) as total_sold')
                        ->groupBy('produk_id')
                        ->orderBy('total_sold', 'desc')
                        ->take(5)
                        ->get();
                @endphp
                @forelse($topProducts as $detail)
                <div class="d-flex align-items-center mb-3">
                    <div class="product-avatar me-3">
                        {{ substr($detail->produk->nama_produk ?? 'N/A', 0, 1) }}
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $detail->produk->nama_produk ?? 'Product not found' }}</h6>
                        <small class="text-muted">{{ $detail->total_sold }} sold</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success">{{ $detail->total_sold }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="mdi mdi-package-variant-closed text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">No sales data yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-alert-circle text-danger me-2"></i>
                    Low Stock Alerts
                </h5>
            </div>
            <div class="card-body">
                @php
                    $lowStockProducts = \App\Models\Produk::where('stok', '<=', 10)->take(5)->get();
                @endphp
                @forelse($lowStockProducts as $product)
                <div class="d-flex align-items-center mb-3">
                    <div class="stock-indicator me-3 {{ $product->stok <= 5 ? 'low' : 'medium' }}">
                        <i class="mdi mdi-package-variant-closed"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $product->nama_produk }}</h6>
                        <small class="text-muted">Stock: {{ $product->stok }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge {{ $product->stok <= 5 ? 'bg-danger' : 'bg-warning' }}">{{ $product->stok }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="mdi mdi-check-circle text-success" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">All products are well stocked</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-history text-warning me-2"></i>
                    Recent Orders
                </h5>
                <a href="{{ route('penjualan-order.index') }}" class="btn btn-success btn-sm">
                    <i class="mdi mdi-plus"></i> View All Orders
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $orders = \App\Models\PenjualanOrder::with('user')->latest()->take(5)->get();
                            @endphp
                            @forelse($orders as $order)
                            <tr class="table-row-hover">
                                <td>
                                    <span class="fw-bold text-primary">{{ $order->no_order }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2">
                                            {{ substr($order->user ? $order->user->name : 'N/A', 0, 1) }}
                                        </div>
                                        <span>{{ $order->user ? $order->user->name : 'User not found' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'confirmed' ? 'info' : 'primary')) }} px-2 py-1">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->tanggal_order->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('penjualan-order.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="mdi mdi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="mdi mdi-shopping-outline text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-2">No orders yet</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.dashboard-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #28a745 100%);
    background-size: 200% 200%;
    animation: gradientShift 8s ease infinite;
    padding: 2rem;
    border-radius: 15px;
    color: white;
    margin: 0 -15px;
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.dashboard-title {
    font-size: 2.2rem;
    font-weight: 800;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    margin-bottom: 0.5rem;
}

.dashboard-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.date-time {
    text-align: right;
}

.current-date {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.current-time {
    font-size: 1.4rem;
    font-weight: 800;
    color: rgba(255,255,255,0.9);
}

.stat-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 15px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #28a745, #20c997);
    border-radius: 0 4px 4px 0;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(40, 167, 69, 0.15);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, #28a745, #20c997);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: #28a745;
    transition: all 0.3s ease;
}

.stat-label {
    color: #6c757d;
    font-weight: 500;
}

.avatar-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
}

.product-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
}

.stock-indicator {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.stock-indicator.low {
    background: linear-gradient(135deg, #dc3545, #fd7e14);
    color: white;
}

.stock-indicator.medium {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
    color: white;
}

.quick-actions-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border: 1px solid #e9ecef;
}

.quick-actions-card .btn {
    transition: all 0.3s ease;
    border: none;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.quick-actions-card .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.table-row-hover {
    transition: all 0.3s ease;
}

.table-row-hover:hover {
    background: linear-gradient(135deg, #f8f9fa, #ffffff) !important;
    transform: scale(1.01);
}

.card {
    border-radius: 15px !important;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

@media (max-width: 768px) {
    .dashboard-title {
        font-size: 1.8rem;
    }

    .dashboard-subtitle {
        font-size: 1rem;
    }

    .date-time {
        text-align: center;
        margin-top: 1rem;
    }

    .stat-card {
        margin-bottom: 1rem;
    }
}
</style>
@endpush

@php
    $revenueData = \App\Models\PenjualanOrder::where('status', 'delivered')
        ->selectRaw('DATE(tanggal_order) as date, SUM(total_harga) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->take(7)
        ->get()
        ->pluck('total', 'date')
        ->toArray();

    $statusData = [
        'pending' => \App\Models\PenjualanOrder::where('status', 'pending')->count(),
        'confirmed' => \App\Models\PenjualanOrder::where('status', 'confirmed')->count(),
        'processing' => \App\Models\PenjualanOrder::where('status', 'processing')->count(),
        'delivered' => \App\Models\PenjualanOrder::where('status', 'delivered')->count()
    ];
@endphp

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update time every second
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        document.getElementById('currentTime').textContent = timeString;
    }
    setInterval(updateTime, 1000);

    // Animated counters
    function animateCounter(element, target) {
        const start = 0;
        const duration = 2000;
        const step = (target - start) / (duration / 16);
        let current = start;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    }

    // Initialize counters
    document.querySelectorAll('.stat-number').forEach(element => {
        const target = parseInt(element.getAttribute('data-target'));
        if (!isNaN(target)) {
            animateCounter(element, target);
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');

    const revenueData = @json($revenueData);
    const revenueLabels = Object.keys(revenueData);
    const revenueValues = Object.values(revenueData);

    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: revenueLabels.map(date => new Date(date).toLocaleDateString()),
            datasets: [{
                label: 'Revenue (Rp)',
                data: revenueValues,
                backgroundColor: 'rgba(40, 167, 69, 0.8)',
                borderColor: '#28a745',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            }
        }
    });

    // Order Status Pie Chart
    const statusCtx = document.getElementById('orderStatusChart').getContext('2d');

    const statusData = @json($statusData);

    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Processing', 'Delivered'],
            datasets: [{
                data: [statusData.pending, statusData.confirmed, statusData.processing, statusData.delivered],
                backgroundColor: [
                    '#ffc107',
                    '#17a2b8',
                    '#007bff',
                    '#28a745'
                ],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverBorderWidth: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true,
                duration: 2000,
                easing: 'easeInOutQuart'
            }
        }
    });
});
</script>
@endpush
