<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 text-capitalize">Home Page Content</h5>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-tabs mb-4">
                                <li class="nav-item">
                                    <a class="nav-link{{ request()->routeIs('admin.cms.homepage.who-we-are') ? ' active' : '' }}"
                                        href="{{ route('admin.cms.homepage.who-we-are') }}">Hero</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.what-we-do') ? ' active' : '' }}"
                                        href="{{ route('admin.cms.homepage.what-we-do') }}">About Us</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.banner') ? ' active' : '' }}"
                                        href="{{ route('admin.cms.homepage.banner') }}">Banner</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.experinces') ? ' active' : '' }}"
                                        href="{{ route('admin.cms.homepage.experinces') }}">Experinces</a>
                                </li>
                            </ul>
                            {{-- Who we are form --}}
                            @if (request()->routeIs('admin.cms.homepage.who-we-are'))
                                <form method="POST" action="{{ route('admin.cms.homepage.update', 'who_we_are') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="header" class="form-label">Header</label>
                                        <input type="text" class="form-control char-count" id="header"
                                            name="header" value="{{ $content->content['header'] ?? '' }}"
                                            placeholder="It’s Time To Travel" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="home_title" class="form-label">Title</label>
                                        <input type="text" class="form-control char-count" id="home_title"
                                            name="home_title" value="{{ $content->content['home_title'] ?? '' }}"
                                            placeholder="We are reimagining energy systems to prioritise communities, workers, and the environment."
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="para" class="form-label">Hero Paragraph</label>
                                        <input type="text" class="form-control char-count" id="para"
                                            name="para" value="{{ $content->content['para'] ?? '' }}"
                                            placeholder="We make your travel feel easy and get you there! Don’t have an idea? We’ll create one for you too. Your journey starts here."
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="btn_link" class="form-label">Button Link
                                        </label>
                                        {{--
                                    Upload Animation- GIF (Play once), MP4 (Play once) <input type="file" class="form-control" id="feature_icon" name="feature_icon[]"
                                        accept="image/*" placeholder="Upload icon image" multiple> --}}
                                        <input type="url" class="form-control char-count" id="btn_link"
                                            name="btn_link" value="{{ $content->content['btn_link'] ?? '' }}"
                                            placeholder="Page URL/" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="btn_link" class="form-label">
                                            Animation Poster
                                            @if (!empty($content->content['feature_gif']))
                                                <a href="{{ asset('storage/' . $content->content['feature_gif']) }}"
                                                    target="_blank">View</a>
                                            @endif

                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a id="thumbnail" data-input="poster" data-preview="posterPre"
                                                    class="btn btn-primary text-white">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="poster" class="form-control" type="text" name="poster"
                                                placeholder="Click to select file"
                                                value="{{ isset($content) ? $content->content['poster'] : old('poster') }}">
                                        </div>
                                        <div id="posterPre" style="margin-top:15px;max-height:100px;">
                                            @if ($content)
                                                @if ($content->content['poster'])
                                                    <img src="{{ $content->content['poster'] }}" width="100px"
                                                        alt="poster">
                                                @endif
                                            @endif
                                        </div>
                                    </div>

                                    <!--<div class="mb-3">-->
                                    <!--    <label for="btn_link" class="form-label">-->
                                    <!--        Upload Animation- GIF (Play once), MP4 (Play once)-->
                                    <!--        @if (!empty($content->content['feature_gif']))
-->
                                    <!--                <a href="{{ asset('storage/' . $content->content['feature_gif']) }}"-->
                                    <!--                    target="_blank">View</a>-->
                                    <!--
@endif-->

                                    <!--    </label>-->
                                    <!--        <div class="input-group">-->
                                    <!--            <span class="input-group-btn">-->
                                    <!--                <a id="lfm" data-input="feature_gif" data-preview="holder" class="btn btn-primary text-white">-->
                                    <!--                    <i class="fa fa-picture-o"></i> Select Image-->
                                    <!--                </a>-->
                                    <!--            </span>-->
                                    <!--            <input id="feature_gif" class="form-control" type="text" name="feature_gif" placeholder="Click to select file" value="{{ isset($content) ? $content->content['feature_gif'] : old('feature_gif') }}">-->
                                    <!--        </div>-->
                                    <!--        <div id="holder" style="margin-top:15px;max-height:100px;">-->
                                    <!--            @if ($content)
-->
                                    <!--            @if ($content->content['feature_gif'])
-->
                                    <!--                    <img src="{{ $content->content['feature_gif'] }}" width="100px" alt="Image">-->
                                    <!--
@endif-->
                                    <!--
@endif-->
                                    <!--        </div>-->
                                    <!--</div>-->
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                                </form>
                                {{-- What we do form --}}
                            @elseif(request()->routeIs('admin.cms.homepage.what-we-do'))
                                <form method="POST" action="{{ route('admin.cms.homepage.update', 'what_we_do') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="header" class="form-label">Header</label>
                                        <input type="text" class="form-control" id="header" name="header"
                                            value="{{ $content->content['header'] ?? '' }}" placeholder="What we do"
                                            required>
                                        @error('header')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="para" class="form-label">
                                            Description
                                        </label>
                                        <textarea class="form-control" id="para" name="para" rows="2"
                                            placeholder="e.g. We conduct intersectional research, drive collective action, and partner with institutions, citizens, and communities to build equitable and inclusive energy systems."
                                            required>{{ $content->content['para'] ?? '' }}</textarea>
                                        @error('para')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="card_first" class="form-label">
                                            Points
                                        </label>
                                        <textarea class="form-control content" id="card_first" name="card_first" rows="2">{{ $content->content['card_first'] ?? '' }}</textarea>
                                        @error('card_first')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="img_big" class="form-label">
                                            Image(Big)

                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="img_bigposter" data-preview="img_bigposterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="img_bigposter" class="form-control" type="text"
                                                name="img_big" placeholder="Click to select file"
                                                value="{{ isset($content) ? $content->content['img_big'] : old('img_big') }}">
                                            <div id="img_bigposterPre" style="margin-top:15px;max-height:100px;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="img_small" class="form-label">
                                            Image(Small)
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="img_smallposter" data-preview="img_smallposterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="img_smallposter" class="form-control" type="text"
                                                name="img_small" placeholder="Click to select file"
                                                value="{{ isset($content) ? $content->content['img_small'] : old('img_small') }}">
                                            <div id="img_smallposterPre" style="margin-top:15px;max-height:100px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="btn_link_first" class="form-label">
                                            Learn More(CTA)
                                        </label>
                                        <input type="url" class="form-control char-count" id="btn_link_first"
                                            name="btn_link_first"
                                            value="{{ $content->content['btn_link_first'] ?? '' }}"
                                            placeholder="Page URL/" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                                </form>
                                {{-- Banner form --}}
                            @elseif(request()->routeIs('admin.cms.homepage.banner'))
                                <form method="POST" action="{{ route('admin.cms.homepage.update', 'banner') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" class="form-control" id="title" name="title"
                                            value="{{ $content->content['title'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="para" class="form-label">
                                            Paragraph
                                        </label>
                                        <textarea class="form-control content" id="para" name="para" rows="2">{{ $content->content['para'] ?? '' }}</textarea>
                                        @error('para')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="btn_text" class="form-label">Button Text</label>
                                        <input type="text" class="form-control" id="btn_text" name="btn_text"
                                            value="{{ $content->content['btn_text'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('btn_text')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="btn_link" class="form-label">Button Link</label>
                                        <input type="url" class="form-control" id="btn_link" name="btn_link"
                                            value="{{ $content->content['btn_link'] ?? '' }}" placeholder="Page URL/"
                                            required>
                                        @error('btn_link')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="bg_img" class="form-label">
                                            Background Image
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="bg_imgposter" data-preview="bg_imgposterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="bg_imgposter" class="form-control" type="text"
                                                name="bg_img" placeholder="Click to select file"
                                                value="{{ $content->content['bg_img'] ?? '' }}">
                                            <div id="bg_imgposterPre" style="margin-top:15px;max-height:100px;">
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                                </form>
                            @elseif(request()->routeIs('admin.cms.homepage.experinces'))
                                <form method="POST" action="{{ route('admin.cms.homepage.update', 'experinces') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" class="form-control" id="title" name="title"
                                            value="{{ $content->content['title'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="bg_img" class="form-label">
                                            Background Image
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="bg_imgposter" data-preview="bg_imgposterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="bg_imgposter" class="form-control" type="text"
                                                name="bg_img" placeholder="Click to select file"
                                                value="{{ $content->content['bg_img'] ?? '' }}">
                                        </div>
                                        <div id="bg_imgposterPre" style="margin-top:15px;max-height:100px;">
                                        </div>
                                    </div>
                                    <hr>

                                    <div class="mb-3">
                                        <label for="title_2" class="form-label">Title Second</label>
                                        <input type="text" class="form-control" id="title_2" name="title_2"
                                            value="{{ $content->content['title_2'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="bg_img_2" class="form-label">
                                            Background Image Second
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="bg_img_2poster" data-preview="bg_img_2posterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="bg_img_2poster" class="form-control" type="text"
                                                name="bg_img_2" placeholder="Click to select file"
                                                value="{{ $content->content['bg_img_2'] ?? '' }}">
                                        </div>
                                        <div id="bg_img_2posterPre" style="margin-top:15px;max-height:100px;">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="title_3" class="form-label">Title Third</label>
                                        <input type="text" class="form-control" id="title_3" name="title_3"
                                            value="{{ $content->content['title_3'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="bg_img_3" class="form-label">
                                            Background Image Third
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="bg_img_3poster" data-preview="bg_img_3posterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="bg_img_3poster" class="form-control" type="text"
                                                name="bg_img_3" placeholder="Click to select file"
                                                value="{{ $content->content['bg_img_3'] ?? '' }}">
                                        </div>
                                        <div id="bg_img_3posterPre" style="margin-top:15px;max-height:100px;">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="title_4" class="form-label">Title Fourt</label>
                                        <input type="text" class="form-control" id="title_4" name="title_4"
                                            value="{{ $content->content['title_4'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="bg_img_4" class="form-label">
                                            Background Image Third
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="bg_img_4poster" data-preview="bg_img_4posterPre"
                                                    class="btn btn-primary text-white lfm-btn mb-0">
                                                    <i class="fa fa-picture-o"></i> Select Image
                                                </a>
                                            </span>
                                            <input id="bg_img_4poster" class="form-control" type="text"
                                                name="bg_img_4" placeholder="Click to select file"
                                                value="{{ $content->content['bg_img_4'] ?? '' }}">
                                        </div>
                                        <div id="bg_img_4posterPre" style="margin-top:15px;max-height:100px;">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"
                integrity="sha512-+k1pnlgt4F1H8L7t3z95o3/KO+o78INEcXTbnoJQ/F2VqDVhWoaiVml/OEHv9HsVgxUaVW+IbiZPUJQfF/YxZw=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
            <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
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
            </script>
            <script>
                $('#thumbnail').filemanager('file');
                $('.lfm-btn').filemanager('file');
                $('#lfm').filemanager('file'); // agar sirf images allow karni hain
                $('#lfm2').filemanager('file'); // agar sirf images allow karni hain
                $('#lfm3').filemanager('file');
                $('#lfm4').filemanager('file');
            </script>

</x-app-layout>
