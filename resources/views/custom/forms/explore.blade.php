<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">
                    <div class="card-header">
                        <div class="row">
                            <img src="{{ asset('assets\img\sections\explore.png') }}" alt="FaqSection" class="img-fluid"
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
                                        <form action="{{ route('admin.store-custom') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @isset($key)
                                                <input type="hidden" class='key' name='key'
                                                    value='{{ $key }}' class='form-control'>
                                            @endisset
                                            @isset($section)
                                                <input type="hidden" class='section' name='section'
                                                    value='{{ $section }}' class='form-control'>
                                            @endisset

                                            @isset($check)
                                                <input type="hidden" class='id' name='id'
                                                    value='{{ $check->id }}' class='form-control'>
                                                <input type="hidden" class='key' name='key'
                                                    value='{{ $check->key }}' class='form-control'>
                                                <input type="hidden" class='section' name='section'
                                                    value='{{ $check->section_for }}' class='form-control'>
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
                                                    <label for="description" class="form-label">
                                                        Description
                                                    </label>
                                                    <textarea class="form-control" id="description" name="description" rows="2">{{ isset($check) ? $check->content['description'] : old('description') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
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
                                                    <label for="btn_text_second" class="form-label">
                                                        Button Text
                                                        <span class="text-muted">(second)</span></label>
                                                    <input type="text" name="btn_text_second" id="btn_text_second"
                                                        class="form-control @error('btn_text_second') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_text_second'] ?? '' : old('btn_text_second') }}"
                                                        required>
                                                    @error('btn_text_second')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="btn_link_second" class="form-label">
                                                        Button Link
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="btn_link_second" id="btn_link_second"
                                                        class="form-control @error('btn_link_second') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_link_second'] ?? '' : old('btn_link_second') }}"
                                                        required>
                                                    @error('btn_link_second')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                
                                                <div class="mb-3">
                                                    <label for="img_lft" class="form-label">Image <span
                                                            class="text-muted">(left)</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="img_lft" data-preview="img_lftPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="img_lft" class="form-control" type="text"
                                                            name="img_lft" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['img_lft'] ?? '' : old('img_lft') }}">
                                                    </div>
                                                    <div id="img_lftPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('image')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="image" class="form-label">Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="image" data-preview="imagePre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="image" class="form-control" type="text"
                                                            name="image" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['image'] : old('image') }}">
                                                    </div>
                                                    <div id="imagePre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('image')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="image_sml" class="form-label">Image <span
                                                            class="text-muted">(small)</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="image_sml" data-preview="image_smlPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="image_sml" class="form-control" type="text"
                                                            name="image_sml" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['image_sml'] : old('image_sml') }}">
                                                    </div>
                                                    <div id="image_smlPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('image_sml')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="box_title" class="form-label">
                                                        Box Title
                                                    </label>
                                                    <input type="text" name="box_title" id="box_title"
                                                        class="form-control @error('box_title') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['box_title'] ?? '' : old('box_title') }}"
                                                        required>
                                                    @error('box_title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="box_desc" class="form-label">
                                                        Box Description
                                                    </label>
                                                    <textarea class="form-control" id="box_desc" name="box_desc" rows="2">{{ isset($check) ? $check->content['box_desc'] ?? '' : old('box_desc') }}</textarea>
                                                    @error('box_desc')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit"
                                                            class="btn btn-primary mt-3">Submit</button>

                                                        <a href="{{ route('admin.custom', ['section' => $section]) }}"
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
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        document.querySelectorAll('.content').forEach((element) => {
            ClassicEditor
                .create(element)
                .then(editor => {
                    // console.log('CKEditor initialized on:', element);
                })
                .catch(error => {
                    //console.error('CKEditor error:', error);
                });
        });

        $('.lfm-btn').filemanager('image');
    </script>

</x-app-layout>
