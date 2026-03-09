@extends('layouts.admin')

@section('admin-title', 'Support Tickets')

@section('admin-content')
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Customer Support Tickets</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 mb-4">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td>#{{ $ticket->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $ticket->name }}</div>
                                    <small class="text-muted">{{ $ticket->email }}</small>
                                </td>
                                <td>{{ $ticket->subject }}</td>
                                <td>
                                    @php
                                        $pClass = [
                                            'low' => 'bg-secondary',
                                            'medium' => 'bg-info',
                                            'high' => 'bg-warning',
                                            'urgent' => 'bg-danger'
                                        ][$ticket->priority] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $pClass }} text-capitalize">{{ $ticket->priority }}</span>
                                </td>
                                <td>
                                    @php
                                        $sClass = [
                                            'pending' => 'bg-warning',
                                            'open' => 'bg-primary',
                                            'resolved' => 'bg-success',
                                            'closed' => 'bg-dark'
                                        ][$ticket->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $sClass }} text-capitalize">{{ $ticket->status }}</span>
                                </td>
                                <td>{{ $ticket->created_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#ticketModal{{ $ticket->id }}">
                                        <i class="fas fa-eye me-1"></i> View
                                    </button>
                                </td>
                            </tr>

                            <!-- Ticket View Modal -->
                            <div class="modal fade" id="ticketModal{{ $ticket->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header border-0 bg-light p-4">
                                            <h5 class="modal-title fw-bold">Ticket #{{ $ticket->id }}: {{ $ticket->subject }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <label class="small text-muted text-uppercase fw-bold">Customer Info</label>
                                                    <p class="mb-0"><strong>{{ $ticket->name }}</strong></p>
                                                    <p class="text-primary">{{ $ticket->email }}</p>
                                                </div>
                                                <div class="col-md-6 text-md-end">
                                                    <label class="small text-muted text-uppercase fw-bold">Submitted At</label>
                                                    <p>{{ $ticket->created_at->format('M d, Y - h:i A') }}</p>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="small text-muted text-uppercase fw-bold">Problem
                                                    Description</label>
                                                <div class="bg-light p-3 rounded-3 mt-1">
                                                    {{ $ticket->message }}
                                                </div>
                                            </div>

                                            @if($ticket->attachment)
                                                <div class="mb-4">
                                                    <label class="small text-muted text-uppercase fw-bold">Attachment</label>
                                                    <div class="mt-1">
                                                        <a href="{{ asset($ticket->attachment) }}" target="_blank"
                                                            class="btn btn-sm btn-outline-dark">
                                                            <i class="fas fa-paperclip me-2"></i> View Attachment
                                                        </a>
                                                    </div>
                                                </div>
                                            @endif

                                            <form action="{{ route('admin.support-tickets.update', $ticket->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label
                                                            class="form-label small text-muted text-uppercase fw-bold">Priority</label>
                                                        <select name="priority" class="form-select border-0 bg-light">
                                                            <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Low</option>
                                                            <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                                                            <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>High</option>
                                                            <option value="urgent" {{ $ticket->priority == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label
                                                            class="form-label small text-muted text-uppercase fw-bold">Status</label>
                                                        <select name="status" class="form-select border-0 bg-light">
                                                            <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                                                            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                            <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mt-4">
                                                        <button type="submit"
                                                            class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Update
                                                            Ticket</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No support tickets found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tickets->links() }}
            </div>
        </div>
    </div>
@endsection