<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div>
                                <h6 class="font-weight-semibold text-lg mb-0">Add Fee Payment</h6>
                                <p class="text-sm">Record a new payment</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.store-fee') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="student_id" class="form-label">Select Student <span class="text-danger">*</span></label>
                                        <select name="student_id" id="student_id" class="form-control" required onchange="getStudentHistory(this.value)">
                                            <option value="">Select Student</option>
                                            @foreach($students as $student)
                                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->course->title ?? 'N/A' }})</option>
                                            @endforeach
                                        </select>
                                        @error('student_id') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="payment_date" id="payment_date" value="{{ date('Y-m-d') }}" required>
                                        @error('payment_date') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="amount" class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="amount" id="amount" min="1" step="0.01" required>
                                        @error('amount') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="remarks" class="form-label">Remarks</label>
                                        <textarea class="form-control" name="remarks" id="remarks" rows="1"></textarea>
                                    </div>
                                </div>

                                <div class="text-end mt-3">
                                    <a href="{{ route('admin.fee') }}" class="btn btn-white">Cancel</a>
                                    <button type="submit" name="submit" class="btn btn-dark">Submit</button>
                                    <button type="submit" name="print" value="1" class="btn btn-primary">Submit & Print</button>
                                </div>
                            </form>
                            
                            <!-- Fee History Section -->
                            <div id="feeHistorySection" style="display:none; margin-top: 30px;">
                                <h6 class="text-primary text-uppercase border-bottom pb-2">Student Fee History</h6>
                                <div id="feeHistoryContent"></div>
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
        // Simple search functionality for the dropdown if not using select2
        // For better UX, consider integrating Select2 later if validation permits.
        
        function getStudentHistory(studentId) {
            if (!studentId) {
                document.getElementById('feeHistorySection').style.display = 'none';
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch('{{ route("admin.get-student-fees") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'student_id=' + studentId + '&_token=' + token
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('feeHistoryContent').innerHTML = data.html;
                document.getElementById('feeHistorySection').style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching history:', error);
            });
        }
    </script>
    @endpush
</x-app-layout>
