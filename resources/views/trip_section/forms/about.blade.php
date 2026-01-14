<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">
                    <div class="card-header">
                        <div class="row">
                            <img src="{{ asset('assets\img\sections\about.jpeg') }}" alt="AboutSection" class="img-fluid"
                                width="350">
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <form action="{{ route('admin.store-trip-section') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @isset($key)
                                                <input type="hidden" class='key' name='key'
                                                    value='{{ $key }}' class='form-control'>
                                            @endisset
                                            @isset($trip)
                                                <input type="hidden" class='section' name='trip_id'
                                                    value='{{ $trip }}' class='form-control'>
                                            @endisset

                                            @isset($check)
                                                <input type="hidden" class='id' name='id'
                                                    value='{{ $check->id }}' class='form-control'>
                                                <input type="hidden" class='key' name='key'
                                                    value='{{ $check->key }}' class='form-control'>
                                                <input type="hidden" class='section' name='trip_id'
                                                    value='{{ $check->trip_id }}' class='form-control'>
                                            @endisset

                                            <div class="row">
                                                <div class="mb-3">
                                                    <label for="remember_name" class="form-label">
                                                        Remember Name
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="remember_name" id="remember_name"
                                                        class="form-control @error('remember_name') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->remember_name : old('remember_name') }}"
                                                        required>
                                                    @error('remember_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="title" class="form-label">Title<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="title" id="title"
                                                        class="form-control @error('title') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['title'] : old('title') }}"
                                                        required>
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="sub_title" class="form-label">Sub Title<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="sub_title" id="sub_title"
                                                        class="form-control @error('sub_title') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['sub_title'] : old('sub_title') }}"
                                                        required>
                                                    @error('sub_title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="description" class="form-label">
                                                        Description
                                                    </label>
                                                    <textarea class="form-control content" id="description" name="description" rows="2">{{ isset($check) ? $check->content['description'] : old('description') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- <div class="mb-3">
                                                    <label for="content" class="form-label">Description<span
                                                            class="text-danger">*</span></label>
                                                    <textarea name="content" id="content" class="form-control" cols="30" rows="10">{{ isset($check) ? $check->content : old('content') }}</textarea>
                                                    @error('content')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div> --}}

                                                <div class="mb-3">
                                                    <label for="bg_image" class="form-label">Image <span
                                                            class="text-muted">(Big)</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="bg_image" data-preview="bg_imagePre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="bg_image" class="form-control" type="text"
                                                            name="bg_image" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['bg_image'] : old('bg_image') }}">
                                                    </div>
                                                    <div id="bg_imagePre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('bg_image')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="img_small" class="form-label">Image <span
                                                            class="text-muted">(Small)</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="img_small" data-preview="img_smallPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="img_small" class="form-control" type="text"
                                                            name="img_small" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['img_small'] : old('img_small') }}">
                                                    </div>
                                                    <div id="img_smallPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('img_small')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="btn_text" class="form-label">
                                                        Button Text
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="btn_text" id="btn_text"
                                                        class="form-control @error('btn_text') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_text'] : old('btn_text') }}"
                                                        required>
                                                    @error('btn_text')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="btn_link" class="form-label">
                                                        Button Link
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="btn_link" id="btn_link"
                                                        class="form-control @error('btn_link') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_link'] : old('btn_link') }}"
                                                        required>
                                                    @error('btn_link')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="btn_text" class="form-label">
                                                        Button Text
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="btn_text" id="btn_text"
                                                        class="form-control @error('btn_text') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_text'] ?? '' : old('btn_text') }}">
                                                    @error('btn_text')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="btn_link" class="form-label">
                                                        Button Link
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="btn_link" id="btn_link"
                                                        class="form-control @error('btn_link') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_link'] ?? '' : old('btn_link') }}">
                                                    @error('btn_link')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit"
                                                            class="btn btn-primary mt-3">Submit</button>

                                                        <a href="{{ route('admin.trip.section', ['id' => base64_encode($trip)]) }}"
                                                            class="btn btn-primary mt-3">Back</a>
                                                    </div>
                                                </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <x-app.footer />
        </div>
    </main>

    <!-- <script src="https://cdn.ckeditor.com/ckeditor5/36.0.0/classic/ckeditor.js"></script>. -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>

    <script>
        document.querySelectorAll('.content').forEach((element) => {
            ClassicEditor
                .create(element, {
                    extraPlugins: [SimpleUploadPlugin],
                })
                .then(editor => {
                    // console.log('CKEditor ready, uploads working 🚀');
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>

    <script>
        $('.lfm-btn').filemanager('file');
    </script>

</x-app-layout>
