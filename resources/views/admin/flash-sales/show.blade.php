@extends('layouts.admin')

@section('admin-title', 'Manage Products: ' . $flashSale->name)

@section('admin-content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">Add Products to Sale</div>
                <div class="card-body">
                    <form action="{{ route('admin.flash-sales.add-products', $flashSale->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">Select Products</label>
                            <select name="product_ids[]" class="form-select" multiple size="15" style="height: 400px;">
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}
                                        ({{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }})</option>
                                @endforeach
                            </select>
                            <div class="form-text mt-2">Hold Ctrl (Cmd) to select multiple products.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Selected Products</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Products in this Flash Sale</span>
                    <span class="badge bg-primary">{{ $flashSale->products->count() }} items</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($flashSale->products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($product->image)
                                                    <img src="{{ strpos($product->image, 'http') === false ? asset('uploads/' . $product->image) : $product->image }}"
                                                        alt="" style="width: 32px; height: 32px; object-fit: cover;"
                                                        class="rounded me-2">
                                                @endif
                                                <span class="small fw-semibold">{{ $product->name }}</span>
                                            </div>
                                        </td>
                                        <td><span class="small text-muted">{{ $product->category->name ?? 'N/A' }}</span></td>
                                        <td>{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</td>
                                        <td>
                                            <form
                                                action="{{ route('admin.flash-sales.remove-product', [$flashSale->id, $product->id]) }}"
                                                method="POST" onsubmit="return confirm('Remove product from flash sale?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fas fa-shopping-basket fa-3x mb-3"></i>
                                            <p>No products added to this flash sale yet.</p>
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