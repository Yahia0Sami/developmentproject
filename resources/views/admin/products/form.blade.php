<div class="card shadow-sm p-4">
    <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        <div class="row g-3">
            {{-- Name --}}
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">Product Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Price --}}
            <div class="col-md-6">
                <label for="price" class="form-label fw-semibold">Price ($)</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" required min="0.01">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Stock --}}
            <div class="col-md-6">
                <label for="stock" class="form-label fw-semibold">Stock Quantity</label>
                <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock ?? 0) }}" required min="0">
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            {{-- Image --}}
            <div class="col-md-6">
                <label for="image" class="form-label fw-semibold">Product Image (Optional)</label>
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

                @if(isset($product) && $product->image_path)
                    <p class="mt-2">Current Image: <img src="{{ asset('storage/' . $product->image_path) }}" alt="Current" style="width: 50px; height: 50px; object-fit: cover;"></p>
                @endif
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg mt-4">
            <i class="bi bi-save me-2"></i> {{ isset($product) ? 'Update Product' : 'Create Product' }}
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary mt-4 ms-2">Cancel</a>
    </form>
</div>