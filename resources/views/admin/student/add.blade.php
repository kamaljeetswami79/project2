<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div>
                                <h6 class="font-weight-semibold text-lg mb-0">{{ isset($check) ? 'Edit Student' : 'Add Student' }}</h6>
                                <p class="text-sm">{{ isset($check) ? 'Update student details' : 'Create new student' }}</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.store-student') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($check))
                                    <input type="hidden" name="id" value="{{ $check->id }}">
                                @endif
                                
                                <div class="row">
                                    <h6 class="text-primary mb-3 text-uppercase">Personal Information</h6>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Student Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" id="name" value="{{ $check->name ?? old('name') }}" required>
                                        @error('name') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="course_id" class="form-label">Applied Course <span class="text-danger">*</span></label>
                                        <select name="course_id" id="course_id" class="form-control" required>
                                            <option value="">Select Course</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" {{ (isset($check) && $check->course_id == $course->id) ? 'selected' : '' }}>{{ $course->title }}</option>
                                            @endforeach
                                        </select>
                                        @error('course_id') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="mobile" id="mobile" value="{{ $check->mobile ?? old('mobile') }}" required>
                                        @error('mobile') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                     <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="email" id="email" value="{{ $check->email ?? old('email') }}">
                                        @error('email') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="dob" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" name="dob" id="dob" value="{{ $check->dob ?? old('dob') }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="adhar_number" class="form-label">Adhar Card Number</label>
                                        <input type="text" class="form-control" name="adhar_number" id="adhar_number" value="{{ $check->adhar_number ?? old('adhar_number') }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="father_name" class="form-label">Father's Name</label>
                                        <input type="text" class="form-control" name="father_name" id="father_name" value="{{ $check->father_name ?? old('father_name') }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="mother_name" class="form-label">Mother's Name</label>
                                        <input type="text" class="form-control" name="mother_name" id="mother_name" value="{{ $check->mother_name ?? old('mother_name') }}">
                                    </div>
                                    
                                     <div class="col-md-12 mb-3">
                                        <label for="address" class="form-label">Home Address</label>
                                        <textarea class="form-control" name="address" id="address" rows="3">{{ $check->address ?? old('address') }}</textarea>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="image" class="form-label">Student Image</label>
                                        <input type="file" class="form-control" name="image" id="image" accept="image/*">
                                        @if(isset($check) && $check->image)
                                            <div class="mt-2">
                                                <img src="{{ asset($check->image) }}" alt="Student Image" style="height: 100px; border-radius: 5px;">
                                            </div>
                                        @endif
                                        @error('image') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                    </div>

                                </div>

                                <div class="text-end mt-3">
                                    <a href="{{ route('admin.student') }}" class="btn btn-white">Cancel</a>
                                    <button type="submit" class="btn btn-dark">Save Student</button>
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
