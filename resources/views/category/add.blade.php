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
                                        <form action="{{ route('admin.add-category') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @isset($check)
                                                <input type="hidden" class='id' name='id'
                                                    value='{{ $check->id }}' class='form-control'>
                                            @endisset
                                            <div class="row">

                                                <div class="row">
                                                    <div class="mb-3 col-6">
                                                        <label for="name" class="form-label">Name<span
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
                                                    <label class="form-label">Has Subcategories?</label>
                                                    <div>
                                                        <label><input type="radio" name="has_sub" value="0"
                                                                {{ isset($check) && !$check->has_subcategory ? 'checked' : '' }}>
                                                            No</label>

                                                        <label class="ms-3"><input type="radio" name="has_sub"
                                                                value="1"
                                                                {{ isset($check) && $check->has_subcategory ? 'checked' : '' }}>
                                                            Yes</label>
                                                    </div>
                                                </div>

                                                <!-- SUBCATEGORY REPEATER -->
                                                <div id="subcategory-box" style="display:none">

                                                    <label class="form-label fw-bold">Subcategories</label>

                                                    <div id="subcategory-wrapper">

                                                        @if (isset($check) && count($check->subcategories) > 0)
                                                            @foreach ($check->subcategories as $sub)
                                                                <div class="subcat-item mb-2 d-flex">
                                                                    <input type="text" name="subcategories[]"
                                                                        class="form-control" value="{{ $sub->name }}"
                                                                        placeholder="Subcategory name">

                                                                    <button type="button"
                                                                        class="btn btn-danger ms-2 remove-subcat">X</button>
                                                                </div>
                                                            @endforeach
                                                        @endif

                                                    </div>

                                                    <button type="button" id="add-subcat"
                                                        class="btn btn-success mt-2">+ Add Subcategory</button>
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit"
                                                            class="btn btn-primary mt-3">Submit</button>

                                                        <a href="{{ route('admin.category') }}"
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

        document.addEventListener("DOMContentLoaded", function() {

            function toggleSubcats() {
                const val = document.querySelector('input[name="has_sub"]:checked')?.value;
                document.getElementById('subcategory-box').style.display = (val == "1") ? 'block' : 'none';
            }

            toggleSubcats();

            document.querySelectorAll('input[name="has_sub"]').forEach(radio => {
                radio.addEventListener('change', toggleSubcats);
            });

            document.getElementById('add-subcat').addEventListener('click', () => {
                let html = `
            <div class="subcat-item mb-2 d-flex">
                <input type="text" name="subcategories[]" class="form-control" placeholder="Subcategory name">
                <button type="button" class="btn btn-danger ms-2 remove-subcat">X</button>
            </div>
        `;
                document.getElementById('subcategory-wrapper').insertAdjacentHTML('beforeend', html);
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-subcat')) {
                    e.target.parentElement.remove();
                }
            });

        });

        // Auto-generate slug from title
        $('#name').on('keyup', function() {
            var title = $(this).val();
            var slug = title.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
            $('#slug').val(slug);
        });
    </script>

    {{-- <script>
        $('.lfm-btn').filemanager('file');
    </script> --}}

</x-app-layout>
