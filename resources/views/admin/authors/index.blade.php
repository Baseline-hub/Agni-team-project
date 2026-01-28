@extends('admin.layouts.admin')
@include('admin.components.loader')

@section('title', 'Authors')

@section('content')

    <div class="container-fluid py-4">

        <!-- Header Card -->
        <div class="card shadow border-0 mb-4 rounded-3 overflow-hidden">
            <div class="card-header py-3" style="background: #04beb3; color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold">
                        <i class="fa-solid fa-user-pen me-2"></i>
                        Authors
                    </h4>
                    <button type="button" class="btn btn-light shadow-sm px-3 py-2 fw-semibold" id="addAuthorBtn">
                        <i class="fa-solid fa-plus me-1"></i> Add New Author
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card shadow border-0 rounded-3 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="authorsTable" class="table table-hover align-middle mb-0 w-100">
                        <thead style="background: #1e293b; color: white;">
                            <tr>
                                <th class="text-center py-3" style="width: 14%;">Image</th>
                                <th class="py-3">Author Name</th>
                                <th class="py-3">About</th>
                                <th class="text-center py-3" style="width: 24%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addAuthorModal" tabindex="-1" aria-labelledby="addAuthorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header" style="background: #04beb3; color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="addAuthorModalLabel">Add New Author</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="addAuthorForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="add_name" class="form-label fw-semibold">Author Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="add_name" name="name" required
                                placeholder="Enter author name">
                            <div class="invalid-feedback">Please enter a valid author name.</div>
                        </div>

                        <div class="mb-4">
                            <label for="add_about" class="form-label fw-semibold">About Author</label>
                            <textarea class="form-control" id="add_about" name="about" rows="6"
                                placeholder="Write a short biography, background, achievements, or description about the author..."></textarea>
                            <small class="text-muted">Optional • Max 6000 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="add_image" class="form-label fw-semibold">Author Image</label>
                            <input type="file" class="form-control" id="add_image" name="image"
                                accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted d-block mt-1">Recommended: square image (e.g. 400×400), max 2MB</small>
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

    <!-- Edit Modal -->
    <div class="modal fade" id="editAuthorModal" tabindex="-1" aria-labelledby="editAuthorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header" style="background: #04beb3; color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editAuthorModalLabel">Edit Author</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="editAuthorForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="edit_author_id">
                    <input type="hidden" name="_method" value="PUT">
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="edit_name" class="form-label fw-semibold">Author Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name" name="name" required
                                placeholder="Enter author name">
                            <div class="invalid-feedback">Please enter a valid author name.</div>
                        </div>

                        <div class="mb-4">
                            <label for="edit_about" class="form-label fw-semibold">About Author</label>
                            <textarea class="form-control" id="edit_about" name="about" rows="6"
                                placeholder="Write a short biography, background, achievements, or description about the author..."></textarea>
                            <small class="text-muted">Optional • Max 6000 characters</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Image</label>
                            <div id="currentImagePreview" class="mb-3"></div>

                            <label for="edit_image" class="form-label fw-semibold">Upload New Image (optional)</label>
                            <input type="file" class="form-control" id="edit_image" name="image"
                                accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted d-block mt-1">Leave empty to keep current image</small>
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

    <style>
        .author-modal-popup {
            border-radius: 16px !important;
            overflow: hidden !important;
        }

        .author-modal-content {
            padding: 0 !important;
        }

        .author-modal-container {
            display: flex;
            flex-direction: column;
            height: 70vh;
            max-height: 85vh;
        }

        .author-modal-header {
            padding: 1.5rem 1.8rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .author-modal-image {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8%;
            border: 4px solid #04beb3;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .author-modal-noimage {
            width: 90px;
            height: 90px;
            border-radius: 8%;
            background: #e2e8f0;
            color: #64748b;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #cbd5e1;
            font-weight: 500;
        }

        .author-modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .author-modal-body {
            padding: 1.8rem 2rem;
            overflow-y: auto;
            flex: 1;
            background: white;
        }

        .author-bio-text {
            line-height: 1.8;
            color: #334155;
            font-size: 1.05rem;
            white-space: pre-wrap;
        }

        /* Nice scrollbar */
        .author-modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .author-modal-body::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .author-modal-body::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 10px;
        }

        .author-modal-body::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Mobile adjustments */
        @media (max-width: 576px) {
            .author-modal-container {
                height: 80vh;
            }

            .author-modal-header {
                padding: 1.2rem;
            }

            .author-modal-body {
                padding: 1.2rem 1.5rem;
            }

            .author-modal-image,
            .author-modal-noimage {
                width: 80px;
                height: 80px;
            }
        }
    </style>

    <script>
        $(document).ready(function () {

            showLoader();

            let table = $('#authorsTable').DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('admin.authors.data') }}",
                    dataSrc: "data",
                    error: function (xhr, error, thrown) {
                        hideLoader();
                        console.error('DataTable AJAX error:', xhr, error, thrown);
                        Swal.fire('Error', 'Failed to load authors data', 'error');
                    }
                },
                columns: [
                    {
                        data: 'image',
                        className: 'text-center align-middle',
                        render: function (data, type, row) {
                            let src = '';

                            if (typeof data === 'string' && data.includes('<img')) {
                                const match = data.match(/src=["'](.*?)["']/i);
                                src = match ? match[1] : '';
                            }
                            else if (typeof data === 'string' && data.trim()) {
                                src = data.trim();
                            }
                            else {
                                src = '';
                            }

                            if (src) {
                                return `
                                    <img src="${src}" 
                                            alt="${(row.name || 'Author').replace(/"/g, '&quot;')}" 
                                            class="rounded shadow-sm" 
                                            style="width:60px; height:60px; object-fit:cover; border:1px solid #e2e8f0;">
                                `;
                            }

                            return `
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted"
                                        style="width:60px; height:60px; font-size:0.75rem; border:1px dashed #cbd5e1;">
                                    No image
                                </div>
                            `;
                        }
                    },
                    {
                        data: 'name',
                        className: 'align-middle fw-medium'
                    },
                    {
                        data: 'about',
                        className: 'align-middle text-muted small about-column',
                        render: function (data, type, row) {
                            if (!data || !data.trim()) {
                                return '<span class="text-muted fst-italic">—</span>';
                            }

                            let text = data.trim();
                            if (text.length <= 140) {
                                return text;
                            }

                            let preview = text.substring(0, 220).trim() + '…';
                            return preview + ` <a href="#" class="read-more fw-semibold" 
                                                                style="color:#04beb3; text-decoration:none; cursor:pointer;">Read more</a>`;
                        }
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle'
                    }
                ],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search authors...",
                    lengthMenu: "Show _MENU_ entries",
                    zeroRecords: "No authors found",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "No entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                },
                drawCallback: function () {
                    $('[data-bs-toggle="tooltip"]').tooltip();

                    $('.editBtn').addClass('btn btn-sm btn-outline-primary me-2 px-3 py-1');
                    $('.deleteBtn').addClass('btn btn-sm btn-outline-danger px-3 py-1');

                    // ── Read more modal ──
                    $('.read-more').off('click').on('click', function (e) {
                        e.preventDefault();

                        const row = table.row($(this).closest('tr')).data();
                        if (!row) return;

                        const fullText = row.about || '';
                        const authorName = row.name || 'Author';
                        let authorImage = row.image || '';

                        if (typeof authorImage === 'string' && authorImage.includes('<img')) {
                            const match = authorImage.match(/src=["'](.*?)["']/i);
                            authorImage = match ? match[1] : '';
                        }

                        const safeNameAttr = String(authorName)
                            .replace(/&/g, '&amp;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#39;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;');

                        const safeNameHtml = String(authorName)
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;');

                        const imageHtml = authorImage
                            ? `<img src="${authorImage}" alt="${safeNameAttr}" class="author-modal-image">`
                            : `<div class="author-modal-noimage">No image</div>`;

                        const htmlContent = `
                                <div class="author-modal-container">
                                    <!-- Fixed Header - won't scroll -->
                                    <div class="author-modal-header">
                                        <div class="d-flex align-items-center gap-3">
                                            ${imageHtml}
                                            <div>
                                                <h5 class="author-modal-title mb-0">${safeNameHtml}</h5>
                                                <small class="text-muted">Author</small>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex align-items-start">About</div>
                                    </div>

                                    <!-- Scrollable Body -->
                                    <div class="author-modal-body">

                                        ${fullText.trim()
                                ? `<div class="author-bio-text">${fullText.replace(/\n/g, '<br>')}</div>`
                                : '<p class="text-muted fst-italic text-center py-5">No biography available.</p>'
                            }
                                    </div>
                                </div>
                            `;

                        Swal.fire({
                            title: '',
                            html: htmlContent,
                            showConfirmButton: true,
                            confirmButtonText: 'Close',
                            confirmButtonColor: '#04beb3',
                            width: '720px',
                            padding: '0',
                            showCloseButton: true,
                            backdrop: 'rgba(0,0,0,0.6)',
                            allowOutsideClick: true,
                            scrollbarPadding: false,
                            customClass: {
                                popup: 'author-modal-popup',
                                content: 'author-modal-content'
                            }
                        });
                    });
                },

                initComplete: function () {
                    hideLoader();
                }
            });

            // Add Author - open modal
            $('#addAuthorBtn').on('click', function () {
                $('#addAuthorForm')[0].reset();
                $('#add_name').removeClass('is-invalid');
                $('#addAuthorModal').modal('show');
            });

            // Add Author 
            $('#addAuthorForm').on('submit', function (e) {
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

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.authors.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            $('#addAuthorModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Author created successfully',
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
                                $('#add_name').addClass('is-invalid')
                                    .siblings('.invalid-feedback')
                                    .text(errors.name[0]);
                            }
                            if (errors.image) {
                                $('#add_image').addClass('is-invalid');
                                errorMsg = errors.image[0];
                            }

                            Swal.fire({ icon: 'warning', title: 'Cannot Add Author', text: errorMsg });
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

            // Edit Author - populate modal
            $(document).on('click', '.editBtn', function () {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const about = $(this).data('about');
                const image = $(this).data('image');

                $('#edit_author_id').val(id);
                $('#edit_name').val(name).removeClass('is-invalid');
                $('#edit_about').val(about || '');

                if (image) {
                    $('#currentImagePreview').html(
                        '<img src="{{ asset('storage') }}/' + image + '" alt="Current author image" ' +
                        'class="rounded shadow-sm" style="max-width:180px; height:auto; object-fit:cover;">'
                    );
                } else {
                    $('#currentImagePreview').html('<p class="text-muted fst-italic mb-0">No image uploaded yet</p>');
                }

                $('#editAuthorModal').modal('show');
            });

            // Edit Author 
            $('#editAuthorForm').on('submit', function (e) {
                e.preventDefault();

                const id = $('#edit_author_id').val();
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

                let formData = new FormData(this);
                formData.append('_method', 'PUT');

                $.ajax({
                    url: "{{ route('admin.authors.update', ':id') }}".replace(':id', id),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            $('#editAuthorModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Author updated successfully',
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
                                $('#edit_name').addClass('is-invalid')
                                    .siblings('.invalid-feedback')
                                    .text(errors.name[0]);
                            }
                            if (errors.image) {
                                $('#edit_image').addClass('is-invalid');
                                errorMsg = errors.image[0];
                            }

                            Swal.fire({ icon: 'warning', title: 'Cannot Update Author', text: errorMsg });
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

            // Delete Author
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
                            url: "{{ route('admin.authors.destroy', ':id') }}".replace(':id', id),
                            type: 'DELETE',
                            data: { _token: "{{ csrf_token() }}" },
                            success: function (response) {
                                if (response.success) {
                                    table.ajax.reload(null, false);
                                    Swal.fire('Deleted!', response.message || 'Author deleted successfully', 'success');
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'Failed to delete author.', 'error');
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