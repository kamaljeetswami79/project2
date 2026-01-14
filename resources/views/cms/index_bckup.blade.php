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
                                    href="{{ route('admin.cms.homepage.who-we-are') }}">Who we are</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.what-we-do') ? ' active' : '' }}"
                                    href="{{ route('admin.cms.homepage.what-we-do') }}">What We do</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.research') ? ' active' : '' }}"
                                    href="{{ route('admin.cms.homepage.research') }}">Research Focus</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.blogs') ? ' active' : '' }}"
                                    href="{{ route('admin.cms.homepage.blogs') }}">Blogs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link{{ request()->routeIs('admin.cms.homepage.edit.ground') ? ' active' : '' }}"
                                    href="{{ route('admin.cms.homepage.ground') }}">On the Ground</a>
                            </li>
                        </ul>
                        {{-- Who we are form --}}
                        @if (request()->routeIs('admin.cms.homepage.who-we-are'))
                            <form method="POST" action="{{ route('admin.cms.homepage.update', 'who_we_are') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="home_title" class="form-label">Title</label>
                                    <input type="text" class="form-control char-count" id="home_title" name="home_title"
                                        value="{{ $content->content['home_title'] ?? '' }}"
                                        placeholder="We are reimagining energy systems to prioritise communities, workers, and the environment." required>
                                </div>

                                <div class="mb-3">
                                    <label for="btn_link" class="form-label">Who we are (CTA)
                                        {{-- @if (!empty($content->content['feature_icon']))
                                            @foreach($content->content['feature_icon'] as $image)
                                                <a href="{{ asset('storage/' . $image) }}"
                                                    target="_blank">| Banner{{ $loop->iteration }}</a>
                                            @endforeach
                                        @endif --}}
                                        
                                    </label>
                                    {{--
                                    Upload Animation- GIF (Play once), MP4 (Play once) <input type="file" class="form-control" id="feature_icon" name="feature_icon[]"
                                        accept="image/*" placeholder="Upload icon image" multiple> --}}
                                        <input type="url" class="form-control char-count" id="btn_link" name="btn_link"
                                        value="{{ $content->content['btn_link'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>

                                <div class="mb-3">
                                    <label for="btn_link" class="form-label">
                                        Upload Animation- GIF (Play once), MP4 (Play once)
                                        @if (!empty($content->content['feature_gif']))
                                                <a href="{{ asset('storage/' . $content->content['feature_gif']) }}"
                                                    target="_blank">View</a>
                                        @endif
                                        
                                    </label>
                                    {{-- Upload Animation- GIF (Play once), MP4 (Play once) --}}
                                    <input type="file" class="form-control" id="feature_gif" name="feature_gif"
                                        accept="image/*" placeholder="Upload GIF/MP4">
                                </div>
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
                                        value="{{ $content->content['header'] ?? '' }}"
                                        placeholder="What we do" required>
                                    @error('header')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="para" class="form-label">
                                        Paragraph
                                    </label>
                                    <textarea class="form-control" id="para" name="para" rows="2"
                                        placeholder="e.g. We conduct intersectional research, drive collective action, and partner with institutions, citizens, and communities to build equitable and inclusive energy systems." required>{{ $content->content['para'] ?? '' }}</textarea>
                                    @error('para')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="btn_link" class="form-label">Explore our Work(CTA)
                                    </label>
                                        <input type="url" class="form-control charCount" id="btn_link" name="btn_link"
                                        value="{{ $content->content['btn_link'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>
                               
                                <div class="mb-3">
                                    <label for="card_first" class="form-label">
                                        Card 1
                                    </label>
                                    <textarea class="form-control content" id="card_first" name="card_first" rows="2" >{{ $content->content['card_first'] ?? '' }}</textarea>
                                    @error('card_first')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="btn_link_first" class="form-label">
                                        Learn More(CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="btn_link_first" name="btn_link_first"
                                        value="{{ $content->content['btn_link_first'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>

                                {{-- Card Second --}}
                                <div class="mb-3">
                                    <label for="card_second" class="form-label">
                                        Card 1
                                    </label>
                                    <textarea class="form-control content" id="card_second" name="card_second" rows="2" >{{ $content->content['card_second'] ?? '' }}</textarea>
                                    @error('card_second')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="btn_link_second" class="form-label">
                                        Learn More(CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="btn_link_second" name="btn_link_second"
                                        value="{{ $content->content['btn_link_second'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>

                                {{-- Card third --}}
                                <div class="mb-3">
                                    <label for="card_third" class="form-label">
                                        Card 3
                                    </label>
                                    <textarea class="form-control content" id="card_third" name="card_third" rows="2" >{{ $content->content['card_third'] ?? '' }}</textarea>
                                    @error('card_third')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="btn_link_third" class="form-label">
                                        Learn More(CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="btn_link_third" name="btn_link_third"
                                        value="{{ $content->content['btn_link_third'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>

                                {{-- Card Fourth --}}
                                <div class="mb-3">
                                    <label for="card_fourth" class="form-label">
                                        Card 4
                                    </label>
                                    <textarea class="form-control content" id="card_fourth" name="card_fourth" rows="2" >{{ $content->content['card_fourth'] ?? '' }}</textarea>
                                    @error('card_fourth')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="btn_link_fourth" class="form-label">
                                        Learn More(CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="btn_link_fourth" name="btn_link_fourth"
                                        value="{{ $content->content['btn_link_fourth'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                            </form>
                            {{-- Research form --}}
                        @elseif(request()->routeIs('admin.cms.homepage.research'))
                            <form method="POST" action="{{ route('admin.cms.homepage.update', 'research') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="header" class="form-label">Header</label>
                                        <input type="text" class="form-control" id="header" name="header"
                                            value="{{ $content->content['header'] ?? '' }}"
                                            placeholder="Enter text here" required>
                                        @error('header')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="para" class="form-label">
                                            Paragraph
                                        </label>
                                        <textarea class="form-control" id="para" name="para" rows="2"
                                            placeholder="Enter text here" required>{{ $content->content['para'] ?? '' }}</textarea>
                                        @error('para')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="theme_area" class="form-label">
                                            Thematic Area
                                        </label>
                                        {{-- <textarea class="form-control" id="para" name="para" rows="2"
                                            placeholder="Enter text here" required>{{ $content->content['para'] ?? '' }}</textarea> --}}
                                            <select name="theme_area" id="theme_area" class="form-control">
                                                <option value="Papers and Reports">
                                                    Papers and Reports
                                                </option>
                                                <option value="Regulatory and Policy Submission">
                                                    Regulatory and Policy Submission
                                                </option>
                                                <option value="Policy Brief">
                                                    Policy Brief
                                                </option>
                                                <option value="Book Chapters">
                                                    Book Chapters
                                                </option>
                                            </select>
                                        @error('theme_area')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="feature_img" class="form-label">
                                            Photos JPEG./ WebP.
                                            @if (!empty($content->content['feature_img']))
                                                    <a href="{{ asset('storage/' . $content->content['feature_img']) }}"
                                                        target="_blank">View</a>
                                            @endif
                                            
                                        </label>
                                        {{-- Upload Animation- GIF (Play once), MP4 (Play once) --}}
                                        {{-- <input type="file" class="form-control" id="feature_img" name="feature_img"
                                            accept="image/*" placeholder="Select from the data base"> --}}
                                            <select id="feature_img" name="feature_img" class="form-select">
                                                <option value="">-- Select from the data base --</option>
                                                @foreach($files as $file)
                                                    <option value="{{ $file['path'] }}">{{ $file['name'] }}</option>
                                                @endforeach
                                            </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="pdf_link" class="form-label">
                                            Read More (CTA )
                                            @if (!empty($content->content['pdf_link']))
                                                    <a href="{{ asset('storage/' . $content->content['pdf_link']) }}"
                                                        target="_blank">View</a>
                                            @endif
                                            
                                        </label>
                                            <select id="pdf_link" name="pdf_link" class="form-select">
                                                <option value="">-- PDF link From Data base. --</option>
                                                @foreach($files as $file)
                                                    <option value="{{ $file['path'] }}">{{ $file['name'] }}</option>
                                                @endforeach
                                            </select>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        
                        @elseif(request()->routeIs('admin.cms.homepage.blogs'))
                            <form method="POST" action="{{ route('admin.cms.homepage.update', 'blogs') }}">
                                @csrf
                                <div class="text-muted h3" >Blog 1</div>
                                <div class="mb-3">
                                    <label for="header_first" class="form-label">Header</label>
                                    <input type="text" class="form-control" id="header_first" name="header_first"
                                        value="{{ $content->content['header_first'] ?? '' }}"
                                        placeholder="Enter text here" required>
                                    @error('header_first')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="para_first" class="form-label">
                                        Paragraph
                                    </label>
                                    <textarea class="form-control" id="para_first" name="para_first" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para_first'] ?? '' }}</textarea>
                                    @error('para_first')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="theme_area_first" class="form-label">
                                        Category
                                    </label>
                                    {{-- <textarea class="form-control" id="para" name="para" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para'] ?? '' }}</textarea> --}}
                                        <select name="theme_area_first" id="theme_area_first" class="form-control">
                                            <option value="Opinion">
                                                Opinion
                                            </option>
                                            <option value="News">
                                                News
                                            </option>
                                            <option value="Papers and Reports">
                                                In the Media
                                            </option>
                                        </select>
                                    @error('theme_area_first')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="blog_url_first" class="form-label">
                                        Read More (CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="blog_url_first" name="blog_url_first"
                                        value="{{ $content->content['blog_url_first'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>
                                <div class="text-muted h3" >Blog 2</div>
                                <div class="mb-3">
                                    <label for="header_second" class="form-label">Header</label>
                                    <input type="text" class="form-control" id="header_second" name="header_second"
                                        value="{{ $content->content['header_second'] ?? '' }}"
                                        placeholder="Enter text here" required>
                                    @error('header_second')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="para_second" class="form-label">
                                        Paragraph
                                    </label>
                                    <textarea class="form-control" id="para_second" name="para_second" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para_second'] ?? '' }}</textarea>
                                    @error('para_second')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="theme_area_second" class="form-label">
                                        Category
                                    </label>
                                    {{-- <textarea class="form-control" id="para" name="para" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para'] ?? '' }}</textarea> --}}
                                        <select name="theme_area_second" id="theme_area_second" class="form-control">
                                            <option value="Opinion">
                                                Opinion
                                            </option>
                                            <option value="News">
                                                News
                                            </option>
                                            <option value="Papers and Reports">
                                                In the Media
                                            </option>
                                        </select>
                                    @error('theme_area_second')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="blog_url_second" class="form-label">
                                        Read More (CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="blog_url_second" name="blog_url_second"
                                        value="{{ $content->content['blog_url_second'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>
                                <div class="text-muted h3" >Blog 3</div>
                                <div class="mb-3">
                                    <label for="header_third" class="form-label">Header</label>
                                    <input type="text" class="form-control" id="header_third" name="header_third"
                                        value="{{ $content->content['header_third'] ?? '' }}"
                                        placeholder="Enter text here" required>
                                    @error('header_third')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="para_third" class="form-label">
                                        Paragraph
                                    </label>
                                    <textarea class="form-control" id="para_third" name="para_third" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para_third'] ?? '' }}</textarea>
                                    @error('para_third')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="theme_area_third" class="form-label">
                                        Category
                                    </label>
                                    {{-- <textarea class="form-control" id="para" name="para" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para'] ?? '' }}</textarea> --}}
                                        <select name="theme_area_third" id="theme_area_third" class="form-control">
                                            <option value="Opinion">
                                                Opinion
                                            </option>
                                            <option value="News">
                                                News
                                            </option>
                                            <option value="Papers and Reports">
                                                In the Media
                                            </option>
                                        </select>
                                    @error('theme_area_third')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="blog_url_third" class="form-label">
                                        Read More (CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="blog_url_third" name="blog_url_third"
                                        value="{{ $content->content['blog_url_third'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        
                        @elseif(request()->routeIs('admin.cms.homepage.ground'))
                            <form method="POST" action="{{ route('admin.cms.homepage.update', 'ground') }}">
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
                               <hr class="">
                                <div class="mb-3">
                                    <label for="header_first" class="form-label">Header</label>
                                    <input type="text" class="form-control" id="header_first" name="header_first"
                                        value="{{ $content->content['header_first'] ?? '' }}"
                                        placeholder="Enter text here" required>
                                    @error('header_first')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="para_first" class="form-label">
                                        Paragraph
                                    </label>
                                    <textarea class="form-control" id="para_first" name="para_first" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para_first'] ?? '' }}</textarea>
                                    @error('para_first')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="read_more_first" class="form-label">
                                        Know More (CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="read_more_first" name="read_more_first"
                                        value="{{ $content->content['read_more_first'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="feature_img_first" class="form-label">
                                        Photos JPEG./ WebP.
                                        @if (!empty($content->content['feature_img_first']))
                                                <a href="{{ asset('storage/' . $content->content['feature_img_first']) }}"
                                                    target="_blank">View</a>
                                        @endif
                                        
                                    </label>
                                        <select id="feature_img_first" name="feature_img_first" class="form-select">
                                            <option value="">-- Select from the data base --</option>
                                            @foreach($files as $file)
                                                <option value="{{ $file['path'] }}">{{ $file['name'] }}</option>
                                            @endforeach
                                        </select>
                                </div>

                                <hr class="">
                                <div class="mb-3">
                                    <label for="header_second" class="form-label">Header</label>
                                    <input type="text" class="form-control" id="header_second" name="header_second"
                                        value="{{ $content->content['header_second'] ?? '' }}"
                                        placeholder="Enter text here" required>
                                    @error('header_second')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="para_second" class="form-label">
                                        Paragraph
                                    </label>
                                    <textarea class="form-control" id="para_second" name="para_second" rows="2"
                                        placeholder="Enter text here" required>{{ $content->content['para_second'] ?? '' }}</textarea>
                                    @error('para_second')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="read_more_second" class="form-label">
                                        Know More (CTA)
                                    </label>
                                        <input type="url" class="form-control char-count" id="read_more_second" name="read_more_second"
                                        value="{{ $content->content['read_more_second'] ?? '' }}"
                                        placeholder="Page URL/" required>
                                </div>

                                <div class="mb-3">
                                    <label for="feature_img_second" class="form-label">
                                        Photos JPEG./ WebP.
                                        @if (!empty($content->content['feature_img_second']))
                                                <a href="{{ asset('storage/' . $content->content['feature_img_second']) }}"
                                                    target="_blank">View</a>
                                        @endif
                                        
                                    </label>
                                        <select id="feature_img_second" name="feature_img_second" class="form-select">
                                            <option value="">-- Select from the data base --</option>
                                            @foreach($files as $file)
                                                <option value="{{ $file['path'] }}">{{ $file['name'] }}</option>
                                            @endforeach
                                        </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

        <script>
            document.querySelectorAll('.content').forEach((element) => {
                ClassicEditor
                    .create(element)
                    .then(editor => {
                        console.log('CKEditor initialized on:', element);
                    })
                    .catch(error => {
                        console.error('CKEditor error:', error);
                    });
            });
        </script>
</x-app-layout>
