@extends('layouts.master')
@section('content')

<!-- Dashboard Header -->
<div class="dashboard-header mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="dashboard-title">🌿 Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="dashboard-subtitle">Track your orders and discover amazing products</p>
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
                        <a href="{{ route('produk.index') }}" class="btn btn-success btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-magnify me-2"></i>
                            Browse Products
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('penjualan-order.index') }}" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-shopping-cart me-2"></i>
                            My Orders
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('notifications.index') }}" class="btn btn-info btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-bell-outline me-2"></i>
                            Notifications
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="#" class="btn btn-secondary btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-account-settings me-2"></i>
                            Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-shopping-cart text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ $myOrdersCount ?? 0 }}">0</h3>
                        <p class="stat-label mb-0">My Orders</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-package-variant text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ $availableProductsCount ?? 0 }}">0</h3>
                        <p class="stat-label mb-0">Available Products</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon">
                        <i class="mdi mdi-cash text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="stat-number mb-0" data-target="{{ $totalSpent ?? 0 }}">0</h3>
                        <p class="stat-label mb-0">Total Spent</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Purchase History Chart and Recent Orders -->
<div class="row mb-4">
    <!-- Purchase History Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-chart-line text-success me-2"></i>
                    My Purchase History
                </h5>
            </div>
            <div class="card-body">
                <canvas id="purchaseChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-history text-info me-2"></i>
                    Recent Orders
                </h5>
            </div>
            <div class="card-body">
                @php
                    $recentOrders = Auth::user()->penjualanOrders()->latest()->take(5)->get();
                @endphp
                @forelse($recentOrders as $order)
                <div class="d-flex align-items-center mb-3">
                    <div class="order-avatar me-3">
                        <i class="mdi mdi-shopping-cart"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $order->no_order }}</h6>
                        <small class="text-muted">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'confirmed' ? 'info' : 'primary')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="mdi mdi-shopping-outline text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">No orders yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Popular Products and Recommendations -->
<div class="row mb-4">
    <!-- Popular Products -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-trophy text-warning me-2"></i>
                    Popular Products
                </h5>
            </div>
            <div class="card-body">
                @php
                    $popularProducts = \App\Models\Produk::take(5)->get();
                @endphp
                @forelse($popularProducts as $produk)
                <div class="product-item d-flex align-items-center mb-3 p-3 border rounded">
                    <div class="product-avatar me-3">
                        {{ substr($produk->nama_produk, 0, 1) }}
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $produk->nama_produk }}</h6>
                        <p class="mb-1 text-success fw-bold">Rp {{ number_format($produk->harga_jual ?? $produk->harga, 0, ',', '.') }}</p>
                        <small class="text-muted">Stock: {{ $produk->stok }}</small>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-eye"></i> View
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="mdi mdi-package-variant-closed text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">No products available</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Personalized Recommendations -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-star-outline text-danger me-2"></i>
                    Recommended for You
                </h5>
            </div>
            <div class="card-body">
                @php
                    $recommendedProducts = \App\Models\Produk::where('stok', '>', 0)->inRandomOrder()->take(5)->get();
                @endphp
                @forelse($recommendedProducts as $produk)
                <div class="product-item d-flex align-items-center mb-3 p-3 border rounded">
                    <div class="product-avatar me-3">
                        {{ substr($produk->nama_produk, 0, 1) }}
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $produk->nama_produk }}</h6>
                        <p class="mb-1 text-success fw-bold">Rp {{ number_format($produk->harga_jual ?? $produk->harga, 0, ',', '.') }}</p>
                        <small class="text-muted">Stock: {{ $produk->stok }}</small>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-success btn-sm">
                            <i class="mdi mdi-cart-plus"></i> Add to Cart
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="mdi mdi-lightbulb-outline text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">No recommendations available</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Notifications Section -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-bell-outline text-warning me-2"></i>
                    Latest Notifications
                </h5>
                <a href="{{ route('notifications.index') }}" class="btn btn-success btn-sm">
                    <i class="mdi mdi-bell-plus"></i> View All
                </a>
            </div>
            <div class="card-body">
                @php
                    $notifications = Auth::user()->notifications()->latest()->take(5)->get();
                @endphp
                @forelse($notifications as $notification)
                <div class="notification-item d-flex align-items-center mb-3 p-3 border rounded">
                    <div class="notification-icon me-3">
                        <i class="mdi mdi-bell-outline text-info"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                        <p class="mb-1">{{ $notification->data['message'] ?? '' }}</p>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="text-end">
                        @if(!$notification->read_at)
                        <span class="badge bg-danger">New</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="mdi mdi-bell-off-outline text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">No notifications yet</p>
                </div>
                @endforelse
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

.product-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1rem;
}

.order-avatar {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    background: linear-gradient(135deg, #17a2b8, #138496);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.notification-icon {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.product-item, .notification-item {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef !important;
}

.product-item:hover, .notification-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-color: #28a745 !important;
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
    $purchaseData = Auth::user()->penjualanOrders()
        ->where('status', 'delivered')
        ->selectRaw('DATE(tanggal_order) as date, SUM(total_harga) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->take(7)
        ->get()
        ->pluck('total', 'date')
        ->toArray();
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

    // Purchase History Chart
    const purchaseCtx = document.getElementById('purchaseChart').getContext('2d');

    const purchaseData = @json($purchaseData);
    const purchaseLabels = Object.keys(purchaseData);
    const purchaseValues = Object.values(purchaseData);

    new Chart(purchaseCtx, {
        type: 'line',
        data: {
            labels: purchaseLabels.map(date => new Date(date).toLocaleDateString()),
            datasets: [{
                label: 'Purchase Amount (Rp)',
                data: purchaseValues,
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderColor: '#28a745',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#28a745',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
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
});
</script>
@endpush
