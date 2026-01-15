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
            <h5 class="mb-0">Products show</h5>
        </div>

        <div class="card-body">

            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm mb-3">
                ← Back
            </a>

            <div class="mt-4">
                <p><strong>Name:</strong>{{$product->name}}</p>
                <p><strong>Detail:</strong>{{$product->detail}}</p>
            </div>

            

        </div>
    </div>

</div>

</body>
</html>
