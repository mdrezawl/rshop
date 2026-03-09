@extends('layouts.seller')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div
                        class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                        <div class="text-center text-sm-start">
                            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-comments me-2"></i>My Chats</h5>
                            <p class="text-muted small mb-0">Respond to customers and contact support.</p>
                        </div>
                        <form action="{{ route('seller.chat.contact-support') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary rounded-pill shadow-sm text-nowrap">
                                <i class="fas fa-headset me-2"></i> Contact Support
                            </button>
                        </form>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-nowrap">
                                    <tr>
                                        <th class="ps-4">Customer</th>
                                        <th>Linked Product</th>
                                        <th>Last Message</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($conversations as $conversation)
                                        <tr
                                            class="{{ $conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role != 'seller' ? 'bg-light fw-bold' : '' }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    @if($conversation->admin_id)
                                                        <div class="avatar-sm bg-danger text-white rounded-circle me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                            style="width: 40px; height: 40px;">
                                                            <i class="fas fa-user-shield"></i>
                                                        </div>
                                                        <div>
                                                            <div class="text-dark fw-bold text-nowrap">Support Team <span
                                                                    class="badge bg-danger ms-1">Admin</span></div>
                                                            <small
                                                                class="text-muted">{{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}</small>
                                                        </div>
                                                    @else
                                                        <div class="avatar-sm bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                            style="width: 40px; height: 40px;">
                                                            {{ strtoupper(substr($conversation->user->name ?? 'C', 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div class="text-dark fw-bold text-nowrap">
                                                                {{ $conversation->user->name ?? 'Customer' }}
                                                            </div>
                                                            <small
                                                                class="text-muted">{{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}</small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($conversation->product)
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $conversation->product->mainImage }}" class="rounded me-2"
                                                            style="width: 32px; height: 32px; object-fit: cover;">
                                                        <span class="small text-truncate"
                                                            style="max-width: 200px;">{{ $conversation->product->name }}</span>
                                                    </div>
                                                @else
                                                    @if($conversation->admin_id)
                                                        <span class="text-secondary small">Seller Support</span>
                                                    @else
                                                        <span class="text-muted small">General Inquiry</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                <div class="small text-muted text-truncate" style="max-width: 250px;">
                                                    {{ $conversation->latestMessage->message ?? 'No messages' }}
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role != 'seller')
                                                    <span class="badge bg-danger rounded-pill">New Message</span>
                                                @else
                                                    <span class="badge bg-light text-muted border">Replied</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('seller.chat.show', $conversation->id) }}"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 text-nowrap">
                                                    <i class="fas fa-reply me-1"></i> Open Chat
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-comment-slash fa-3x mb-3"></i>
                                                <p>No messages from customers yet.</p>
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
    </div>
@endsection