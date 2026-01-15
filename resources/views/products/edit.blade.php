<!DOCTYPE html>
<html>
<head>
    <title>Products Create</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Product Edit</h5>
        </div>

        <div class="card-body">

            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm mb-3">
                ← Back
            </a>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Product Name -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Product Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Enter product name" value="{{$product->name}}">
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Product Details -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Product Details <span class="text-danger">*</span>
                    </label>

                    <textarea name="detail"
                            class="form-control"
                            rows="4"
                            placeholder="Enter product details">{{ $product->detail }}</textarea>

                    @error('detail')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        Save Product
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
