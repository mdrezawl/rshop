@extends('layouts.master')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-3">
                @include('components.user-sidebar')
            </div>
            <div class="col-md-9">
                <div class="card-soft">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-chat-dots me-2 text-primary"></i>My Messages</h5>
                    </div>
                    <div class="card-body p-0">
                        @if($conversations->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($conversations as $conversation)
                                    <a href="{{ route('user.chat.show', $conversation->id) }}"
                                        class="list-group-item list-group-item-action py-3 {{ $conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role == 'seller' ? 'bg-light' : '' }}">
                                        <div class="d-flex w-100 justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width: 45px; height: 45px;">
                                                        {{ strtoupper(substr($conversation->seller->shop_name ?? 'S', 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-dark">
                                                        {{ $conversation->seller->shop_name ?? 'Seller' }}
                                                    </h6>
                                                    @if($conversation->product)
                                                        <small class="text-muted d-block mb-1">Product:
                                                            {{ $conversation->product->name }}</small>
                                                    @endif
                                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 300px;">
                                                        {{ $conversation->latestMessage->message ?? 'No messages yet' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <small
                                                    class="text-muted d-block">{{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}</small>
                                                @if($conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role == 'seller')
                                                    <span class="badge bg-primary rounded-pill mt-1">New</span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-chat-left-text text-muted" style="font-size: 3rem;"></i>
                                <p class="mt-3 text-muted">You don't have any conversations yet.</p>
                                <a href="{{ route('home') }}" class="btn btn-primary btn-sm px-4 rounded-pill">Shop Now</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .list-group-item {
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
            border-left: 3px solid #3F72AF;
        }

        .list-group-item.bg-light {
            border-left: 3px solid #3F72AF;
        }
    </style>
@endsection