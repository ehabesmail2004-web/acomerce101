@extends('admin.layout.layout')

@section('content')

<section class="content-header">
    <h1>Add Product</h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="{{ route('admin.products.index') }}">All Products</a></li>
        <li class="active">Add Product</li>
    </ol>
</section>

<section class="content">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="box box-primary">

                <div class="box-header with-border">
                    <h3 class="box-title">Product Details</h3>
                </div>

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="box-body">

                        {{-- Name --}}
                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
                            <label for="name">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name') }}" class="form-control"
                                   placeholder="e.g. Classic T-Shirt">
                            @error('name')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Price --}}
                        <div class="form-group {{ $errors->has('price') ? 'has-error' : '' }}">
                            <label for="price">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-addon">EGP</span>
                                <input type="number" name="price" id="price"
                                       value="{{ old('price') }}" class="form-control"
                                       placeholder="0.00" step="0.01" min="0">
                            </div>
                            @error('price')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="form-group {{ $errors->has('category') ? 'has-error' : '' }}">
                            <label for="category">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-control">
                                <option value="">-- Select Category --</option>
                                <option value="men"   {{ old('category') == 'men'   ? 'selected' : '' }}>Men</option>
                                <option value="women" {{ old('category') == 'women' ? 'selected' : '' }}>Women</option>
                            </select>
                            @error('category')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Image Front --}}
                        <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }}">
                            <label for="image">Product Image Front <span class="text-danger">*</span></label>
                            <input type="file" name="image" id="image"
                                   accept="image/*" onchange="previewImage(event, 'preview-front')">
                            <div id="preview-front-container" style="display:none; margin-top:10px;">
                                <img id="preview-front" src="#" alt="Front Preview"
                                     style="max-width:200px; border-radius:6px; border:1px solid #ddd; padding:4px;">
                            </div>
                            @error('image')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Image Back --}}
                        <div class="form-group {{ $errors->has('image_back') ? 'has-error' : '' }}">
                            <label for="image_back">Product Image Back <span class="text-danger">*</span></label>
                            <input type="file" name="image_back" id="image_back"
                                   accept="image/*" onchange="previewImage(event, 'preview-back')">
                            <div id="preview-back-container" style="display:none; margin-top:10px;">
                                <img id="preview-back" src="#" alt="Back Preview"
                                     style="max-width:200px; border-radius:6px; border:1px solid #ddd; padding:4px;">
                            </div>
                            @error('image_back')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Sizes + GLB paths --}}
                        @foreach(['L', 'XL', 'XXL'] as $s)
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h4 class="box-title">Size: {{ $s }}</h4>
                            </div>
                            <div class="box-body">

                                <div class="form-group">
                                    <label>Body Model (.glb path)</label>
                                    <input type="text" name="sizes[{{ $s }}][body]"
                                           class="form-control"
                                           placeholder="/models/body-{{ strtolower($s) }}.glb"
                                           value="{{ old('sizes.' . $s . '.body') }}">
                                </div>

                                <div class="form-group">
                                    <label>Shirt Front (.glb path)</label>
                                    <input type="text" name="sizes[{{ $s }}][shirt_front]"
                                           class="form-control"
                                           placeholder="/models/shirt-front-{{ strtolower($s) }}.glb"
                                           value="{{ old('sizes.' . $s . '.shirt_front') }}">
                                </div>

                                <div class="form-group">
                                    <label>Shirt Back (.glb path)</label>
                                    <input type="text" name="sizes[{{ $s }}][shirt_back]"
                                           class="form-control"
                                           placeholder="/models/shirt-back-{{ strtolower($s) }}.glb"
                                           value="{{ old('sizes.' . $s . '.shirt_back') }}">
                                </div>

                            </div>
                        </div>
                        @endforeach

                    </div>

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Save Product
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</section>

@endsection

@push('scripts')
<script>
    function previewImage(event, previewId) {
        const file = event.target.files[0];
        if (!file) return;
        const preview = document.getElementById(previewId);
        const container = document.getElementById(previewId + '-container');
        preview.src = URL.createObjectURL(file);
        container.style.display = 'block';
    }
</script>
@endpush