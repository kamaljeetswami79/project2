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
                                     <h6 class="font-weight-semibold text-lg mb-0">Edit Selected Student</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ route('admin.update-selected-student', $student->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label for="name" class="form-label">Student Name</label>
                                        <input type="text" name="name" id="name" class="form-control" value="{{ $student->name }}" placeholder="Enter name" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="fathers_name" class="form-label">Father's Name</label>
                                        <input type="text" name="fathers_name" id="fathers_name" class="form-control" value="{{ $student->fathers_name }}" placeholder="Enter father's name">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="location_name" class="form-label">Location</label>
                                        <input type="text" name="location_name" id="location_name" class="form-control" value="{{ $student->location_name }}" placeholder="Enter location">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="selected_for" class="form-label">Selected For</label>
                                        <input type="text" name="selected_for" id="selected_for" class="form-control" value="{{ $student->selected_for }}" placeholder="e.g. Indian Army">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="image" class="form-label">Upload Image (Optional)</label>
                                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                        @if($student->image)
                                            <img src="{{ asset($student->image) }}" alt="Student Image" class="mt-2" style="height: 50px; border-radius: 5px;">
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                        <a href="{{ route('admin.selected-student') }}" class="btn btn-secondary mt-3">Back</a>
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
