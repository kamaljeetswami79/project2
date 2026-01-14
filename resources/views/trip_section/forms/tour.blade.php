<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="col-12">
                                    <div class="card-header">
                                        <div class="row">
                                            <img src="{{ asset('assets\img\sections\tour.jpeg') }}" alt="TourSection"
                                                class="img-fluid" width="350">
                                        </div>
                                    </div>
                                </div>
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
                                                    <label for="description_upper" class="form-label">
                                                        Description <span class="text-muted">(Upper)</span>
                                                    </label>
                                                    <textarea class="form-control content" id="description_upper" name="description_upper" rows="2">{{ isset($check) ? $check->content['description_upper'] : old('description_upper') }}</textarea>
                                                    @error('description_upper')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="description_lower" class="form-label">
                                                        Description <span class="text-muted">(Lower)</span>
                                                    </label>
                                                    <textarea class="form-control content" id="description_lower" name="description_lower" rows="2">{{ isset($check) ? $check->content['description_lower'] : old('description_lower') }}</textarea>
                                                    @error('description_lower')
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
                                                {{-- First --}}

                                                <div class="mb-3">
                                                    <label for="img_link_first" class="form-label">
                                                        Image Link <span class="text-muted">(First)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="img_link_first" id="img_link_first"
                                                        class="form-control @error('img_link_first') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['img_link_first'] : old('img_link_first') }}"
                                                        required>
                                                    @error('img_link_first')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="img_first" class="form-label">First Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="img_first" data-preview="img_firstPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="img_first" class="form-control" type="text"
                                                            name="img_first" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['img_first'] : old('img_first') }}">
                                                    </div>
                                                    <div id="img_firstPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('img_first')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Second Start --}}

                                                <div class="mb-3">
                                                    <label for="img_link_second" class="form-label">
                                                        Image Link <span class="text-muted">(Second)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="img_link_second" id="img_link_second"
                                                        class="form-control @error('img_link_second') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['img_link_second'] : old('img_link_second') }}"
                                                        required>
                                                    @error('img_link_second')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="img_second" class="form-label">Second Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="img_second" data-preview="img_secondPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="img_second" class="form-control" type="text"
                                                            name="img_second" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['img_second'] : old('img_second') }}">
                                                    </div>
                                                    <div id="img_secondPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('img_second')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Third Start --}}

                                                <div class="mb-3">
                                                    <label for="img_link_third" class="form-label">
                                                        Image Link <span class="text-muted">(Third)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="img_link_third" id="img_link_third"
                                                        class="form-control @error('img_link_third') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['img_link_third'] : old('img_link_third') }}"
                                                        required>
                                                    @error('img_link_third')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="img_third" class="form-label">Third Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="img_third" data-preview="img_thirdPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="img_third" class="form-control" type="text"
                                                            name="img_third" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['img_third'] : old('img_third') }}">
                                                    </div>
                                                    <div id="img_thirdPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('img_third')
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
