<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">

                    <div class="container">
                        <div class="card">
                            <div class="card-header">
                                <h3>Company Details</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.settings.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <!-- Name -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ $data->name ?? '' }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="number" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" id="number" name="number"
                                            value="{{ $data->phone_number ?? '' }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="number" class="form-label">Email</label>
                                        <input type="text" class="form-control" id="email" name="email"
                                            value="{{ $data->email ?? '' }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="number" class="form-label">Location</label>
                                        <input type="text" class="form-control" id="location" name="location"
                                            value="{{ $data->location ?? '' }}" required>
                                    </div>

                                    <!-- Header Logo -->
                                    {{-- <div class="mb-3">
                                        <label for="header_logo" class="form-label">Header Logo</label>
                                        <input type="file" class="form-control" id="header_logo" name="header_logo"
                                            accept="image/*">
                                    </div> --}}

                                    <!-- Footer Logo -->
                                    {{-- <div class="mb-3">
                                        <label for="footer_logo" class="form-label">Footer Logo</label>
                                        <input type="file" class="form-control" id="footer_logo" name="footer_logo"
                                            accept="image/*">
                                    </div> --}}

                                    <!-- Favicon -->
                                    {{-- <div class="mb-3">
                                        <label for="favicon" class="form-label">Favicon</label>
                                        <input type="file" class="form-control" id="favicon" name="favicon"
                                            accept="image/*">
                                    </div> --}}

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

            <div class="row">
                <div class="col-12">

                    <div class="container">
                        <div class="card">
                            <div class="card-header">
                                <h3>Security</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.security.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <!-- Name -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ $admin->name ?? '' }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror"
                                            id="email" name="email" value="{{ $admin->email ?? '' }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="pwd" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="pwd"
                                            placeholder='New Password' name="pwd">
                                    </div>

                                    <div class="mb-3">
                                        <label for="cnf_pwd" class="form-label">Confirm New Password</label>
                                        <input type="password"
                                            class="form-control @error('cnf_pwd') is-invalid @enderror" id="cnf_pwd"
                                            placeholder='Confirm New Password' name="cnf_pwd">
                                        @error('cnf_pwd')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
    </main>

</x-app-layout>
