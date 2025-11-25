@extends('base')
@section('content')
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <h1>Add Product</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="contact-from-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div id="form_status"></div>
                    <div class="contact-form">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="POST" action="{{route('post_store')}}" enctype="multipart/form-data">
                            @csrf
                            <p>
                                <input type="text" required style="width:100%" placeholder="Name" name="name" id="name"
                                    value="{{old(key: 'name')}}">
                            </p>
                            <p style="display: flex;">
                                <input type="number" required style="width:50%" class="mr-4" placeholder="Price"
                                    name="price" id="price">
                                <input type="number" required style="width:50%" placeholder="quantity" name="quantity"
                                    id="quantity">
                            </p>
                            <p><input type="file" required style="width:50%" placeholder="photo" name="imagepath"
                                    accept="image/*"></p>
                            <p><textarea required name="description" id="description" cols="30" rows="10"
                                    placeholder="description"></textarea></p>
                            <input type="hidden" name="token" value="FsWga4&@f6aw" />
                            <div class="mb-3">
                                <label class="form-label">categery</label>
                                <select name="cat_id" class="form-control">)
                                    @foreach ($categeries as $categery)
                                        <option value="{{$categery->id}}">{{$categery->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <p><input type="submit" value="Submit"></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- table --}}
    <div class="mt-4">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Actions</th>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Description</th>
                    <th scope="col">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)

                    <tr>
                        <td scope="row">
                            <div class="product-image">
                                <a><img src="{{asset($product->imagepath)}}" width="50" height="60" alt=""></a>
                            </div>
                        </td>
                        <td>{{$product->name}}</td>
                        <td>{{$product->price}}</td>
                        <td>{{$product->description}}</td>
                        <td>{{$product->quantity}}</td>
                        <td>
                            {{-- <a href="{{route('show', $product['id'])}}" type="button" class="btn btn-info">View</a> --}}
                            "@if (Auth::user() && Auth::user()->role == 'admin')

                                <a href="{{route('edit', $product['id'])}}" type="button" class="btn btn-primary">Edit</a>
                                <form style="display: inline;" method="POST" , action="{{route('destroy', $product['id'])}}"
                                    onsubmit="return confirm('are you sure');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            @endif"

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- pagination --}}
    <div style="text-align: center; margin: 0px auto;">
        {{$products->links()}}
    </div>
    <style>
        svg {
            height: 50px !important;
        }
    </style>
@endsection