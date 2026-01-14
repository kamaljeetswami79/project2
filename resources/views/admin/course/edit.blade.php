<style>
    .cke_notification.cke_notification_warning {
        display: none !important;
    }
</style>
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
                                     <h6 class="font-weight-semibold text-lg mb-0">Edit Course</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ route('admin.update-course', $course->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="title" class="form-label">Course Title</label>
                                        <input type="text" name="title" id="title" class="form-control" value="{{ $course->title }}" placeholder="Enter course title" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="image" class="form-label">Course Image (Optional)</label>
                                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                        @if($course->image)
                                            <img src="{{ asset($course->image) }}" alt="Course Image" class="mt-2" style="height: 50px; border-radius: 5px;">
                                        @endif
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="description" class="form-label">Course Description</label>
                                        <textarea name="description" id="description" class="form-control ckeditor" rows="5">{{ $course->description }}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                        <a href="{{ route('admin.course') }}" class="btn btn-secondary mt-3">Back</a>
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
    @push('scripts')
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description');
    </script>
    @endpush
</x-app-layout>
