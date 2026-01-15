<!DOCTYPE html>
<html>
<head>
    <title>Products List</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Products List</h5>
        </div>

        <div class="card-body">
            @session('success')
            <div class="alert alert-success">{{ $value }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endsession
            <a href="{{ route('products.create') }}" class="btn btn-success btn-sm mb-3">Create Product</a>
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">ID</th>
                        <th width="20%">Name</th>
                        <th>Detail</th>
                        <th width="20%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->detail }}</td>
                            <td>
                                <form action="{{route('products.destroy', $product->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm">View</a>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-info btn-sm">Edit</a>
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    
                </tbody>

            </table>
        </div>
    </div>

</div>

</body>
</html>
