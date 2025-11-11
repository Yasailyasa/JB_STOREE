@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">🔔 Notifikasi</h4>
                    @if($notifications->where('read_at', null)->count() > 0)
                        <a href="{{ route('notifications.markAllAsRead') }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-check-all"></i> Tandai Semua Dibaca
                        </a>
                    @endif
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($notifications->count() > 0)
                    <div class="list-group">
                        @foreach($notifications as $notification)
                            <div class="list-group-item {{ $notification->read_at ? '' : 'list-group-item-primary' }}">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">{{ $notification->data['title'] }}</h5>
                                    <small>{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">{{ $notification->data['message'] }}</p>
                                @if(!$notification->read_at)
                                    <a href="{{ route('notifications.markAsRead', $notification->id) }}" class="btn btn-sm btn-outline-primary">
                                        Tandai Dibaca
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="mdi mdi-bell-off-outline" style="font-size: 4rem; color: #ccc;"></i>
                        <h5 class="mt-3">Tidak ada notifikasi</h5>
                        <p class="text-muted">Anda belum memiliki notifikasi apapun.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
