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
                                    <h6 class="font-weight-semibold text-lg mb-0">Fee Records</h6>
                                    <p class="text-sm">Manage student fees</p>
                                </div>
                                <div class="ms-auto d-flex">
                                    <a href="{{ route('admin.add-fee') }}" class="btn btn-sm btn-dark btn-icon d-flex align-items-center me-2">
                                        <span class="btn-inner--icon"><i class="fa fa-plus"></i></span>
                                        <span class="btn-inner--text ms-2">Add Fee</span>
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
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Student Name</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Amount</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Date</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Remarks</th>
                                            <th class="text-center text-secondary text-xs font-weight-semibold opacity-7">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0 fw-bold">{{ $item->student->name ?? 'Unknown' }}</p>
                                                <small class="text-xs text-muted">{{ $item->student->course->title ?? '' }}</small>
                                            </td>
                                            <td>
                                                <p class="text-sm font-weight-bold text-dark mb-0">₹{{ number_format($item->amount, 2) }}</p>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0">{{ \Carbon\Carbon::parse($item->payment_date)->format('d M, Y') }}</p>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0">{{ Str::limit($item->remarks, 50) }}</p>
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="{{ route('admin.print.fee', $item->id) }}" target="_blank" class="text-secondary font-weight-bold text-xs me-2">
                                                    Print
                                                </a>
                                                 <a href="javascript:;" class="text-danger font-weight-bold text-xs"
                                                    onclick="deleteFee({{ $item->id }})">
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
        function deleteFee(id) {
             if(confirm('Are you sure you want to delete this fee record?')) {
                 $.ajax({
                    url: '{{ route("admin.delete-fee") }}',
                    method: 'POST',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                         if(response.status) {
                             toastr.success(response.message);
                             setTimeout(() => location.reload(), 1000);
                         } else {
                             toastr.error(response.message);
                         }
                    },
                    error: function(err) {
                        toastr.error('Error deleting fee record');
                    }
                });
             }
        }
    </script>
    @endpush
</x-app-layout>
