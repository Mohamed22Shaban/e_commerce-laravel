@extends('base')

@section('content')

<div style="margin-top:120px;">

    
    <div class="container mt-10" style="text-align: center">
    
        <h2>{{ $product->name }}</h2>
    
        {{-- صورة المنتج الأساسية --}}
        <div class="mb-4">
            <img src="{{ asset($product->imagepath) }}" width="250" height="250" alt="">
        </div>
    
        {{-- نموذج رفع صورة إضافية --}}
        <form action="{{ route('image_store', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
    
            <div class="row mt-5 mb-5">
                <div class="col-9">
                    <input type="file" class="form-control" name="imagepath" required>
                </div>
                <div class="col-3">
                    <button type="submit" class="btn btn-success">Add Photo</button>
                </div>
            </div>
    
        </form>
    
        <h4>Product Images</h4>
    
        <div class="row">
            @forelse ($addImage as $item)
                <div class="col-4 mt-3">
                    <img src="{{ asset($item->imagepath) }}" width="250" height="250" alt="">
                    <br>
                    <a class="btn btn-danger mt-2" href="{{ route('deleteimage', $item->id) }}">
                        Delete
                    </a>
                </div>
            @empty
                <h4>No images found</h4>
            @endforelse
            
        </div>
        <h4>Related Products</h4>
    <div class="row">
        @foreach ($related_product as $item)
            <div class="col-4 mt-3">
                <img src="{{ asset($item->imagepath) }}" width="250" height="250" alt="">
                <h6>{{ $item->name }}</h6>
            </div>
        @endforeach
    </div>
    </div>

@endsection
