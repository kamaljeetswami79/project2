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
                                     <h6 class="font-weight-semibold text-lg mb-0">Edit Slider</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ route('admin.update-slider', $slider->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="sub_title" class="form-label">Sub Title</label>
                                        <input type="text" name="sub_title" id="sub_title" class="form-control" value="{{ $slider->sub_title }}" placeholder="Enter sub title">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" value="{{ $slider->title }}" placeholder="Enter title">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="image" class="form-label">Image</label>
                                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                        @if($slider->image)
                                            <img src="{{ asset($slider->image) }}" alt="Slider Image" class="mt-2" style="height: 50px; border-radius: 5px;">
                                        @endif
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter description">{{ $slider->description }}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                        <a href="{{ route('admin.slider') }}" class="btn btn-secondary mt-3">Back</a>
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
