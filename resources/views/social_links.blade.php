<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">

                    {{-- <div class="container"> --}}
                    <div class="row mt-3">
                        <div class="col">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <div class="container">
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Social Links</h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('admin.links.store') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf

                                            <!-- Name -->
                                            <div class="mb-3">
                                                <label for="insta" class="form-label">Instagram</label>
                                                <input type="url" class="form-control" id="insta" name="insta"
                                                    value="{{ $data->social_links['insta'] ?? '' }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="whtsp" class="form-label">Whatsapp</label>
                                                <input type="url" class="form-control" id="whtsp" name="whtsp"
                                                    value="{{ $data->social_links['whtsp'] ?? '' }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="tele" class="form-label">Telegram</label>
                                                <input type="url" class="form-control" id="tele" name="tele"
                                                    value="{{ $data->social_links['tele'] ?? '' }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="ytube" class="form-label">Youtube</label>
                                                <input type="url" class="form-control" id="ytube" name="ytube"
                                                    value="{{ $data->social_links['ytube'] ?? '' }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="twitter" class="form-label">Twitter</label>
                                                <input type="url" class="form-control" id="twitter" name="twitter"
                                                    value="{{ $data->social_links['twitter'] ?? '' }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="linkedin" class="form-label">Linkedin</label>
                                                <input type="url" class="form-control" id="linkedin"
                                                    name="linkedin" value="{{ $data->social_links['linkedin'] ?? '' }}"
                                                    required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="fb" class="form-label">Facebook</label>
                                                <input type="url" class="form-control" id="fb" name="fb"
                                                    value="{{ $data->social_links['fb'] ?? '' }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="maps" class="form-label">Map Location</label>
                                                <input type="text" class="form-control" id="map" name="map"
                                                    value="{{ $data->social_links['map'] ?? '' }}" required>
                                            </div>


                                            <!-- Submit Button -->
                                            <button type="submit" class="btn btn-primary">
                                                Save Settings
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- </div> --}}

                </div>
    </main>

</x-app-layout>
