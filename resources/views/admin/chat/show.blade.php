@extends('layouts.admin')

@section('admin-content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm d-flex flex-column"
                    style="height: calc(100vh - 150px); min-height: 500px;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="{{ route('admin.chat.index') }}"
                                class="btn btn-sm btn-light border rounded-circle me-3">
                                <i class="fas fa-arrow-left"></i>
                            </a>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $conversation->seller->shop_name ?? 'Seller' }}</h6>
                                <small class="text-muted">{{ $conversation->seller->name }}</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center bg-light p-2 rounded border">
                            <div class="small text-secondary">
                                <i class="fas fa-store me-1"></i> Seller Account
                            </div>
                        </div>
                    </div>

                    <div class="card-body bg-light-soft overflow-auto p-4" id="chatWindow"
                        style="background-color: #f0f2f5;">
                        <div class="d-flex flex-column gap-3">
                            @foreach($conversation->messages as $message)
                                <div
                                    class="d-flex {{ $message->sender_role == 'admin' ? 'justify-content-end' : 'justify-content-start' }}">
                                    <div class="max-75">
                                        <div
                                            class="message-bubble p-3 rounded-4 shadow-sm {{ $message->sender_role == 'admin' ? 'bg-primary text-white rounded-bottom-right-0' : 'bg-white text-dark rounded-bottom-left-0 border' }}">
                                            @if($message->attachment)
                                                <div class="mb-2">
                                                    @if($message->attachment_type == 'image')
                                                        <a href="javascript:void(0)"
                                                            onclick="viewImage('{{ asset('storage/' . $message->attachment) }}')">
                                                            <img src="{{ asset('storage/' . $message->attachment) }}" alt="Attachment"
                                                                class="img-fluid rounded border zoom-hover"
                                                                style="max-height: 200px; background: white; cursor: pointer;">
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('storage/' . $message->attachment) }}" target="_blank"
                                                            class="btn btn-sm btn-light border w-100 text-start text-dark">
                                                            <i class="fas fa-paperclip me-1"></i> Download Attachment
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                            {{ $message->message }}
                                        </div>
                                        <div
                                            class="small text-muted mt-1 {{ $message->sender_role == 'admin' ? 'text-end' : 'text-start' }}">
                                            {{ $message->created_at->format('h:i A') }}
                                            @if($message->sender_role == 'admin')
                                                <i
                                                    class="fas {{ $message->is_read ? 'fa-check-double text-primary' : 'fa-check' }} ms-1"></i>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="card-footer bg-white py-3">
                        <form action="{{ route('admin.chat.send', $conversation->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="input-group">
                                <button type="button" class="btn btn-light border"
                                    onclick="document.getElementById('fileInput').click()" title="Attach File">
                                    <i class="fas fa-paperclip"></i>
                                </button>
                                <input type="file" id="fileInput" name="attachment" class="d-none"
                                    onchange="updateFileName(this)">

                                <input type="text" name="message" class="form-control border bg-light px-4 py-2"
                                    placeholder="Type your message..." autocomplete="off">
                                <button class="btn btn-primary px-4 ms-2 rounded-3" type="submit">
                                    <i class="fas fa-paper-plane"></i> Send
                                </button>
                            </div>
                            <div id="fileNameDisplay" class="small text-muted mt-2 d-none">
                                <i class="fas fa-file me-1"></i> <span id="fileName"></span>
                                <button type="button" class="btn-close btn-close-xs ms-2 align-middle" onclick="clearFile()"
                                    aria-label="Remove attachment"></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .max-75 {
            max-width: 75%;
        }

        .message-bubble {
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .rounded-bottom-right-0 {
            border-bottom-right-radius: 2px !important;
        }

        .rounded-bottom-left-0 {
            border-bottom-left-radius: 2px !important;
        }

        .bg-light-soft {
            background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
        }

        #chatWindow::-webkit-scrollbar {
            width: 6px;
        }

        #chatWindow::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 10px;
        }
    </style>

    <!-- Image Viewer Modal -->
    <div id="imageViewer" class="position-fixed top-0 start-0 w-100 h-100 d-none justify-content-center align-items-center" 
         style="background: rgba(0,0,0,0.9); z-index: 9999; backdrop-filter: blur(5px);">
        <button type="button" class="btn btn-link text-white position-absolute top-0 end-0 m-4 fs-3" onclick="closeImageViewer()">
            <i class="fas fa-times"></i>
        </button>
        <img id="viewedImage" src="" alt="Full size" style="max-width: 90%; max-height: 90vh; object-fit: contain; box-shadow: 0 0 20px rgba(0,0,0,0.5);">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var chatWindow = document.getElementById('chatWindow');
            chatWindow.scrollTop = chatWindow.scrollHeight;

            // Close on click outside
            document.getElementById('imageViewer').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeImageViewer();
                }
            });

            // Close on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeImageViewer();
                }
            });
        });

        function updateFileName(input) {
            const display = document.getElementById('fileNameDisplay');
            const nameSpan = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                nameSpan.textContent = input.files[0].name;
                display.classList.remove('d-none');
            }
        }

        function clearFile() {
            const input = document.getElementById('fileInput');
            input.value = '';
            document.getElementById('fileNameDisplay').classList.add('d-none');
        }

        function viewImage(src) {
            const viewer = document.getElementById('imageViewer');
            const img = document.getElementById('viewedImage');
            img.src = src;
            viewer.classList.remove('d-none');
            viewer.classList.add('d-flex');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        function closeImageViewer() {
            const viewer = document.getElementById('imageViewer');
            viewer.classList.add('d-none');
            viewer.classList.remove('d-flex');
            document.body.style.overflow = ''; // Restore scrolling
            setTimeout(() => {
                document.getElementById('viewedImage').src = '';
            }, 100);
        }
    </script>
@endsection