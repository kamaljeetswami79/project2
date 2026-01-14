<x-app-layout>
    <style>
        .color-option {
            cursor: pointer;
            position: relative;
        }

        .color-option input {
            display: none;
        }

        .color-option .box {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            display: inline-block;
            border: 2px solid transparent;
            transition: 0.2s;
        }

        .color-option input:checked+.box {
            border: 2px solid #000;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }
    </style>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="row mt-3">
                        <div class="col">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @elseif(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif
                            <div class="container">
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Section Second</h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('admin.section-2.store') }}" method="POST">
                                            @csrf

                                            <div class="mb-3">
                                                <label for="header">Header</label>

                                                <input id="header" class="form-control" type="text" name="header"
                                                    placeholder="Header"
                                                    value="{{ old('header') ? old('header') : $data->header }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="sub_header_1">Sub Header - Line 1</label>

                                                <input id="sub_header_1" class="form-control" type="text"
                                                    name="sub_header_1" placeholder="Sub Header 1"
                                                    value="{{ old('sub_header_1') ? old('sub_header_1') : $data->sub_header_1 }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="sub_header_2">Sub Header - Line 2</label>

                                                <input id="sub_header_2" class="form-control" type="text"
                                                    name="sub_header_2" placeholder="Sub Header 2"
                                                    value="{{ old('sub_header_2') ? old('sub_header_2') : $data->sub_header_2 }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="cta_1">CTA-1</label>

                                                <input id="cta_1" class="form-control" type="url" name="cta_1"
                                                    placeholder="Enter URL"
                                                    value="{{ old('cta_1') ? old('cta_1') : $data->cta_1 }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="cta_2">CTA-2</label>

                                                <input id="cta_2" class="form-control" type="url" name="cta_2"
                                                    placeholder="Enter URL"
                                                    value="{{ old('cta_2') ? old('cta_2') : $data->cta_2 }}">
                                            </div>

                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</x-app-layout>
