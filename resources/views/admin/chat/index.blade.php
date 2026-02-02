@extends('layouts.admin')

@section('admin-content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-comments me-2"></i>Seller Support Chat</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newChatModal">
                        <i class="fas fa-plus me-1"></i> New Chat
                    </button>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Seller</th>
                                        <th>Last Message</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($conversations as $conversation)
                                        <tr
                                            class="{{ $conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role == 'seller' ? 'bg-light fw-bold' : '' }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px;">
                                                        {{ strtoupper(substr($conversation->seller->shop_name ?? 'S', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="text-dark">
                                                            {{ $conversation->seller->shop_name ?? 'Seller' }}</div>
                                                        <small
                                                            class="text-muted">{{ $conversation->seller->name ?? '' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small text-muted text-truncate" style="max-width: 350px;">
                                                    <span
                                                        class="fw-bold">{{ $conversation->latestMessage ? ($conversation->latestMessage->sender_role == 'admin' ? 'You: ' : '') : '' }}</span>
                                                    {{ $conversation->latestMessage->message ?? 'No messages' }}
                                                    <br>
                                                    <small
                                                        class="text-xs">{{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}</small>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role == 'seller')
                                                    <span class="badge bg-danger rounded-pill">New Message</span>
                                                @else
                                                    <span class="badge bg-light text-muted border">Active</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.chat.show', $conversation->id) }}"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    <i class="fas fa-reply me-1"></i> Open Chat
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fas fa-comment-slash fa-3x mb-3"></i>
                                                <p>No active conversations.</p>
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

    <!-- New Chat Modal -->
    <div class="modal fade" id="newChatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold">Start New Chat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;">
                        @foreach($sellers as $seller)
                            <form action="{{ route('admin.chat.start') }}" method="POST"
                                class="list-group-item list-group-item-action p-3">
                                @csrf
                                <input type="hidden" name="seller_id" value="{{ $seller->id }}">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-secondary text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            {{ strtoupper(substr($seller->shop_name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark">{{ $seller->shop_name }}</h6>
                                            <small class="text-muted">{{ $seller->name }} • {{ $seller->email }}</small>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill">
                                        <i class="fas fa-paper-plane me-1"></i> Message
                                    </button>
                                </div>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection