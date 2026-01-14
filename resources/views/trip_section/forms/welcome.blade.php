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
                                            <img src="{{ asset('assets\img\sections\welcome_section.jpeg') }}"
                                                alt="WelcomeSection" class="img-fluid" width="350">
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
                                                    <label for="description" class="form-label">
                                                        Description
                                                    </label>
                                                    <textarea class="form-control content" id="description" name="description" rows="2">{{ isset($check) ? $check->content['description'] : old('description') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="img" class="form-label">Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="img" data-preview="imgPre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i>
                                                                Select Image
                                                            </a>
                                                        </span>
                                                        <input id="img" class="form-control" type="text"
                                                            name="img" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->content['img'] : old('img') }}">
                                                    </div>
                                                    <div id="imgPre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('img')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- ------------ First Faculty-------------- --}}

                                                <div class="mb-3">
                                                    <label for="faculty_first" class="form-label">Faculty Label <span
                                                            class="text-muted">(First)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_first" id="faculty_first"
                                                        class="form-control @error('faculty_first') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_first'] : old('faculty_first') }}"
                                                        required>
                                                    @error('faculty_first')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_first_desc" class="form-label">
                                                        Faculty Description <span class="text-muted">(First)</span>
                                                    </label>
                                                    <textarea class="form-control" id="faculty_first_desc" name="faculty_first_desc" rows="2">{{ isset($check) ? $check->content['faculty_first_desc'] : old('faculty_first_desc') }}</textarea>
                                                    @error('faculty_first_desc')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_icon_first" class="form-label">Faculty Icon
                                                        <span class="text-muted">(First)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_icon_first"
                                                        id="faculty_icon_first"
                                                        class="form-control @error('faculty_icon_first') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_icon_first'] : old('faculty_icon_first') }}"
                                                        required>
                                                    @error('faculty_icon_first')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Second Faculty --}}

                                                <div class="mb-3">
                                                    <label for="faculty_second" class="form-label">Faculty Label <span
                                                            class="text-muted">(second)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_second" id="faculty_second"
                                                        class="form-control @error('faculty_second') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_second'] : old('faculty_second') }}"
                                                        required>
                                                    @error('faculty_second')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_second_desc" class="form-label">
                                                        Faculty Description <span class="text-muted">(second)</span>
                                                    </label>
                                                    <textarea class="form-control " id="faculty_second_desc" name="faculty_second_desc" rows="2">{{ isset($check) ? $check->content['faculty_second_desc'] : old('faculty_second_desc') }}</textarea>
                                                    @error('faculty_second_desc')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_icon_second" class="form-label">Faculty Icon
                                                        <span class="text-muted">(second)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_icon_second"
                                                        id="faculty_icon_second"
                                                        class="form-control @error('faculty_icon_second') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_icon_second'] : old('faculty_icon_second') }}"
                                                        required>
                                                    @error('faculty_icon_second')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_third" class="form-label">Faculty Label <span
                                                            class="text-muted">(third)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_third" id="faculty_third"
                                                        class="form-control @error('faculty_third') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_third'] : old('faculty_third') }}"
                                                        required>
                                                    @error('faculty_third')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_third_desc" class="form-label">
                                                        Faculty Description <span class="text-muted">(third)</span>
                                                    </label>
                                                    <textarea class="form-control " id="faculty_third_desc" name="faculty_third_desc" rows="2">{{ isset($check) ? $check->content['faculty_third_desc'] : old('faculty_third_desc') }}</textarea>
                                                    @error('faculty_third_desc')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_icon_third" class="form-label">Faculty Icon
                                                        <span class="text-muted">(third)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_icon_third"
                                                        id="faculty_icon_third"
                                                        class="form-control @error('faculty_icon_third') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_icon_third'] : old('faculty_icon_third') }}"
                                                        required>
                                                    @error('faculty_icon_third')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_fourth" class="form-label">Faculty Label <span
                                                            class="text-muted">(fourth)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_fourth" id="faculty_fourth"
                                                        class="form-control @error('faculty_fourth') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_fourth'] : old('faculty_fourth') }}"
                                                        required>
                                                    @error('faculty_fourth')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_fourth_desc" class="form-label">
                                                        Faculty Description <span class="text-muted">(fourth)</span>
                                                    </label>
                                                    <textarea class="form-control " id="faculty_fourth_desc" name="faculty_fourth_desc" rows="2">{{ isset($check) ? $check->content['faculty_fourth_desc'] : old('faculty_fourth_desc') }}</textarea>
                                                    @error('faculty_fourth_desc')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="faculty_icon_fourth" class="form-label">Faculty Icon
                                                        <span class="text-muted">(fourth)</span> <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="faculty_icon_fourth"
                                                        id="faculty_icon_fourth"
                                                        class="form-control @error('faculty_icon_fourth') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['faculty_icon_fourth'] : old('faculty_icon_fourth') }}"
                                                        required>
                                                    @error('faculty_icon_fourth')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="description_left" class="form-label">
                                                        Description Left
                                                    </label>
                                                    <textarea class="form-control content" id="description_left" name="description_left" rows="2">{{ isset($check) ? $check->content['description_left'] : old('description_left') }}</textarea>
                                                    @error('description_left')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="description_right" class="form-label">
                                                        Description Right
                                                    </label>
                                                    <textarea class="form-control content" id="description_right" name="description_right" rows="2">{{ isset($check) ? $check->content['description_right'] : old('description_right') }}</textarea>
                                                    @error('description_right')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                {{-- END --}}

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
