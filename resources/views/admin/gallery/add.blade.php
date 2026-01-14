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
                                     <h6 class="font-weight-semibold text-lg mb-0">Add Gallery Item</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                             <form action="{{ route('admin.store-gallery') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="type" class="form-label">Type</label>
                                        <select name="type" id="type" class="form-control" required>
                                            <option value="">Select Type</option>
                                            <option value="photo">Photo</option>
                                            <option value="video">Video</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3" id="file-group" style="display:none;">
                                        <label for="file" class="form-label">Upload File</label>
                                        <input type="file" name="file" id="file" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mt-3">Submit</button>
                                        <a href="{{ route('admin.gallery') }}" class="btn btn-secondary mt-3">Back</a>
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
    <script>
        document.getElementById('type').addEventListener('change', function() {
            var type = this.value;
            var fileGroup = document.getElementById('file-group');
            var fileInput = document.getElementById('file');
            
            if(type) {
                fileGroup.style.display = 'block';
                if(type === 'photo') {
                    fileInput.accept = 'image/*';
                } else {
                    fileInput.accept = 'video/*';
                }
            } else {
                fileGroup.style.display = 'none';
            }
        });
    </script>
</x-app-layout>
