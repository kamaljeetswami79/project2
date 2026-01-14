<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <form action="{{ route('admin.add-page') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @isset($check)
                                                <input type="hidden" class='id' name='id'
                                                    value='{{ $check->id }}' class='form-control'>
                                            @endisset
                                            <div class="row">
                                                <!-- Blog Title -->
                                                <div class="row">

                                                    <div class="mb-3 col-6">
                                                        <label for="title" class="form-label">Page Title<span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="title" id="title"
                                                            class="form-control @error('title') is-invalid @enderror char-count"
                                                            value="{{ isset($check) ? $check->title : old('title') }}"
                                                            required>
                                                        @error('title')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Slug -->
                                                    <div class="mb-3 col-6">
                                                        <label for="slug" class="form-label">Slug
                                                            (URL-friendly)<span class="text-danger">*</span></label>
                                                        <input type="text" name="slug" id="slug"
                                                            class="form-control @error('slug') is-invalid @enderror char-count"
                                                            value="{{ isset($check) ? $check->slug : old('slug') }}"
                                                            readonly>
                                                        @error('slug')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Content -->
                                            <div class="mb-3">
                                                <label for="content" class="form-label">Content<span
                                                        class="text-danger">*</span></label>
                                                <textarea name="content" id="content" class="form-control content @error('content') is-invalid @enderror char-count"
                                                    rows="6">{!! isset($check) ? $check->content : old('content') !!}</textarea>
                                                @error('content')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary mt-3">Submit</button>

                                            <a href="{{ route('admin.pages') }}" class="btn btn-primary mt-3">Back</a>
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
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script>
        document.querySelectorAll('.content').forEach((element) => {
            ClassicEditor
                .create(element, {
                    extraPlugins: [SimpleUploadPlugin],
                })
                .then(editor => {
                    console.log('CKEditor ready, uploads working 🚀');
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>

    <script>
        // tinymce.init({
        //     selector: 'textarea.content', // Target the textarea with ID "content"
        //     plugins: 'advlist autolink lists link image charmap print preview anchor', // You can adjust plugins as needed
        //     toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | code', // Add desired toolbar options
        //     height: 300, // Adjust the height of the editor
        //     setup: function(editor) {
        //         editor.on('change', function() {
        //             editor.save(); // Ensure data gets saved back to the textarea
        //         });
        //     }
        // });

        // Auto-generate slug from title
        $('#title').on('keyup', function() {
            var title = $(this).val();
            var slug = title.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
            $('#slug').val(slug);
        });
    </script>

</x-app-layout>
