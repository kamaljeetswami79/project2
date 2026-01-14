<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                {{-- Hero Form --}}
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'hero']) }}">
                                            <img src="{{ asset('assets\img\sections\hero.jpeg') }}" alt="HeroSection"
                                                width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- About Form --}}
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'about']) }}">
                                            <img src="{{ asset('assets\img\sections\about.jpeg') }}" alt="AboutSection"
                                                width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Travel Form --}}
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'travel']) }}">
                                            <img src="{{ asset('assets\img\sections\travel.jpeg') }}"
                                                alt="TravelSection" width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Trips form --}}
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'trips']) }}">
                                            <img src="{{ asset('assets\img\sections\trips.jpeg') }}" alt="TripsSection"
                                                width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Second Row --}}
            <div class="row">
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'experiences']) }}">
                                            <img src="{{ asset('assets\img\sections\experiences.jpeg') }}"
                                                alt="ExperienceSection" width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'tour']) }}">
                                            <img src="{{ asset('assets\img\sections\tour.jpeg') }}" alt="TourSection"
                                                width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'blog']) }}">
                                            <img src="{{ asset('assets\img\sections\blog.png') }}" alt="TourSection"
                                                width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'contact']) }}">
                                            <img src="{{ asset('assets\img\sections\contact.png') }}" alt="TourSection"
                                                width="350">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'banner']) }}">
                                            <img src="{{ asset('assets\img\sections\banner.jpeg') }}"
                                                alt="BannerSection" width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'abanner']) }}">
                                            <img src="{{ asset('assets\img\sections\about_banner.jpeg') }}"
                                                alt="BannerSection" width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'welcome']) }}">
                                            <img src="{{ asset('assets\img\sections\welcome_section.jpeg') }}"
                                                alt="BannerSection" width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'detail']) }}">
                                            <img src="{{ asset('assets\img\sections\trip_detail_section.jpeg') }}"
                                                alt="BannerSection" width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'tour_slider']) }}">
                                            <img src="{{ asset('assets\img\sections\tour_slider.jpg') }}"
                                                alt="BannerSection" width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'new_adventure']) }}">
                                            <img src="{{ asset('assets\img\sections\new_adventure.jpg') }}"
                                                alt="BannerSection" width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'faq']) }}">
                                            <img src="{{ asset('assets\img\sections\faq.jpg') }}" alt="BannerSection"
                                                width="550">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                    <div class="card-body">
                                        <a
                                            href="{{ route('admin.custom-form', ['section' => $section, 'key' => 'explore']) }}">
                                            <img src="{{ asset('assets\img\sections\explore.png') }}"
                                                alt="BannerSection" width="550">
                                        </a>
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
    </script>

    <script>
        $('.lfm-btn').filemanager('file');
    </script>

</x-app-layout>
