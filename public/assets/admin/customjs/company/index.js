/**
 * ---------------------------------------------------------
 * Company Master Management Script
 * File: assets/admin/customjs/company/index.js
 * ---------------------------------------------------------
 */

$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // DataTable Initialization
    if ($('#companyTable').length) {
        $('#companyTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: getCompanyUrl,
                type: 'GET',
            },
            columns: [
                { data: "full_name", searchable: true },
                { data: "email", searchable: true },
                { data: "phone", searchable: true, render: data => data ? data : '-' },
                {
                    data: "status",
                    searchable: false,
                    render: function (data) {
                        return data === "active"
                            ? '<span class="badge bg-label-success">Active</span>'
                            : '<span class="badge bg-label-danger">Inactive</span>';
                    }
                },
                {
                    data: "id",
                    searchable: false,
                    orderable: false,
                    render: function (data, type, row) {
                        const viewBtn = `
                            <a href="${switchCompanyUrl.replace(':id', data)}"
                                class="btn btn-sm btn-info me-1" title="View this company's data">
                                View Data
                            </a>
                        `;

                        const statusBtn = `
                            <button class="btn btn-sm ${row.status === 'inactive' ? 'btn-success' : 'btn-secondary'} change-company-status me-1"
                                data-id="${data}"
                                data-status="${row.status}">
                                ${row.status === 'inactive' ? 'Activate' : 'Deactivate'}
                            </button>
                        `;

                        const editBtn = `
                            <a href="${editCompanyUrl.replace(':id', data)}"
                                class="btn btn-sm btn-warning me-1">
                                Edit
                            </a>
                        `;

                        const deleteBtn = `
                            <button class="btn btn-sm btn-danger delete-company"
                                data-id="${data}">
                                Delete
                            </button>
                        `;

                        return `${viewBtn}${statusBtn}${editBtn}${deleteBtn}`;
                    }
                }
            ]
        });
    }

    // Create Company Form
    if ($('#companyForm').length) {
        $("#companyForm").validate({
            rules: {
                full_name: { required: true, minlength: 2, maxlength: 100 },
                email: { required: true, email: true },
                phone: { required: false, digits: true, minlength: 10, maxlength: 15 },
                password: { required: true, minlength: 6 }
            },
            messages: {
                full_name: { required: "Company name is required", minlength: "Minimum 2 characters required" },
                email: { required: "Login email is required", email: "Enter a valid email address" },
                phone: { digits: "Only numeric values allowed", minlength: "Minimum 10 digits", maxlength: "Maximum 15 digits" },
                password: { required: "Password is required", minlength: "Minimum 6 characters required" }
            },
            errorElement: 'small',
            errorClass: 'text-danger',
            submitHandler: function (form) {
                $.ajax({
                    url: $(form).attr('action'),
                    type: "POST",
                    data: $(form).serialize(),
                    beforeSend: function () {
                        $("button[type=submit]").prop('disabled', true);
                    },
                    success: function (response) {
                        toastr.success(response.message || "Company created successfully!");
                        form.reset();
                        setTimeout(function () {
                            window.location.href = indexCompanyUrl;
                        }, 1200);
                    },
                    error: function (xhr) {
                        $("button[type=submit]").prop('disabled', false);
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function (key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error("Something went wrong! Please try again.");
                        }
                    }
                });
                return false;
            }
        });
    }

    // Edit Company Form
    $('#editCompanyForm').on('submit', function (e) {
        e.preventDefault();
        $('.error-text').text('');

        const fullName = $('input[name="full_name"]').val().trim();
        const email = $('input[name="email"]').val().trim();
        const phone = $('input[name="phone"]').val().trim();
        const password = $('input[name="password"]').val().trim();

        let isValid = true;
        if (fullName === '' || fullName.length < 2) {
            $('.full_name_error').text('Company name must be at least 2 characters.');
            isValid = false;
        }
        if (email === '') {
            $('.email_error').text('Login email is required.');
            isValid = false;
        }
        if (phone !== '' && (!/^[0-9]+$/.test(phone) || phone.length < 10 || phone.length > 15)) {
            $('.phone_error').text('Phone must be 10 to 15 digits.');
            isValid = false;
        }
        if (password !== '' && password.length < 6) {
            $('.password_error').text('Password must be at least 6 characters.');
            isValid = false;
        }

        if (!isValid) return;

        const form = this;
        $.ajax({
            url: $(form).attr('action'),
            type: "POST",
            data: $(form).serialize(),
            beforeSend: function () {
                $("button[type=submit]").prop('disabled', true);
            },
            success: function (response) {
                toastr.success(response.message || "Company updated successfully!");
                setTimeout(function () {
                    window.location.href = indexCompanyUrl;
                }, 1200);
            },
            error: function (xhr) {
                $("button[type=submit]").prop('disabled', false);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    toastr.error("Something went wrong! Please try again.");
                }
            }
        });
    });

    // Change Company Status
    $(document).on('click', '.change-company-status', function () {
        const id = $(this).data('id');
        const currentStatus = $(this).data('status');
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

        Swal.fire({
            title: "Change Status?",
            text: `Set this company to ${newStatus}?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, update it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: changeCompanyStatusUrl.replace(':id', id),
                    type: "POST",
                    data: { status: newStatus },
                    success: function (response) {
                        toastr.success(response.message);
                        $('#companyTable').DataTable().ajax.reload(null, false);
                    },
                    error: function () {
                        toastr.error("Something went wrong. Please try again.");
                    }
                });
            }
        });
    });

    // Delete Company
    $(document).on('click', '.delete-company', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This company will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteCompanyUrl.replace(':id', id),
                    type: "DELETE",
                    success: function (response) {
                        toastr.success(response.message);
                        $('#companyTable').DataTable().ajax.reload(null, false);
                    },
                    error: function () {
                        toastr.error("Something went wrong. Please try again.");
                    }
                });
            }
        });
    });

});
