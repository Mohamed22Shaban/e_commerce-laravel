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
                        <form method="POST" action="{{route('post_store' , $one_product)}}" enctype="multipart/form-data">
                            @csrf
                            {{-- @method('PUT') --}}
                            <input type="hidden" style="width: 100%" name="id" id="id" value="{{$one_product->id}}" >
                            <p>
                                <input type="text" required style="width:100%" placeholder="Name" name="name" id="name"
                                    value="{{$one_product->name}}">
                            </p>
                            <p style="display: flex;">
                                <input type="number" required style="width:50%" class="mr-4" placeholder="Price"
                                    name="price" id="price">
                                <input type="number" required style="width:50%" placeholder="quantity" name="quantity"
                                    id="quantity">
                            </p>
                            <p><input type="file" required style="width:50%" placeholder="imagepath" name="imagepath"
                                    accept="image/*" ><img style="width:100px; hight:100px"  src="{{asset($one_product->imagepath)}}"/></p>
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
    </tbody>
    </table>
    </div>
@endsection