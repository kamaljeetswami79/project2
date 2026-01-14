<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                     <h6 class="font-weight-semibold text-lg mb-0">Edit Instructor</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ route('admin.update-instructor', $instructor->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label for="name" class="form-label">Instructor Name</label>
                                        <input type="text" name="name" id="name" class="form-control" value="{{ $instructor->name }}" placeholder="Enter name" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="designation" class="form-label">Designation</label>
                                        <input type="text" name="designation" id="designation" class="form-control" value="{{ $instructor->designation }}" placeholder="Enter designation">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="experience" class="form-label">Experience</label>
                                        <input type="text" name="experience" id="experience" class="form-control" value="{{ $instructor->experience }}" placeholder="e.g. 5+ Years">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="image" class="form-label">Upload Image (Optional)</label>
                                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                        @if($instructor->image)
                                            <img src="{{ asset($instructor->image) }}" alt="Instructor Image" class="mt-2" style="height: 50px; border-radius: 5px;">
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                        <a href="{{ route('admin.instructor') }}" class="btn btn-secondary mt-3">Back</a>
                                    </div>
                                </div>
                             </form>
                        </div>
                    </div>
                </div>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>
