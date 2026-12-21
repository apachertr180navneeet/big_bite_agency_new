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
            <a href="{{ route('admin.company.create') }}" class="btn btn-primary">
                Add Company
            </a>
        </div>
    </div>

    <!-- Companies Table -->
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-body">

                    <div class="table-responsive text-nowrap">
                        <table class="table table-bordered" id="companyTable">
                            <thead>
                                <tr>
                                    <th>Company Name</th>
                                    <th>Login Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('script')
<script>
    const getCompanyUrl = "{{ route('admin.company.getall') }}";
    const createCompanyUrl = "{{ route('admin.company.create') }}";
    const editCompanyUrl = "{{ route('admin.company.edit', ':id') }}";
    const deleteCompanyUrl = "{{ route('admin.company.delete', ':id') }}";
    const changeCompanyStatusUrl = "{{ route('admin.company.status', ':id') }}";
    const switchCompanyUrl = "{{ route('admin.company.switch', ':id') }}";
</script>
<script src="{{ asset('assets/admin/customjs/company/index.js') }}"></script>
@endsection
