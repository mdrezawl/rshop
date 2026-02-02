<?php $__env->startSection('admin-title', 'Manage Products'); ?>

<?php $__env->startSection('admin-content'); ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Product List</span>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('admin.products.export')); ?>" class="btn btn-outline-success">
                    <i class="fas fa-file-export me-2"></i>Export CSV
                </a>
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                    <i class="fas fa-file-import me-2"></i>Import CSV
                </button>
                <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Product
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <!-- Bulk Actions Bar -->
            <div class="p-3 border-bottom bg-light" id="bulkActionsBar" style="display: none;">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span class="fw-semibold">
                            <span id="selectedCount">0</span> product(s) selected
                        </span>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="bulkDelete()">
                                <i class="fas fa-trash me-1"></i>Delete Selected
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="bulkActivate()">
                                <i class="fas fa-check me-1"></i>Activate
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="bulkDeactivate()">
                                <i class="fas fa-ban me-1"></i>Deactivate
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Seller</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input product-checkbox" 
                                        value="<?php echo e($product->id); ?>" onchange="updateBulkActions()">
                                </td>
                                <td>
                                    <?php
                                        $img = $product->main_image;
                                    ?>
                                    <?php if($img): ?>
                                        <img src="<?php echo e(strpos($img, 'http') === false ? asset('uploads/' . $img) : $img); ?>" alt=""
                                            style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($product->name); ?></div>
                                    <div class="small text-muted">SKU: <?php echo e($product->sku ?? 'N/A'); ?></div>
                                </td>
                                <td><?php echo e($product->category); ?></td>
                                <td>
                                    <?php if($product->discount_price): ?>
                                        <span class="fw-bold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($product->discount_price, 2)); ?></span>
                                        <div class="small text-muted text-decoration-line-through">
                                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($product->price, 2)); ?></div>
                                    <?php else: ?>
                                        <span class="fw-bold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($product->price, 2)); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo e($product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger')); ?>">
                                        <?php echo e($product->stock); ?>

                                    </span>
                                </td>
                                <td><?php echo e($product->seller->shop_name ?? 'Rubbyn Official'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($product->status === 'active' ? 'success' : 'secondary'); ?>">
                                        <?php echo e(ucfirst($product->status ?? 'active')); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('admin.products.show', $product->id)); ?>"
                                            class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>"
                                            class="btn btn-sm btn-outline-info" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="if(confirm('Are you sure you want to delete this product?')) { document.getElementById('delete-product-<?php echo e($product->id); ?>').submit(); }">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <form id="delete-product-<?php echo e($product->id); ?>" action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" method="POST" style="display: none;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No products found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if($products->hasPages()): ?>
            <div class="card-footer bg-white border-top py-3">
                <?php echo e($products->onEachSide(1)->links()); ?>

            </div>
        <?php endif; ?>
    </div>

    <!-- Import CSV Modal -->
    <div class="modal fade" id="importCsvModal" tabindex="-1" aria-labelledby="importCsvModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importCsvModalLabel">Import Products from CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?php echo e(route('admin.products.import')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Choose CSV File</label>
                            <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" required>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1"></i> 
                                Ensure your CSV follows the required format. 
                                <a href="#" onclick="downloadSampleCSV()" class="text-primary text-decoration-none">Download Sample Template</a>
                            </div>
                        </div>
                        <div class="alert alert-info py-2 small">
                            <strong>Supported Columns:</strong> Name, SKU, Regular price, Sale price, Stock, Short description, Description, Categories, Brand, Images (comma-separated URLs).
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Start Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('admin-scripts'); ?>
<script>
    // Select All functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.product-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkActions();
    });

    // Update bulk actions bar visibility and count
    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.product-checkbox:checked');
        const count = checkboxes.length;
        const bulkBar = document.getElementById('bulkActionsBar');
        const countSpan = document.getElementById('selectedCount');
        
        if (count > 0) {
            bulkBar.style.display = 'block';
            countSpan.textContent = count;
        } else {
            bulkBar.style.display = 'none';
        }
        
        // Update select all checkbox state
        const allCheckboxes = document.querySelectorAll('.product-checkbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        selectAllCheckbox.checked = count === allCheckboxes.length && count > 0;
    }

    // Get selected product IDs
    function getSelectedIds() {
        const checkboxes = document.querySelectorAll('.product-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }

    // Bulk Delete
    function bulkDelete() {
        const ids = getSelectedIds();
        if (ids.length === 0) {
            alert('Please select at least one product');
            return;
        }
        
        if (!confirm(`Are you sure you want to delete ${ids.length} product(s)?`)) {
            return;
        }
        
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo e(route("admin.products.bulk-delete")); ?>';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '<?php echo e(csrf_token()); ?>';
        form.appendChild(csrfInput);
        
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'ids';
        idsInput.value = JSON.stringify(ids);
        form.appendChild(idsInput);
        
        document.body.appendChild(form);
        form.submit();
    }

    // Bulk Activate
    function bulkActivate() {
        bulkUpdateStatus('active');
    }

    // Bulk Deactivate
    function bulkDeactivate() {
        bulkUpdateStatus('inactive');
    }

    // Bulk Update Status
    function bulkUpdateStatus(status) {
        const ids = getSelectedIds();
        if (ids.length === 0) {
            alert('Please select at least one product');
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo e(route("admin.products.bulk-status")); ?>';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '<?php echo e(csrf_token()); ?>';
        form.appendChild(csrfInput);
        
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'ids';
        idsInput.value = JSON.stringify(ids);
        form.appendChild(idsInput);
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);
        
        document.body.appendChild(form);
        form.submit();
    }

    // Download Sample CSV
    function downloadSampleCSV() {
        const headers = ["Name", "SKU", "Regular price", "Sale price", "Stock", "Short description", "Description", "Categories", "Brand", "Images"];
        const sampleRow = ["Sample Product", "SKU123", "100.00", "80.00", "50", "Short desc here", "Full description here", "Electronics,Mobile", "Samsung", "https://example.com/img1.jpg,https://example.com/img2.jpg"];
        
        let csvContent = "data:text/csv;charset=utf-8," 
            + headers.join(",") + "\n"
            + sampleRow.join(",");

        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "products_import_sample.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/admin/products/index.blade.php ENDPATH**/ ?>