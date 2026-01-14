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
                                        <form action="{{ route('admin.add-trips') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @isset($check)
                                                <input type="hidden" class='id' name='id'
                                                    value='{{ $check->id }}' class='form-control'>
                                            @endisset
                                            <div class="row">

                                                <div class="row">
                                                    <div class="col mb-3">
                                                        <select name="category" id="category" class="form-select">
                                                            <option value="">Select Category</option>
                                                            @if (count($categories))
                                                                @foreach ($categories as $category)
                                                                    <option value="{{ $category->id }}"
                                                                        {{ isset($check) ? ($check->category_id == $category->id ? 'selected' : '') : (old('image') == $category->id ? 'selected' : '') }}>
                                                                        {{ $category->name }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>

                                                    <div class="col mb-3">
                                                        <select name="sub_category" id="sub_category"
                                                            class="form-select">
                                                            <option value="">Select Sub-Category</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="mb-3 col">
                                                        <label for="name" class="form-label">Trip Name<span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="name" id="name"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            value="{{ isset($check) ? $check->name : old('name') }}"
                                                            required>
                                                        @error('name')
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

                                                <div class="mb-3">
                                                    <label for="content" class="form-label">Description<span
                                                            class="text-danger">*</span></label>
                                                    <textarea name="content" id="content" class="form-control" cols="30" rows="10">{{ isset($check) ? $check->content : old('content') }}</textarea>
                                                    @error('content')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="image" class="form-label">Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="image" id="lfm-img" data-preview="imagePre"
                                                                class="btn btn-primary text-white lfm-btn mb-0">
                                                                <i class="fa fa-picture-o"></i> Select Image
                                                            </a>
                                                        </span>
                                                        <input id="image" class="form-control" type="text"
                                                            name="image" placeholder="Click to select file"
                                                            value="{{ isset($check) ? $check->image : old('image') }}">
                                                    </div>
                                                    <div id="imagePre" style="margin-top:15px;max-height:100px;">
                                                    </div>
                                                    @error('image')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit"
                                                            class="btn btn-primary mt-3">Submit</button>

                                                        <a href="{{ route('admin.trips') }}"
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
        ClassicEditor
            .create(document.querySelector('#content'))
            .then(editor => {
                console.log('CKEditor initialized', editor);
            })
            .catch(error => {
                console.error('CKEditor error:', error);
            });

        // Auto-generate slug from title
        $('#name').on('keyup', function() {
            var title = $(this).val();
            var slug = title.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
            $('#slug').val(slug);
        });
    </script>

    <script>
        $('.lfm-btn').filemanager('file');
    </script>

    <script>
        $(document).ready(function() {
            let selectedSubCategory = "{{ old('sub_category', $check->subcategory_id ?? '') }}";

            function loadSubCategories(categoryId, selectedSubCategory = null) {

                if (!categoryId) return;

                $.ajax({
                    url: '{{ route('admin.get-sub-category') }}',
                    type: 'GET',
                    data: {
                        id: categoryId
                    },
                    success: function(response) {

                        let $subCategory = $('#sub_category');
                        $subCategory.html('<option value="">Select Sub-Category</option>');

                        if (response.length) {
                            $.each(response, function(index, item) {

                                let selected = selectedSubCategory == item.id ? 'selected' : '';

                                $subCategory.append(
                                    `<option value="${item.id}" ${selected}>${item.name}</option>`
                                );
                            });
                        }
                    },
                    error: function(xhr) {
                        console.log("AJAX Error:", xhr.responseText);
                    }
                });
            }

            // 🔥 change event
            $('#category').on('change', function() {
                loadSubCategories($(this).val());
            });

            // 🚀 page load pe call (edit case)
            let categoryId = $('#category').val();
            if (categoryId) {
                loadSubCategories(categoryId, selectedSubCategory);
            }

        });
    </script>

</x-app-layout>
