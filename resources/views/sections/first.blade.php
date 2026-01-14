<x-app-layout>
    <style>
        .color-option {
            cursor: pointer;
            position: relative;
        }

        .color-option input {
            display: none;
        }

        .color-option .box {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            display: inline-block;
            border: 2px solid transparent;
            transition: 0.2s;
        }

        .color-option input:checked+.box {
            border: 2px solid #000;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }
    </style>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="row mt-3">
                        <div class="col">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @elseif(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif
                            <div class="container">
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Section First</h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('admin.section-1.store') }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label>Hero Image</label>
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                                                            class="btn btn-primary text-white">
                                                            <i class="fa fa-picture-o"></i> Select Image
                                                        </a>
                                                    </span>
                                                    <input id="thumbnail" class="form-control" type="text"
                                                        name="image" placeholder="Click to select file"
                                                        value="{{ old('image') ? old('image') : $data->image_url }}">
                                                </div>
                                                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="imgheader">Image Header</label>

                                                <input id="imgheader" class="form-control" type="text"
                                                    name="imgheader" placeholder="Image Header"
                                                    value="{{ old('imgheader') ? old('imgheader') : $data->header }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="subheader">Sub Header</label>

                                                <input id="subheader" class="form-control" type="text"
                                                    name="subheader" placeholder="Sub Header"
                                                    value="{{ old('subheader') ? old('subheader') : $data->sub_header_1 }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="subheader">CTA</label>

                                                <input id="cta_url" class="form-control" type="url" name="cta_url"
                                                    placeholder="Enter URL"
                                                    value="{{ old('cta_url') ? old('cta_url') : $data->cta_1 }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="d-block mb-2">Choose Color</label>

                                                <div class="d-flex gap-2">

                                                    <label class="color-option">
                                                        <input type="radio" name="color" value="red">
                                                        <span class="box" style="background: red;"></span>
                                                    </label>

                                                    <label class="color-option">
                                                        <input type="radio" name="color" value="white">
                                                        <span class="box"
                                                            style="background: white; border: 1px solid #ccc;"></span>
                                                    </label>

                                                    <label class="color-option">
                                                        <input type="radio" name="color" value="blue">
                                                        <span class="box" style="background: blue;"></span>
                                                    </label>

                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"
        integrity="sha512-+k1pnlgt4F1H8L7t3z95o3/KO+o78INEcXTbnoJQ/F2VqDVhWoaiVml/OEHv9HsVgxUaVW+IbiZPUJQfF/YxZw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script>
        $('#lfm').filemanager('file');
    </script>

</x-app-layout>
