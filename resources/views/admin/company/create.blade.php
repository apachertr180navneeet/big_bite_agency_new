@extends('admin.layouts.app')

@section('style')
@endsection

@section('content')

<div class="container-fluid flex-grow-1 container-p-y">

    <!-- Page Header -->
    <div class="row">
        <div class="col-md-6 text-start">
            <h5 class="py-2 mb-2">
                <span class="text-primary fw-light">Company Master</span>
            </h5>
        </div>

        <div class="col-md-6 text-end">
            <a href="{{ route('admin.company.index') }}" class="btn btn-primary">
                Back
            </a>
        </div>
    </div>

    <!-- Create Company Form -->
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="card-title">
                            <span class="text-primary fw-bold">Add Company &amp; Login User</span>
                        </h5>
                        <hr>
                    </div>

                    <form id="companyForm" action="{{ route('admin.company.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" placeholder="Enter Company Name" value="{{ old('full_name') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Login Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Login Email" value="{{ old('email') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" placeholder="Enter Phone Number" value="{{ old('phone') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Login Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Enter Password (min 6 chars)">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Create Company</button>
                            <a href="{{ route('admin.company.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('script')
<script>
    const indexCompanyUrl = "{{ route('admin.company.index') }}";
</script>
<script src="{{ asset('assets/admin/customjs/company/index.js') }}"></script>
@endsection
