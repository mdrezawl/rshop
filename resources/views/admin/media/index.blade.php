@extends('layouts.admin')

@section('admin-title', 'Media Gallery')

@section('admin-content')
    <div class="container-fluid">
        <div class="row mb-4 align-items-center">
            <div class="col-md-4">
                <h3 class="fw-bold"><i class="fas fa-photo-video me-2 text-primary"></i>Media Gallery</h3>
                <p class="text-muted mb-0">View, upload, edit, and manage all your assets.</p>
            </div>
            <div class="col-md-8 text-end">
                <div class="d-inline-flex gap-2">
                    <div id="bulkActions" class="d-none animate__animated animate__fadeIn">
                        <button type="button" class="btn btn-outline-danger shadow-sm" onclick="confirmBulkDelete()">
                            <i class="fas fa-trash-alt me-2"></i>Delete Selected (<span id="selectedCount">0</span>)
                        </button>
                    </div>
                    <button type="button" class="btn btn-outline-primary shadow-sm" id="selectAllBtn" onclick="toggleSelectAll()">
                        <i class="fas fa-check-double me-2"></i>Select All
                    </button>
                    <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#uploadModal">
                        <i class="fas fa-plus me-2"></i>Upload Image
                    </button>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form id="bulkDeleteForm" action="{{ route('admin.media.bulk-delete') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        @forelse($media as $item)
                            <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                                <div class="media-card card h-100 border-0 shadow-sm overflow-hidden position-relative">
                                    <div class="form-check position-absolute top-2 start-2 z-3 custom-checkbox">
                                        <input class="form-check-input media-checkbox" type="checkbox" name="filenames[]" 
                                            value="{{ $item['id'] }}" onchange="updateBulkActions()">
                                    </div>
                                    <div class="media-img-container position-relative"
                                        style="padding-top: 100%; background: #f8f9fa;" onclick="toggleCardSelection(this)">
                                        <img src="{{ $item['url'] }}"
                                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-contain p-2 transition-transform"
                                            alt="{{ $item['name'] }}">
                                        <div
                                            class="media-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-60 opacity-0 transition-opacity">
                                            <div class="btn-group shadow-sm">
                                                <button type="button" class="btn btn-sm btn-light" onclick="event.stopPropagation(); copyPath('{{ $item['url'] }}')"
                                                    title="Copy URL">
                                                    <i class="fas fa-link"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light"
                                                    onclick="event.stopPropagation(); openReplaceModal('{{ $item['id'] }}', '{{ $item['name'] }}')" title="Edit/Replace">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="event.stopPropagation(); confirmDelete('{{ $item['id'] }}', '{{ $item['name'] }}')"
                                                    title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white border-0 p-2">
                                        <p class="text-truncate mb-0 small fw-bold text-dark" title="{{ $item['name'] }}">
                                            {{ $item['name'] }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-1">
                                            <span class="badge bg-light text-muted x-small border">{{ $item['extension'] }}</span>
                                            <span class="text-muted x-small fw-medium">{{ $item['size'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-cloud-upload-alt fa-4x text-light-gray"></i>
                                </div>
                                <h5 class="text-muted">No media files found</h5>
                                <p class="text-muted small">Start by uploading some images to your gallery.</p>
                            </div>
                        @endforelse
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-upload me-2"></i>Upload New Asset</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="upload-area border-dashed rounded p-5 text-center bg-light">
                            <input type="file" name="file" class="form-control" id="uploadInput" required hidden>
                            <label for="uploadInput" class="cursor-pointer">
                                <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                <h6 class="fw-bold mb-1">Click to select image</h6>
                                <p class="text-muted small mb-0">Max file size: 2MB. Optimized formats: WebP, JPG, PNG.</p>
                            </label>
                        </div>
                        <div id="file-name-display" class="mt-2 text-primary small fw-bold text-center"></div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Upload Asset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Replace Modal -->
    <div class="modal fade" id="replaceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-sync-alt me-2"></i>Replace Asset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="replaceForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="small text-muted mb-3">You are replacing <span id="replacing-file-name"
                                class="fw-bold text-dark"></span>. The filename will remain the same to maintain existing
                            links.</p>
                        <div class="upload-area border-dashed rounded p-5 text-center bg-light">
                            <input type="file" name="file" class="form-control" id="replaceInput" required hidden>
                            <label for="replaceInput" class="cursor-pointer">
                                <i class="fas fa-image fa-3x text-warning mb-3"></i>
                                <h6 class="fw-bold mb-1 text-dark">Select replacement image</h6>
                                <p class="text-muted small mb-0">This will overwrite the current file.</p>
                            </label>
                        </div>
                        <div id="replace-file-name-display" class="mt-2 text-warning small fw-bold text-center"></div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning px-4">Replace Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Form (Single Item - Hidden) -->
    <form id="deleteForm" method="POST" action="" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <style>
        .top-2 { top: 0.5rem; }
        .start-2 { left: 0.5rem; }
        .z-3 { z-index: 3; }

        .custom-checkbox .form-check-input {
            width: 1.25rem;
            height: 1.25rem;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 2px solid white;
        }

        .media-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .media-card.selected {
            box-shadow: 0 0 0 3px var(--bs-primary) !important;
        }

        .media-card:hover {
            transform: translateY(-5px);
        }

        .media-card:hover .transition-transform {
            transform: scale(1.05);
        }

        .media-card:hover .media-overlay {
            opacity: 1;
        }

        .media-overlay {
            transition: all 0.2s ease-in-out;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .border-dashed {
            border: 2px dashed #dee2e6;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .x-small {
            font-size: 0.65rem;
        }

        .object-fit-contain {
            object-fit: contain;
        }

        .text-light-gray {
            color: #e2e8f0;
        }

        .transition-transform {
            transition: transform 0.3s ease;
        }
    </style>

    @push('admin-scripts')
        <script>
            let allSelected = false;

            function updateBulkActions() {
                const checkboxes = document.querySelectorAll('.media-checkbox:checked');
                const bulkActions = document.getElementById('bulkActions');
                const selectedCount = document.getElementById('selectedCount');
                
                selectedCount.textContent = checkboxes.length;
                
                if (checkboxes.length > 0) {
                    bulkActions.classList.remove('d-none');
                } else {
                    bulkActions.classList.add('d-none');
                }

                document.querySelectorAll('.media-card').forEach(card => {
                    const cb = card.querySelector('.media-checkbox');
                    if (cb.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                });

                const totalCheckboxes = document.querySelectorAll('.media-checkbox').length;
                const selectAllBtn = document.getElementById('selectAllBtn');
                if (checkboxes.length === totalCheckboxes && totalCheckboxes > 0) {
                    selectAllBtn.innerHTML = '<i class="fas fa-times me-2"></i>Deselect All';
                    allSelected = true;
                } else {
                    selectAllBtn.innerHTML = '<i class="fas fa-check-double me-2"></i>Select All';
                    allSelected = false;
                }
            }

            function toggleSelectAll() {
                const checkboxes = document.querySelectorAll('.media-checkbox');
                allSelected = !allSelected;
                checkboxes.forEach(cb => {
                    cb.checked = allSelected;
                });
                updateBulkActions();
            }

            function toggleCardSelection(container) {
                const checkbox = container.closest('.media-card').querySelector('.media-checkbox');
                checkbox.checked = !checkbox.checked;
                updateBulkActions();
            }

            function confirmBulkDelete() {
                const count = document.querySelectorAll('.media-checkbox:checked').length;
                if (confirm(`Are you sure you want to delete ${count} selected images? This action cannot be undone.`)) {
                    document.getElementById('bulkDeleteForm').submit();
                }
            }

            function copyPath(url) {
                navigator.clipboard.writeText(url).then(() => {
                    const alertPlaceholder = document.createElement('div');
                    alertPlaceholder.innerHTML = `<div class="position-fixed top-0 end-0 p-3" style="z-index: 1100">
                                <div class="alert alert-success border-0 shadow-lg alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i> URL copied to clipboard!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>`;
                    document.body.appendChild(alertPlaceholder);
                    setTimeout(() => { alertPlaceholder.remove(); }, 3000);
                }).catch(err => {
                    console.error('Failed to copy: ', err);
                });
            }

            function openReplaceModal(id, friendlyName) {
                document.getElementById('replacing-file-name').textContent = friendlyName;
                const form = document.getElementById('replaceForm');
                form.action = `/admin/media/replace/${id}`;
                const modal = new bootstrap.Modal(document.getElementById('replaceModal'));
                modal.show();
            }

            function confirmDelete(id, friendlyName) {
                if (confirm(`Delete '${friendlyName}'? This cannot be undone and may break links on your site.`)) {
                    const form = document.getElementById('deleteForm');
                    form.action = `/admin/media/${id}`;
                    form.submit();
                }
            }

            document.getElementById('uploadInput').addEventListener('change', function () {
                document.getElementById('file-name-display').textContent = this.files[0] ? this.files[0].name : '';
            });
            document.getElementById('replaceInput').addEventListener('change', function () {
                document.getElementById('replace-file-name-display').textContent = this.files[0] ? this.files[0].name : '';
            });
        </script>
    @endpush
@endsection