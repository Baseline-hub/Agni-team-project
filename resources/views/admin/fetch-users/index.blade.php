@extends('admin.layouts.admin')
@include('admin.components.loader')

@section('title', 'All Users')

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        tr.shown td.dt-control i {
            color: #dc3545 !important;
        }

        tr.shown {
            background-color: #e9f7f5 !important;
        }

        .dt-control {
            cursor: pointer;
        }

        .child-detail {
            background: #f8f9fa;
            border-radius: 0 0 8px 8px;
        }

        .text-teal {
            color: #04beb3 !important;
        }

        .badge.bg-success {
            font-weight: 600;
            font-size: 0.95rem !important;
        }

        .badge.bg-warning.text-dark {
            font-weight: 600;
            font-size: 0.95rem !important;
            background-color: #ffca2c !important;
        }

        .badge.bg-danger {
            font-weight: 600;
            font-size: 0.95rem !important;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e9ecef;
            background-color: #f1f3f5;
        }

        .user-avatar-placeholder {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #6c757d;
            border: 2px solid #dee2e6;
        }

        .editUserBtn {
            transition: all 0.25s ease;
        }

        .editUserBtn:hover {
            background-color: #04beb3 !important;
            color: white !important;
            border-color: #04beb3 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(4, 190, 179, 0.25);
        }

        .editUserBtn:active {
            transform: translateY(0);
            box-shadow: none;
        }
    </style>
</head>

@section('content')

    <!-- Header / Title Card -->
    <div class="card shadow border-0 mb-4 rounded-3 overflow-hidden">
        <div class="card-header py-3" style="background: #04beb3; color: white;">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold">
                    <i class="fa-solid fa-users me-2"></i>
                    Fetch Users
                </h4>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header text-white border-0" style="background: #04beb3;">
                    <h5 class="modal-title fw-bold" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editUserForm">
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" name="id" id="edit_user_id">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <select class="form-select" id="edit_role" name="role">
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Password (optional)</label>
                                <input type="password" class="form-control" id="edit_password" name="password">
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="background:#04beb3;border:none;">
                                Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow border-0 rounded-3 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover align-middle mb-0 w-100">
                    <thead style="background: #04beb3; color: white;">
                        <tr>
                            <th class="control text-center py-3"></th>
                            <th class="py-3">ID</th>
                            <th class="py-3">Name</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Role</th>
                            <th class="py-3 text-center">Created At</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {

            showLoader();

            function formatChildRow(user) {
                const defaultAvatar = '{{ asset("images/default-user.png") }}';

                const avatarSrc = user.profile_picture && user.profile_picture.trim() !== ''
                    ? user.profile_picture
                    : defaultAvatar;

                const avatarHtml = `
                <img src="${avatarSrc}"
                     class="rounded shadow"
                     alt="${user.name || 'User'}"
                     style="width:80px; height:80px; object-fit:cover; border:4px solid #04beb3;"
                     onerror="this.src='${defaultAvatar}'; this.style.borderColor='#6c757d';">`;

                return `
            <div class="child-detail p-4 bg-light border-top">
                <div class="row g-4">

                    <!-- Address Information -->
                    <div class="col-md-8">
                        <h5 class="fw-bold text-teal mb-3">
                            <i class="fa-solid fa-location-dot me-2"></i>
                            Address Information
                        </h5>
                        <div class="p-4 bg-white rounded shadow-sm border">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-house me-2 text-muted mt-1"></i>
                                        <div>
                                            <small class="text-muted">House / Street</small><br>
                                            <strong>${user.house_street || '—'}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-map-marker-alt me-2 text-muted mt-1"></i>
                                        <div>
                                            <small class="text-muted">Landmark</small><br>
                                            <strong>${user.landmark || '—'}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-city me-2 text-muted mt-1"></i>
                                        <div>
                                            <small class="text-muted">City</small><br>
                                            <strong>${user.city || '—'}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-map me-2 text-muted mt-1"></i>
                                        <div>
                                            <small class="text-muted">State</small><br>
                                            <strong>${user.state || '—'}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-hashtag me-2 text-muted mt-1"></i>
                                        <div>
                                            <small class="text-muted">ZIP Code</small><br>
                                            <strong>${user.zip_code || '—'}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-globe me-2 text-muted mt-1"></i>
                                        <div>
                                            <small class="text-muted">Country</small><br>
                                            <strong>${user.country || 'India'}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            ${user.full_address ? `
                            <div class="mt-4 pt-3 border-top">
                                <small class="text-muted d-block mb-1">Full Address</small>
                                <div class="bg-light p-3 rounded">
                                    ${user.full_address}
                                </div>
                            </div>` : ''}
                        </div>
                    </div>

                    <!-- Right column - User Info & Actions -->
                    <div class="col-md-4 d-flex flex-column gap-4">

                        <!-- User Info -->
                        <div>
                            <h5 class="fw-bold text-teal mb-3">
                                <i class="fa-solid fa-user-circle me-2"></i>
                                User Info
                            </h5>
                            <div class="text-center p-4 bg-white rounded border shadow-sm" 
                                 style="border: 2px solid #04beb3; border-radius: 12px;">
                                <div class="d-flex align-items-center gap-4 justify-content-start">
                                    <!-- Avatar -->
                                    ${avatarHtml}
                                    <!-- Name + Email -->
                                    <div class="text-start">
                                        <h5 class="fw-bold mb-1">${user.name || 'Unnamed User'}</h5>
                                        <div class="text-muted small">${user.email}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div>
                            <h5 class="fw-bold text-teal mb-3">
                                <i class="fa-solid fa-wrench me-2"></i>
                                Actions
                            </h5>
                            <div class="p-4 bg-white rounded border shadow-sm" 
                                 style="border: 2px solid #343a40; border-radius: 12px;">
                                <div class="d-flex flex-wrap justify-content-start gap-3">
                                    <button class="editUserBtn btn btn-sm px-4 py-2"
                                        style="color:#04beb3; border:1px solid #04beb3; background:transparent; min-width: 120px;"
                                        data-id="${user.id}"
                                        data-user='${JSON.stringify(user)}'>
                                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                    </button>

                                    <button class="deleteUserBtn btn btn-sm btn-outline-danger px-4 py-2" 
                                            style="min-width: 120px;">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            `;
            }

            // Initialize DataTable
            let table = $('#usersTable').DataTable({
                processing: true,
                serverSide: false,
                responsive: true,
                ajax: {
                    url: "{{ route('admin.users.fetch') }}",
                    dataSrc: "users",
                    error: function (xhr) {
                        hideLoader();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to load users. Please try again.',
                        });
                    }
                },
                columns: [
                    {
                        className: 'dt-control text-center align-middle',
                        orderable: false,
                        data: null,
                        defaultContent: '<i class="fa-solid fa-plus text-primary fa-lg"></i>'
                    },
                    {
                        data: 'profile_picture',
                        className: 'text-center align-middle',
                        width: '60px',
                        render: function (data, type, row) {
                            const defaultAvatar = '{{ asset("images/default-user.png") }}';
                            if (data && data.trim() !== '') {
                                return `
                                <img src="${data}" 
                                     class="rounded user-avatar" 
                                     alt="${row.name || 'User'}'s avatar"
                                     style="width:44px; height:44px; object-fit:cover; border-radius:50%; border:2px solid #e9ecef;"
                                     onerror="this.src='${defaultAvatar}';">
                            `;
                            }
                            return `
                            <div class="d-flex align-items-center justify-content-center bg-light rounded-circle" 
                                 style="width:44px; height:44px; border:2px solid #dee2e6;">
                                <i class="fas fa-user text-muted"></i>
                            </div>
                        `;
                        }
                    },
                    {
                        data: 'name',
                        className: 'align-middle fw-medium'
                    },
                    {
                        data: 'email',
                        className: 'align-middle'
                    },
                    {
                        data: 'role',
                        className: 'text-center align-middle',
                        render: function (data) {
                            return data === 'admin'
                                ? '<span class="badge bg-danger px-3 py-2">Admin</span>'
                                : '<span class="badge bg-success px-3 py-2">User</span>';
                        }
                    },
                    {
                        data: 'created_at',
                        className: 'text-center align-middle',
                        render: function (d) {
                            return new Date(d).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            });
                        }
                    }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search users...",
                    zeroRecords: "No users found",
                    processing: "Loading users..."
                },
                initComplete: function () {
                    hideLoader();
                }
            });

            // Toggle child rows
            $('#usersTable tbody').on('click', 'td.dt-control', function () {
                let tr = $(this).closest('tr');
                let row = table.row(tr);

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    $(this).html('<i class="fa-solid fa-plus text-primary fa-lg"></i>');
                } else {
                    row.child(formatChildRow(row.data())).show();
                    tr.addClass('shown');
                    $(this).html('<i class="fa-solid fa-minus text-primary fa-lg"></i>');
                }
            });

            // Edit user - open modal
            $(document).on('click', '.editUserBtn', function () {
                let user = $(this).data('user');

                $('#edit_user_id').val(user.id);
                $('#edit_name').val(user.name);
                $('#edit_email').val(user.email);
                $('#edit_role').val(user.role || 'user');
                $('#edit_password').val('');

                $('#editUserModal').modal('show');
            });

            // Submit edit form
            $('#editUserForm').on('submit', function (e) {
                e.preventDefault();
                let id = $('#edit_user_id').val();

                showLoader();

                let formData = new FormData(this);
                formData.append('_method', 'PUT');

                $.ajax({
                    url: "{{ route('admin.users.update', ':id') }}".replace(':id', id),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        hideLoader();
                        if (res.success) {
                            $('#editUserModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: res.message || 'User updated successfully',
                                timer: 1800
                            });
                        }
                    },
                    error: function (xhr) {
                        hideLoader();
                        let errorMsg = xhr.responseJSON?.message || 'Failed to update user';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                });
            });

            // Delete user with confirmation
            $(document).on('click', '.deleteUserBtn', function () {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'Delete this user?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoader();

                        $.ajax({
                            url: "{{ route('admin.users.destroy', ':id') }}".replace(':id', id),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {
                                hideLoader();
                                if (res.success) {
                                    table.ajax.reload(null, false);
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: res.message || 'User has been deleted.',
                                        timer: 1800
                                    });
                                }
                            },
                            error: function (xhr) {
                                hideLoader();
                                let errorMsg = xhr.responseJSON?.message || 'Failed to delete user';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: errorMsg
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection