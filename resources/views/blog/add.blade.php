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
                                        <form action="{{ route('admin.add-blog') }}" method="POST"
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
                                                        <label for="title" class="form-label">Blog Title<span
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

                                                {{-- <div class="mb-3">
                                                    <label for="category" class="form-label">Category<span
                                                            class="text-danger">*</span></label>
                                                    <select name="category" id="category" class="form-control">
                                                        <option value="" disabled selected>Select</option>
                                                        <option value="news"
                                                            {{ isset($check) ? ($check->category == 'news' ? 'selected' : '') : '' }}
                                                            {{ old('category') == 'news' ? 'selected' : '' }}>
                                                            News
                                                        </option>
                                                        <option value="feature"
                                                            {{ isset($check) ? ($check->category == 'feature' ? 'selected' : '') : '' }}
                                                            {{ old('category') == 'feature' ? 'selected' : '' }}>
                                                            Feature
                                                        </option>
                                                        <option value="interview"
                                                            {{ isset($check) ? ($check->category == 'interview' ? 'selected' : '') : '' }}
                                                            {{ old('category') == 'interview' ? 'selected' : '' }}>
                                                            Interview
                                                        </option>
                                                        <option value="interview"
                                                            {{ isset($check) ? ($check->category == 'openion' ? 'selected' : '') : '' }}
                                                            {{ old('category') == 'openion' ? 'selected' : '' }}>
                                                            Openion
                                                        </option>
                                                    </select>
                                                    @error('category')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div> --}}

                                                <!-- Caption 2 -->
                                            </div>

                                            <!-- Image Upload -->
                                            <div class="mb-3">
                                                <label for="image" class="form-label">Image</label>
                                                <input type="file" name="image" id="image" class="form-control">
                                                @isset($check)
                                                    <div class="mt-2">
                                                        <img src="{{ asset($check->image) }}" alt="Current Image" style="max-height: 100px;">
                                                    </div>
                                                @endisset
                                                @error('image')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Caption 2 -->
                                            {{-- <div class="mb-3">
                                                <label for="thumb_caption" class="form-label">Thumbnail Caption</label>
                                                <textarea name="thumb_caption" id="thumb_caption" class="form-control char-count" rows="6">{!! isset($check) ? $check->thumb_caption : old('thumb_caption') !!}</textarea>
                                            </div> --}}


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

                                            <!-- Author -->
                                            <div class="mb-3">
                                                <label for="author" class="form-label">Author Name</label>
                                                <input type="text" name="author"
                                                    class="form-control @error('author') is-invalid @enderror"
                                                    value="{{ isset($check) ? $check->author : old('author') }}">
                                                @error('author')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <hr>
                                            <h5>SEO Meta Details</h5>

                                            <!-- Meta Title -->
                                            <div class="mb-3">
                                                <label for="meta_title" class="form-label">Meta Title</label>
                                                <input type="text" name="meta_title"
                                                    class="form-control @error('meta_title') is-invalid @enderror"
                                                    value="{{ isset($check) ? $check->meta_title : old('meta_title') }}">
                                                @error('meta_title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Meta Description -->
                                            <div class="mb-3">
                                                <label for="meta_description" class="form-label">Meta
                                                    Description</label>
                                                <textarea name="meta_description" class="form-control @error('meta_description') is-invalid @enderror" rows="3">{{ isset($check) ? $check->meta_description : old('meta_description') }}</textarea>
                                                @error('meta_description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Meta Keywords -->
                                            <div class="mb-3">
                                                <label for="meta_keywords" class="form-label">Meta Keywords (comma
                                                    separated)</label>
                                                <input type="text" name="meta_keywords"
                                                    class="form-control @error('meta_keywords') is-invalid @enderror"
                                                    value="{{ isset($check) ? $check->meta_keywords : old('meta_keywords') }}">
                                                @error('meta_keywords')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Publish Date -->
                                            <div class="mb-3">
                                                <label for="published_at" class="form-label">Publish Date</label>
                                                <input type="datetime-local" name="published_at"
                                                    class="form-control @error('published_at') is-invalid @enderror"
                                                    value="{{ isset($check) ? $check->published_at : old('published_at') }}">
                                                @error('published_at')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary mt-3">Submit</button>

                                            <a href="{{ route('admin.blogs') }}"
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
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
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
        $('.lfm-btn').filemanager('file');
    </script>

</x-app-layout>
