<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">
            
        <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Reviews list</h6>
                                    <p class="text-sm">See information about all reviews</p>
                                </div>
                                <div class="ms-auto d-flex">
                                    <!-- <button type="button" class="btn btn-sm btn-white me-2">
                                        View all
                                    </button> -->
                                    <a href="{{ route('admin.add-review') }}"
                                        class="btn btn-sm btn-dark btn-icon d-flex align-items-center me-2">
                                        <span class="btn-inner--icon">
                                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="currentColor" class="d-block me-2">
                                                <path
                                                    d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z" />
                                            </svg>
                                        </span>
                                        <span class="btn-inner--text">Add Review</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="table-responsive p-3">
                                <table class="table align-items-center mb-0" id='ajaxTable'>
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">#
                                            </th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">
                                                Name</th>
                                            <th
                                                class="text-center text-secondary text-xs font-weight-semibold opacity-7">
                                                Location</th>
                                            <th
                                                class="text-center text-secondary text-xs font-weight-semibold opacity-7">
                                                Review</th>
                                            <th
                                                class="text-center text-secondary text-xs font-weight-semibold opacity-7">
                                                Created at</th>
                                            <th
                                                class="text-center text-secondary text-xs font-weight-semibold opacity-7">
                                                Status</th>
                                            <th
                                                class="text-center text-secondary text-xs font-weight-semibold opacity-7">
                                                Action</th>
                                            <th class="text-secondary opacity-7"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be inserted by ajax -->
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

    <script>
        $(document).ready(function() {
            $('#ajaxTable').DataTable({
                "scrollY": "400px",
                "scrollCollapse": true,
                "fixedHeader": true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.reviews') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                    { data: 'name', name: 'name' },
                    { data: 'location', name: 'location' },
                    { data: 'review', name: 'review' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                // Optional: Dom layout adjust karo (buttons, filters etc.)
                // dom: '<"top"f>rt<"bottom"lip><"clear">'
            });


            $(document).on('change', '.status-switch', function () {
                const $this = $(this);
                const id = $this.data('id');
                const status = $this.is(':checked') ? 1 : 0;
                const label = status === 1 ? 'Active' : 'Inactive';

                $.ajax({
                    url: '{{ route('admin.review.status') }}', // Replace with actual route
                    method: 'POST',
                    data: {
                        id: id,
                        status: status,
                    }, 
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.status) {
                            $this.next('label').text(response.new_status == 1 ? 'Active' : 'Inactive');
                            toastr.success('Blog status updated successfully!', 'Success', {
                                positionClass: 'toast-bottom-right',
                                timeOut: 2000 // Close after 3 seconds
                            });
                        } else {
                            toastr.error(response.message, 'Error', {
                                positionClass: 'toast-bottom-right',
                                timeOut: 2000
                            });
                        }
                    },
                    error: function () {
                        toastr.error('Failed to update status', 'Error', {
                            positionClass: 'toast-bottom-right',
                            timeOut: 2000
                        });
                        // Optional: revert checkbox state on error
                        $this.prop('checked', !status);
                        $this.next('label').text(!status ? 'Active' : 'Inactive');
                    }
                });
            });
        });


    </script>

</x-app-layout>