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
                                            <img src="{{ asset('assets\img\sections\inc_exc.png') }}"
                                                alt="BannerSection" class="img-fluid" width="350">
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
                                                    <label for="title_inc" class="form-label">
                                                        Title <span class="text-muted">(For includes)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="title_inc" id="title_inc"
                                                        class="form-control @error('title_inc') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['title_inc'] : old('title_inc') }}"
                                                        required>
                                                    @error('title_inc')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>


                                                <div class="mb-3">
                                                    <label for="indlude" class="form-label">
                                                        Includes <span class="text-muted">(Comma Seperated)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="indlude" id="indlude"
                                                        class="form-control @error('indlude') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['indlude'] : old('indlude') }}"
                                                        required>
                                                    @error('indlude')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="title_exc" class="form-label">
                                                        Title <span class="text-muted">(For not includes)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="title_exc" id="title_exc"
                                                        class="form-control @error('title_exc') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['title_exc'] : old('title_exc') }}"
                                                        required>
                                                    @error('title_exc')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="exclude" class="form-label">
                                                        Not Includes <span class="text-muted">(Comma Seperated)</span>
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" name="exclude" id="exclude"
                                                        class="form-control @error('exclude') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['exclude'] : old('exclude') }}"
                                                        required>
                                                    @error('exclude')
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
