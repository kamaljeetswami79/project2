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
                                            <img src="{{ asset('assets\img\sections\itenary.png') }}"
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

                                                <div id="itinerary-wrapper">

                                                    @if (isset($check))
                                                        @foreach ($check->content['sections'] ?? [] as $i => $section)
                                                            <div class="itinerary-item border p-3 mb-3">
                                                                <input type="text"
                                                                    name="sections[{{ $i }}][title]"
                                                                    class="form-control mb-2"
                                                                    value="{{ $section['title'] }}"
                                                                    placeholder="Itinerary Title">

                                                                <textarea name="sections[{{ $i }}][description]" class="form-control content" rows="4"
                                                                    placeholder="Description">{{ $section['description'] }}</textarea>

                                                                <button type="button"
                                                                    class="btn btn-danger mt-2 remove-itinerary">
                                                                    Remove
                                                                </button>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="itinerary-item border p-3 mb-3">
                                                            <input type="text" name="sections[0][title]"
                                                                class="form-control mb-2" placeholder="Itinerary Title">

                                                            <textarea name="sections[0][description]" class="form-control content" rows="4" placeholder="Description"></textarea>
                                                        </div>
                                                    @endif

                                                </div>

                                                <button type="button" id="add-itinerary" class="btn btn-success">
                                                    + Add Itinerary
                                                </button>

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
        // document.querySelectorAll('.content').forEach((element) => {
        //     ClassicEditor
        //         .create(element)
        //         .then(editor => {
        //             // console.log('CKEditor initialized on:', element);
        //         })
        //         .catch(error => {
        //             // console.error('CKEditor error:', error);
        //         });
        // });

        let editors = {};

        function initEditor(textarea) {
            let id = textarea.getAttribute('id');

            ClassicEditor
                .create(textarea)
                .then(editor => {
                    editors[id] = editor; // store instance
                })
                .catch(error => {
                    console.error(error);
                });
        }

        document.querySelectorAll('.content').forEach((element, index) => {
            if (!element.id) {
                element.id = 'editor_' + index;
            }
            initEditor(element);
        });

        $(document).ready(function() {

            let index = {{ isset($check) ? count($check->content['sections'] ?? []) : 1 }};

            $('#add-itinerary').on('click', function() {

                let editorId = 'editor_' + index;

                let html = `
            <div class="itinerary-item border p-3 mb-3">
                <input type="text"
                       name="sections[${index}][title]"
                       class="form-control mb-2"
                       placeholder="Itinerary Title">

                <textarea id="${editorId}"
                          name="sections[${index}][description]"
                          class="form-control content"
                          rows="4"
                          placeholder="Description"></textarea>

                <button type="button"
                        class="btn btn-danger mt-2 remove-itinerary">
                    Remove
                </button>
            </div>
        `;

                $('#itinerary-wrapper').append(html);

                // 🔥 CKEditor INIT for new textarea
                initEditor(document.getElementById(editorId));

                index++;
            });

        });

        $(document).on('click', '.remove-itinerary', function() {

            let textarea = $(this).closest('.itinerary-item').find('textarea')[0];
            let id = textarea.getAttribute('id');

            // 🔥 destroy editor instance
            if (editors[id]) {
                editors[id].destroy();
                delete editors[id];
            }

            $(this).closest('.itinerary-item').remove();
        });
    </script>

    <script>
        // $(document).ready(function() {

        //     let index = {{ isset($check) ? count($check->content['sections'] ?? []) : 1 }};

        //     // ADD / CLONE
        //     $('#add-itinerary').on('click', function() {

        //         let html = `
    //             <div class="itinerary-item border p-3 mb-3">
    //                 <input type="text"
    //                     name="sections[${index}][title]"
    //                     class="form-control mb-2"
    //                     placeholder="Itinerary Title">

    //                 <textarea name="sections[${index}][description]"
    //                         class="form-control content"
    //                         rows="4"
    //                         placeholder="Description"></textarea>

    //                 <button type="button" class="btn btn-danger mt-2 remove-itinerary">
    //                     Remove
    //                 </button>
    //             </div>
    //         `;

        //         $('#itinerary-wrapper').append(html);
        //         index++;
        //     });

        //     // REMOVE
        //     $(document).on('click', '.remove-itinerary', function() {
        //         $(this).closest('.itinerary-item').remove();
        //     });

        // });

        $('.lfm-btn').filemanager('file');
    </script>
</x-app-layout>
