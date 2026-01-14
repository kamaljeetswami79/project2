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
                        </ul>
                        @if (request()->routeIs('admin.cms.homepage.who-we-are'))
                            <form method="POST" action="{{ route('admin.cms.homepage.update', 'who-we-are') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="feature_title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="feature_title" name="feature_title"
                                        value="{{ $content->content['feature_title'] ?? '' }}"
                                        placeholder="e.g. Professional Drivers" required>
                                </div>

                                <div class="mb-3">
                                    <label for="feature_icon" class="form-label">Icon
                                        @if (!empty($content->content['feature_icon']))
                                            @foreach($content->content['feature_icon'] as $image)
                                                <a href="{{ asset('storage/' . $image) }}"
                                                    target="_blank">| Banner{{ $loop->iteration }}</a>
                                            @endforeach
                                            {{-- <a href="{{ asset('storage/' . $content->content['feature_icon']) }}"
                                                target="_blank">View</a> --}}
                                        @endif
                                    </label>
                                    <input type="file" class="form-control" id="feature_icon" name="feature_icon[]"
                                        accept="image/*" placeholder="Upload icon image" multiple>
                                </div>
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        @elseif(request()->routeIs('admin.cms.homepage.what-we-do'))
                            <form method="POST" action="{{ route('admin.cms.homepage.update', 'what-we-do') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="seo_title" class="form-label">SEO Title</label>
                                    <input type="text" class="form-control" id="seo_title" name="seo_title"
                                        value="{{ $content->content['seo_title'] ?? '' }}"
                                        placeholder="e.g. Best Airport Booking Service" required>
                                    @error('seo_title')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="seo_description" class="form-label">SEO Description</label>
                                    <textarea class="form-control" id="seo_description" name="seo_description" rows="2"
                                        placeholder="e.g. Book your airport transfer with ease and comfort." required>{{ $content->content['seo_description'] ?? '' }}</textarea>
                                    @error('seo_description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="seo_keywords" class="form-label">SEO Keywords</label>
                                    <input type="text" class="form-control" id="seo_keywords" name="seo_keywords"
                                        value="{{ $content->content['seo_keywords'] ?? '' }}"
                                        placeholder="e.g. airport, booking, transfer, taxi" required>
                                    @error('seo_keywords')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>
