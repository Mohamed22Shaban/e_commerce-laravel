<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

@extends('base')
@section('content')

    <div style="margin-top:120px;">

        <div class="text-center">
            <a href="{{route('add_product')}}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add Product
            </a>
        </div>

        <table id="Fula_table" class="display table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{$product->name}}</td>
                        <td>{{$product->price}}</td>
                        <td>{{$product->description}}</td>
                        <td>{{$product->quantity}}</td>
                        <td><img src="{{$product->imagepath}}" height="100" width="100" /></td>
                        <td>
                            <a href="{{route('edit', $product['id'])}}" type="button" class="btn btn-success">Edit</a>
                            <a href="{{route('addProductImage', $product->id)}}" class="btn btn-success">
                                <i fas fa-image></i>
                                add image
                            </a>
                            
                            <form style="display: inline;" method="POST" , action="{{route('destroy', $product['id'])}}"
                                onsubmit="return confirm('are you sure');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
<script>
    $(document).ready(function () {
        let table = new DataTable('#Fula_table');
    });
</script>