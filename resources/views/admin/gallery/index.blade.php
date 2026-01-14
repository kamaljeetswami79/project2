<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container py-4 px-5">
            <div class="row">
                <div class="col-12">
                     <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Gallery List</h6>
                                    <p class="text-sm">Manage photos and videos</p>
                                </div>
                                <div class="ms-auto d-flex">
                                    <a href="{{ route('admin.add-gallery') }}" class="btn btn-sm btn-dark btn-icon d-flex align-items-center me-2">
                                        <span class="btn-inner--icon"><i class="fa fa-plus"></i></span>
                                        <span class="btn-inner--text ms-2">Add Gallery</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="table-responsive p-3">
                                <table class="table align-items-center mb-0">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">#</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Type</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Preview</th>
                                            <th class="text-center text-secondary text-xs font-weight-semibold opacity-7">Status</th>
                                            <th class="text-center text-secondary text-xs font-weight-semibold opacity-7">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0">{{ ucfirst($item->type) }}</p>
                                            </td>
                                            <td>
                                                @if($item->type == 'photo')
                                                    <img src="{{ asset($item->file) }}" alt="img" style="height: 50px; width: 50px; object-fit:cover; border-radius:5px;">
                                                @else
                                                    <video src="{{ asset($item->file) }}" style="height: 50px; width: 50px; object-fit:cover; border-radius:5px;"></video>
                                                @endif
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <div class="form-check form-switch justify-content-center">
                                                    <input class="form-check-input status-switch" type="checkbox" role="switch"
                                                        data-id="{{ $item->id }}" {{ $item->status ? 'checked' : '' }}
                                                        onchange="toggleGalleryStatus(this, {{ $item->id }})">
                                                </div>
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="javascript:;" class="text-secondary font-weight-bold text-xs"
                                                    onclick="deleteItem('gallery', {{ $item->id }})">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-app.footer />
        </div>
    </main>
    @push('scripts')
    <script>
        function toggleGalleryStatus(element, id) {
            const status = element.checked ? 1 : 0;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch('{{ route("admin.gallery.status") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'id=' + id + '&status=' + status + '&_token=' + token
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.message || 'Status updated');
                    }
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(data.message || 'Error updating status');
                    }
                    element.checked = !element.checked; // Revert on failure
                }
            })
            .catch(error => {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Error updating status');
                }
                element.checked = !element.checked; // Revert on error
            });
        }

        function deleteItem(model, id) {
             if(confirm('Are you sure you want to delete this item?')) {
                 jQuery.ajax({
                    url: '/delete/' + model + '/' + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                         if (typeof toastr !== 'undefined') toastr.success('Item deleted successfully'); 
                         location.reload();
                    },
                    error: function(err) {
                        if (typeof toastr !== 'undefined') toastr.error('Error deleting item');
                    }
                });
             }
        }
    </script>
    @endpush
</x-app-layout>
