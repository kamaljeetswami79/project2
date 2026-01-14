<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid py-4 px-5">

        <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">

                            <div class="row">
                                <div class="form-group">
                                <div class="card-body">
                                <form action="{{ route('') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                        @isset($check)
                                        <input type="hidden" class='id' name='id' value='{{ $check->id }}' class='form-control'>
                                        @endisset
                                        <div class="row">
                                            {{-- Insert the form code here --}}
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <button type="submit" class="btn btn-primary mt-3">Submit</button>

                                                <a href="{{ route('') }}" class="btn btn-primary mt-3">Back</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <x-app.footer />
        </div>
    </main>

</x-app-layout>
