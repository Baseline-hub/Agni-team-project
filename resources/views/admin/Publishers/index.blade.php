@extends('admin.layouts.admin')
@include('admin.components.loader')

@section('title', 'Publishers')

@section('content')

    <div class="container-fluid py-4">

        <!-- Header Card -->
        <div class="card shadow border-0 mb-4 rounded-3 overflow-hidden">
            <div class="card-header py-3" style="background: #04beb3; color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold">
                        <i class="fa-solid fa-building me-2"></i>
                        Publishers
                    </h4>
                    <button type="button" class="btn btn-light shadow-sm px-3 py-2 fw-semibold" id="addPublisherBtn">
                        <i class="fa-solid fa-plus me-1"></i> Add New Publisher
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card shadow border-0 rounded-3 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="publishersTable" class="table table-hover align-middle mb-0 w-100">
                        <thead style="background: #1e293b; color: white;">
                            <tr>
                                <th class="py-3">Publisher Name</th>
                                <th class="text-center py-3" style="width: 25%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Publisher Modal -->
    <div class="modal fade" id="addPublisherModal" tabindex="-1" aria-labelledby="addPublisherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header" style="background: #04beb3; color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="addPublisherModalLabel">Add New Publisher</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addPublisherForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add_name" class="form-label fw-semibold">Publisher Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="add_name" name="name" required placeholder="Enter publisher name">
                            <div class="invalid-feedback">Please enter a valid publisher name.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn text-white" id="addSaveBtn"
                            style="background-color: #04beb3; border-color: #04beb3;">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Publisher Modal -->
    <div class="modal fade" id="editPublisherModal" tabindex="-1" aria-labelledby="editPublisherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header" style="background: #04beb3; color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editPublisherModalLabel">Edit Publisher</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editPublisherForm" method="POST">
                    @csrf
                    <input type="hidden" name="id" id="edit_publisher_id">
                    <input type="hidden" name="_method" value="PUT">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label fw-semibold">Publisher Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name" name="name" required placeholder="Enter publisher name">
                            <div class="invalid-feedback">Please enter a valid publisher name.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn text-white" id="editSaveBtn"
                            style="background-color: #04beb3; border-color: #04beb3;">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {

            showLoader();

            let table = $('#publishersTable').DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('admin.publishers.data') }}",
                    dataSrc: "data",
                    error: function () {
                        hideLoader();
                        Swal.fire('Error', 'Failed to load publishers', 'error');
                    }
                },
                columns: [
                    { data: 'name', className: 'align-middle' },
                    { data: 'actions', orderable: false, searchable: false, className: 'text-center align-middle' }
                ],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search publishers...",
                    lengthMenu: "Show _MENU_ entries",
                    zeroRecords: "No publishers found",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "No entries",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                },
                drawCallback: function () {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                    $('.editBtn').addClass('btn btn-sm btn-outline-primary me-2 px-3 py-1');
                    $('.deleteBtn').addClass('btn btn-sm btn-outline-danger px-3 py-1');
                },
                initComplete: function () {
                    hideLoader();
                }
            });

            // Add Publisher
            $('#addPublisherBtn').on('click', function () {
                $('#addPublisherForm')[0].reset();
                $('#add_name').removeClass('is-invalid');
                $('#addPublisherModal').modal('show');
            });

            $('#addPublisherForm').on('submit', function (e) {
                e.preventDefault();

                const nameInput = $('#add_name');
                const name = nameInput.val().trim();

                if (!name) {
                    nameInput.addClass('is-invalid');
                    return;
                }
                nameInput.removeClass('is-invalid');

                showLoader();
                const $btn = $('#addSaveBtn');
                const originalText = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...').prop('disabled', true);

                $.post("{{ route('admin.publishers.store') }}", {
                    name: name,
                    _token: '{{ csrf_token() }}'
                })
                .done(function (response) {
                    if (response.success) {
                        $('#addPublisherModal').modal('hide');
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Publisher created successfully',
                            timer: 1600,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Warning', response.message || 'Something went wrong', 'warning');
                    }
                })
                .fail(function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMsg = 'Please correct the form errors';
                        if (errors.name) {
                            nameInput.addClass('is-invalid')
                                .siblings('.invalid-feedback')
                                .text(errors.name[0]);
                            if (errors.name[0].toLowerCase().includes('already been taken')) {
                                errorMsg = 'The publisher name already exists. Please choose a different name.';
                            }
                        }
                        Swal.fire({ icon: 'warning', title: 'Cannot Add Publisher', text: errorMsg });
                    } else {
                        Swal.fire('Error', 'Server error: ' + xhr.status, 'error');
                    }
                })
                .always(function () {
                    hideLoader();
                    $btn.html(originalText).prop('disabled', false);
                });
            });

            // Edit Publisher
            $(document).on('click', '.editBtn', function () {
                const id = $(this).data('id');
                const name = $(this).data('name');

                $('#editPublisherForm')[0].reset();
                $('#edit_publisher_id').val(id);
                $('#edit_name').val(name).removeClass('is-invalid');
                $('#editPublisherModal').modal('show');
            });

            $('#editPublisherForm').on('submit', function (e) {
                e.preventDefault();

                const id = $('#edit_publisher_id').val();
                const nameInput = $('#edit_name');
                const name = nameInput.val().trim();

                if (!name) {
                    nameInput.addClass('is-invalid');
                    return;
                }
                nameInput.removeClass('is-invalid');

                showLoader();
                const $btn = $('#editSaveBtn');
                const originalText = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Updating...').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.publishers.update', ':id') }}".replace(':id', id),
                    type: 'POST',
                    data: {
                        name: name,
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT'
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            $('#editPublisherModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Publisher updated successfully',
                                timer: 1600,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire('Warning', response.message || 'Something went wrong', 'warning');
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            let errorMsg = 'Please correct the form errors';
                            if (errors.name) {
                                nameInput.addClass('is-invalid')
                                    .siblings('.invalid-feedback')
                                    .text(errors.name[0]);
                                if (errors.name[0].toLowerCase().includes('already been taken')) {
                                    errorMsg = 'The publisher name already exists. Please choose a different name.';
                                }
                            }
                            Swal.fire({ icon: 'warning', title: 'Cannot Update Publisher', text: errorMsg });
                        } else {
                            Swal.fire('Error', 'Server error: ' + xhr.status, 'error');
                        }
                    },
                    complete: function () {
                        hideLoader();
                        $btn.html(originalText).prop('disabled', false);
                    }
                });
            });

            // Delete Publisher
            $(document).on('click', '.deleteBtn', function () {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoader();
                        $.ajax({
                            url: "{{ route('admin.publishers.destroy', ':id') }}".replace(':id', id),
                            type: 'DELETE',
                            data: { _token: "{{ csrf_token() }}" },
                            success: function (response) {
                                if (response.success) {
                                    table.ajax.reload(null, false);
                                    Swal.fire('Deleted!', response.message || 'Publisher deleted successfully', 'success');
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'Failed to delete publisher.', 'error');
                            },
                            complete: function () {
                                hideLoader();
                            }
                        });
                    }
                });
            });

        });
    </script>

@endsection