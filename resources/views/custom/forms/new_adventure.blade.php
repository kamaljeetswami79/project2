<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">
                    <div class="card-header">
                        <div class="row">
                            <img src="{{ asset('assets\img\sections\new_adventure.jpg') }}" alt="HeroSection"
                                class="img-fluid" width="350">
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
                                                    <label for="image" class="form-label">Image</label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="image" id="lfm-img" data-preview="imagePre"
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
                                                    <label for="btn_text" class="form-label">
                                                        Button Text
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="btn_text" id="btn_text"
                                                        class="form-control @error('btn_text') is-invalid @enderror"
                                                        value="{{ isset($check) ? $check->content['btn_text'] ?? '' : old('btn_text') }}"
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
                                                        value="{{ isset($check) ? $check->content['btn_link'] ?? '' : old('btn_link') }}"
                                                        required>
                                                    @error('btn_link')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!--<div id="itinerary-wrapper">-->

                                                <!--    @if (isset($check))-->
                                                <!--        @foreach ($check->content['sections'] ?? [] as $i => $item)-->
                                                <!--            <div class="itinerary-item border p-3 mb-3">-->
                                                <!--                <input type="text"-->
                                                <!--                    name="sections[{{ $i }}][title]"-->
                                                <!--                    class="form-control mb-2"-->
                                                <!--                    value="{{ $item['title'] }}"-->
                                                <!--                    placeholder="Feature Title">-->

                                                <!--                <textarea name="sections[{{ $i }}][description]" class="form-control content" rows="4"-->
                                                <!--                    placeholder="Feature Description">{{ $item['description'] }}</textarea>-->

                                                <!--                <button type="button"-->
                                                <!--                    class="btn btn-danger mt-2 remove-itinerary">-->
                                                <!--                    Remove-->
                                                <!--                </button>-->
                                                <!--            </div>-->
                                                <!--        @endforeach-->
                                                <!--    @else-->
                                                <!--        <div class="itinerary-item border p-3 mb-3">-->
                                                <!--            <input type="text" name="sections[0][title]"-->
                                                <!--                class="form-control mb-2" placeholder="Feature Title">-->

                                                <!--            <textarea name="sections[0][description]" class="form-control content" rows="4"-->
                                                <!--                placeholder="Feature Description"></textarea>-->
                                                <!--        </div>-->
                                                <!--    @endif-->

                                                <!--</div>-->

                                                <!--<button type="button" id="add-itinerary" class="btn btn-success">-->
                                                <!--    + Add-->
                                                <!--</button>-->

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

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        document.querySelectorAll('.content').forEach((element) => {
            ClassicEditor
                .create(element)
                .then(editor => {
                    // console.log('CKEditor initialized on:', element);
                })
                .catch(error => {
                    // console.error('CKEditor error:', error);
                });
        });

        // let editors = {};

        // function initEditor(textarea) {
        //     let id = textarea.getAttribute('id');

        //     ClassicEditor
        //         .create(textarea)
        //         .then(editor => {
        //             editors[id] = editor; // store instance
        //         })
        //         .catch(error => {
        //             console.error(error);
        //         });
        // }

        // document.querySelectorAll('.content').forEach((element, index) => {
        //     if (!element.id) {
        //         element.id = 'editor_' + index;
        //     }
        //     initEditor(element);
        // });

        // $(document).ready(function() {

        //     let index = {{ isset($check) ? count($check->content['sections'] ?? []) : 1 }};

        //     $('#add-itinerary').on('click', function() {

        //         let editorId = 'editor_' + index;

        //         let html = `
        //     <div class="itinerary-item border p-3 mb-3">
        //         <input type="text"
        //               name="sections[${index}][title]"
        //               class="form-control mb-2"
        //               placeholder="Feature Title">

        //         <textarea id="${editorId}"
        //                   name="sections[${index}][description]"
        //                   class="form-control content"
        //                   rows="4"
        //                   placeholder="Feature Description"></textarea>

        //         <button type="button"
        //                 class="btn btn-danger mt-2 remove-itinerary">
        //             Remove
        //         </button>
        //     </div>
        // `;

        //         $('#itinerary-wrapper').append(html);

        //         // 🔥 CKEditor INIT for new textarea
        //         initEditor(document.getElementById(editorId));

        //         index++;
        //     });

        // });

        // $(document).on('click', '.remove-itinerary', function() {

        //     let textarea = $(this).closest('.itinerary-item').find('textarea')[0];
        //     let id = textarea.getAttribute('id');

        //     // 🔥 destroy editor instance
        //     if (editors[id]) {
        //         editors[id].destroy();
        //         delete editors[id];
        //     }

        //     $(this).closest('.itinerary-item').remove();
        // });
    </script>

</x-app-layout>
