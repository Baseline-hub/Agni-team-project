@extends('admin.layouts.admin')
@include('admin.components.loader')
@section('title', 'All Books')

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

        .description-container {
            position: relative;
        }

        .read-more,
        .read-less {
            transition: color 0.2s ease;
        }

        .read-more:hover,
        .read-less:hover {
            color: #038d86 !important;
            text-decoration: underline !important;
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

        .read-more:hover,
        .read-less:hover {
            text-decoration: underline !important;
        }

        .form-container {
            background: #ffffff;
            padding: 0;
            border-radius: 12px;
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .form-left {
            flex: 2;
            min-width: 320px;
        }

        .form-right {
            flex: 1;
            min-width: 260px;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .image-preview-wrapper {
            border: 2px dashed #adb5bd;
            border-radius: 12px;
            width: 100%;
            max-width: 240px;
            height: 240px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff;
            transition: all 0.25s ease;
            cursor: pointer;
            overflow: hidden;
        }

        .image-preview-wrapper:hover {
            border-color: #04beb3;
            background: #e7f3ff;
        }

        .image-preview-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .form-label {
            font-weight: 600;
            color: #04beb3;
        }
    </style>
</head>
@section('content')

    <!-- Header / Title Card -->
    <div class="card shadow border-0 mb-4 rounded-3 overflow-hidden">
        <div class="card-header py-3" style="background: #04beb3; color: white;">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold">
                    <i class="fa-solid fa-book-open-reader me-2"></i>
                    All Books
                </h4>
                <button type="button" class="btn btn-light shadow-sm px-3 py-2 fw-semibold" data-bs-toggle="modal"
                    data-bs-target="#addBookModal">
                    <i class="fa-solid fa-plus me-1"></i> Add New Book
                </button>
            </div>
        </div>
    </div>

    <!-- Add Book Modal -->
    <div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

                <div class="modal-header text-white border-0 pb-0" style="background: #04beb3;">
                    <h5 class="modal-title fw-bold fs-4" id="addBookModalLabel">Add New Book</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 p-md-5">

                    <div class="form-container">
                        <div class="form-left">
                            <form id="addBookForm" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-4">
                                    <label for="title" class="form-label">Book Title <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control form-control-lg"
                                        placeholder="Enter book title" required autofocus>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select name="category_id" id="category_id" class="form-select form-select-lg">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="author_id" class="form-label">Author</label>
                                        <select name="author_id" id="author_id" class="form-select form-select-lg">
                                            <option value="">Select Author</option>
                                            @foreach($authors as $author)
                                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="publisher_id" class="form-label">Publisher</label>
                                        <select name="publisher_id" id="publisher_id" class="form-select form-select-lg">
                                            <option value="">Select Publisher</option>
                                            @foreach($publishers as $publisher)
                                                <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="quantity" class="form-label">Quantity <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="quantity" id="quantity"
                                            class="form-control form-control-lg" value="1" min="1" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="price" class="form-label">Price ($)</label>
                                        <input type="number" name="price" id="price" step="0.01" min="0"
                                            class="form-control form-control-lg" value="0.00">
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="discount" class="form-label">Discount (%)</label>
                                        <input type="number" name="discount" id="discount" min="0" max="100" step="1"
                                            class="form-control form-control-lg" value="0">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <!-- New fields added here -->
                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="publication_date" class="form-label">Publication Date</label>
                                        <input type="date" name="publication_date" id="publication_date"
                                            class="form-control form-control-lg">
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="isbn" class="form-label">ISBN</label>
                                        <input type="text" name="isbn" id="isbn" class="form-control form-control-lg"
                                            placeholder="e.g. 978-3-16-148410-0">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="language" class="form-label">Language</label>
                                        <select name="language" id="language" class="form-select form-select-lg">
                                            <option value="">Select Language</option>
                                            <option value="english">English</option>
                                            <option value="hindi">Hindi</option>
                                            <option value="punjabi">Punjabi</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pages" class="form-label">Pages</label>
                                        <input type="number" name="pages" id="pages" min="1"
                                            class="form-control form-control-lg" placeholder="e.g. 320">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" rows="4"
                                        class="form-control form-control-lg"
                                        placeholder="Enter book description..."></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="d-flex gap-3 mt-5">
                                    <button type="submit" class="btn-lg px-5" id="submitBtn"
                                        style="background-color: #04beb3; border-color: #fff; color:#fff;">Add Book</button>
                                    <button type="button" class="btn btn-secondary btn-lg px-5"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>

                        </div>

                        <!-- Right side - Images & PDF uploads -->
                        <div class="form-right">
                            <label class="form-label text-center w-100">Book Cover Image</label>
                            <div class="image-preview-wrapper" onclick="document.getElementById('image').click()">
                                <img id="imagePreview" src="{{ asset('images/book-placeholder.jpg') }}" alt="Preview">
                            </div>
                            <input type="file" name="image" id="image" class="form-control mt-2" accept="image/*"
                                onchange="previewImage(event)">
                            <div class="invalid-feedback"></div>

                            <hr>
                            <!--  PDF Uploads -->
                            <div class="mt-4">
                                <label for="sample_file" class="form-label">Sample file (PDF only)</label>
                                <input type="file" name="sample_file" id="sample_file" class="form-control"
                                    accept="application/pdf">
                                <small class="text-muted">Upload first few pages / sample (PDF only)</small>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mt-3">
                                <label for="complete_file" class="form-label">Complete file (PDF only)</label>
                                <input type="file" name="complete_file" id="complete_file" class="form-control"
                                    accept="application/pdf">
                                <small class="text-muted">Upload full book PDF (will be used for reading/download)</small>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        </form>
                    </div>

                    <script>
                        function previewImage(event) {
                            const input = event.target;
                            const preview = document.getElementById('imagePreview');
                            if (input.files && input.files[0]) {
                                const reader = new FileReader();
                                reader.onload = function (e) {
                                    preview.src = e.target.result;
                                };
                                reader.readAsDataURL(input.files[0]);
                            } else {
                                preview.src = "{{ asset('images/book-placeholder.jpg') }}";
                            }
                        }

                        document.getElementById('addBookModal').addEventListener('hidden.bs.modal', function () {
                            document.getElementById('addBookForm').reset();
                            document.getElementById('imagePreview').src = "{{ asset('images/book-placeholder.jpg') }}";
                            $('.is-invalid').removeClass('is-invalid');
                            $('.invalid-feedback').text('').hide();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Book Modal -->
    <div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

                <div class="modal-header text-white border-0 pb-0" style="background: #04beb3;">
                    <h5 class="modal-title fw-bold fs-4" id="editBookModalLabel">Edit Book</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 p-md-5">
                    <div class="form-container">
                        <div class="form-left">
                            <form id="editBookForm" enctype="multipart/form-data">
                                <input type="hidden" name="_method" value="PUT">
                                <input type="hidden" name="id" id="edit_id">

                                <div class="mb-4">
                                    <label for="edit_title" class="form-label">Book Title <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="title" id="edit_title" class="form-control form-control-lg"
                                        placeholder="Enter book title" required autofocus>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="edit_category_id" class="form-label">Category</label>
                                        <select name="category_id" id="edit_category_id" class="form-select form-select-lg">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_author_id" class="form-label">Author</label>
                                        <select name="author_id" id="edit_author_id" class="form-select form-select-lg">
                                            <option value="">Select Author</option>
                                            @foreach($authors as $author)
                                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="edit_publisher_id" class="form-label">Publisher</label>
                                        <select name="publisher_id" id="edit_publisher_id"
                                            class="form-select form-select-lg">
                                            <option value="">Select Publisher</option>
                                            @foreach($publishers as $publisher)
                                                <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_quantity" class="form-label">Quantity <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="quantity" id="edit_quantity"
                                            class="form-control form-control-lg" min="1" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="edit_price" class="form-label">Price ($)</label>
                                        <input type="number" name="price" id="edit_price" step="0.01" min="0"
                                            class="form-control form-control-lg">
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_discount" class="form-label">Discount (%)</label>
                                        <input type="number" name="discount" id="edit_discount" min="0" max="100" step="1"
                                            class="form-control form-control-lg">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <!-- New fields -->
                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="edit_publication_date" class="form-label">Publication Date</label>
                                        <input type="date" name="publication_date" id="edit_publication_date"
                                            class="form-control form-control-lg">
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_isbn" class="form-label">ISBN</label>
                                        <input type="text" name="isbn" id="edit_isbn" class="form-control form-control-lg"
                                            placeholder="e.g. 978-3-16-148410-0">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label for="edit_language" class="form-label">Language</label>
                                        <select name="language" id="edit_language" class="form-select form-select-lg">
                                            <option value="">Select Language</option>
                                            <option value="english">English</option>
                                            <option value="hindi">Hindi</option>
                                            <option value="punjabi">Punjabi</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_pages" class="form-label">Pages</label>
                                        <input type="number" name="pages" id="edit_pages" min="1"
                                            class="form-control form-control-lg" placeholder="e.g. 320">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="edit_description" class="form-label">Description</label>
                                    <textarea name="description" id="edit_description" rows="4"
                                        class="form-control form-control-lg"
                                        placeholder="Enter book description..."></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="d-flex gap-3 mt-5">
                                    <button type="submit" class="btn-lg px-5" id="editSubmitBtn"
                                        style="background-color: #04beb3; border-color: #fff; color:#fff;">Update
                                        Book</button>
                                    <button type="button" class="btn btn-secondary btn-lg px-5"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>
                        </div>

                        <!-- Right side - Image & Files -->
                        <div class="form-right">
                            <label class="form-label text-center w-100">Book Cover Image</label>
                            <div class="image-preview-wrapper" onclick="document.getElementById('edit_image').click()">
                                <img id="edit_imagePreview" src="{{ asset('images/book-placeholder.jpg') }}" alt="Preview">
                            </div>
                            <input type="file" name="image" id="edit_image" class="form-control mt-2" accept="image/*"
                                onchange="editPreviewImage(event)">
                            <small class="text-muted d-block text-center mt-1">Leave empty to keep current image</small>
                            <div class="invalid-feedback"></div>

                            <!-- Current cover (optional helper) -->
                            <input type="hidden" name="current_image" id="edit_current_image">

                            <!-- PDF Files -->
                            <div class="mt-4">
                                <label for="edit_sample_file" class="form-label">Sample file (PDF only)</label>
                                <div id="current_sample_file" class="small text-muted mb-1"></div>
                                <input type="file" name="sample_file" id="edit_sample_file" class="form-control"
                                    accept="application/pdf">
                                <small class="text-muted">Upload new sample or leave empty to keep existing</small>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mt-3">
                                <label for="edit_complete_file" class="form-label">Complete file (PDF only)</label>
                                <div id="current_complete_file" class="small text-muted mb-1"></div>
                                <input type="file" name="complete_file" id="edit_complete_file" class="form-control"
                                    accept="application/pdf">
                                <small class="text-muted">Upload new full PDF or leave empty to keep existing</small>
                                <div class="invalid-feedback"></div>
                            </div>

                            <!-- Hidden fields for current files (useful for showing links or names) -->
                            <input type="hidden" name="current_sample_file" id="edit_current_sample_file">
                            <input type="hidden" name="current_complete_file" id="edit_current_complete_file">
                        </div>
                        </form>
                    </div>

                    <script>
                        function editPreviewImage(event) {
                            const input = event.target;
                            const preview = document.getElementById('edit_imagePreview');
                            if (input.files && input.files[0]) {
                                const reader = new FileReader();
                                reader.onload = function (e) {
                                    preview.src = e.target.result;
                                };
                                reader.readAsDataURL(input.files[0]);
                            } else {
                                preview.src = "{{ asset('images/book-placeholder.jpg') }}";
                            }
                        }

                        document.getElementById('editBookModal').addEventListener('hidden.bs.modal', function () {
                            document.getElementById('editBookForm').reset();
                            document.getElementById('edit_imagePreview').src = "{{ asset('images/book-placeholder.jpg') }}";
                            // Clear current file info
                            document.getElementById('current_sample_file').innerHTML = '';
                            document.getElementById('current_complete_file').innerHTML = '';
                            $('.is-invalid').removeClass('is-invalid');
                            $('.invalid-feedback').text('').hide();
                        });

                        // Example function to populate modal (you probably call this when edit button is clicked)
                        function fillEditModal(book) {
                            document.getElementById('edit_id').value = book.id;
                            document.getElementById('edit_title').value = book.title;
                            document.getElementById('edit_category_id').value = book.category_id || '';
                            document.getElementById('edit_author_id').value = book.author_id || '';
                            document.getElementById('edit_publisher_id').value = book.publisher_id || '';
                            document.getElementById('edit_quantity').value = book.quantity;
                            document.getElementById('edit_price').value = book.price || '0.00';
                            document.getElementById('edit_discount').value = book.discount || '0';
                            document.getElementById('edit_description').value = book.description || '';
                            document.getElementById('edit_publication_date').value = book.publication_date || '';
                            document.getElementById('edit_isbn').value = book.isbn || '';
                            document.getElementById('edit_language').value = book.language || '';
                            document.getElementById('edit_pages').value = book.pages || '';

                            // Image preview
                            document.getElementById('edit_imagePreview').src = book.image_url || "{{ asset('images/book-placeholder.jpg') }}";
                            document.getElementById('edit_current_image').value = book.image || '';

                            // Show current PDF names (if you have them in book object)
                            document.getElementById('current_sample_file').innerHTML = book.sample_file_name
                                ? `Current: <a href="${book.sample_file_url}" target="_blank">${book.sample_file_name}</a>`
                                : 'No sample file uploaded yet';
                            document.getElementById('current_complete_file').innerHTML = book.complete_file_name
                                ? `Current: <a href="${book.complete_file_url}" target="_blank">${book.complete_file_name}</a>`
                                : 'No complete file uploaded yet';

                            document.getElementById('edit_current_sample_file').value = book.sample_file || '';
                            document.getElementById('edit_current_complete_file').value = book.complete_file || '';
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow border-0 rounded-3 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="booksTable" class="table table-hover align-middle mb-0 w-100">
                    <thead style="background: #04beb3; color: white;">
                        <tr>
                            <th class="control text-center py-3"></th>
                            <th class="py-3">Book Image</th>
                            <th class="py-3">Title</th>
                            <th class="py-3">Category</th>
                            <th class="py-3">Author</th>
                            <th class="py-3">Publisher</th>
                            <th class="text-center py-3">Price</th>
                            <th class="text-center py-3">Discount</th>
                            <th class="text-center py-3 fw-bold">Final Price</th>
                            <th class="text-center py-3">Qty / Avail</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- ──────────────────────────────────────────────── -->
    <!--                  STYLES & SCRIPTS                -->
    <!-- ──────────────────────────────────────────────── -->
    <script>
        $(document).ready(function () {

            showLoader();

            // ────────────────────────────────────────────────
            // Format function for child row (with Read more + Availability)
            // ────────────────────────────────────────────────
            function formatChildRow(book) {
                let actionsHtml = `
                <div class="d-flex gap-3 p-3 bg-white rounded shadow-sm border mb-4">
                    <button class="editBtn btn btn-sm px-3 py-1" 
                        style="color: #04beb3; border: 1px solid #04beb3; background: transparent;"
                        onmouseover="this.style.backgroundColor='#04beb3'; this.style.color='#fff';"
                        onmouseout="this.style.backgroundColor='transparent'; this.style.color='#04beb3';"
                        data-id="${book.id}"
                        data-book="${JSON.stringify(book).replace(/"/g, '&quot;')}">
                        >
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                    </button>

                    <button class="deleteBtn btn btn-sm btn-outline-danger px-3 py-1" 
                        data-id="${book.id}">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </div>
            `;

                // Description with Read more / Show less
                let descriptionHtml = '<em class="text-muted">No description provided.</em>';
                if (book.description) {
                    const desc = book.description.trim();
                    const maxLength = 680;

                    if (desc.length > maxLength) {
                        const short = desc.substring(0, maxLength).replace(/\n/g, '<br>');
                        const full = desc.replace(/\n/g, '<br>');
                        descriptionHtml = `
                        <div class="description-short">
                            ${short}...
                            <a href="#" class="read-more text-teal fw-medium ms-2" style="text-decoration: none;">Read more</a>
                        </div>
                        <div class="description-full d-none">
                            ${full}
                            <a href="#" class="read-less text-teal fw-medium ms-2" style="text-decoration: none;">Show less</a>
                        </div>
                    `;
                    } else {
                        descriptionHtml = desc.replace(/\n/g, '<br>');
                    }
                }

                // Availability badge
                let availabilityHtml = '';
                const avail = book.available || book.quantity || 0;
                if (avail > 5) {
                    availabilityHtml = '<span class="badge bg-success px-3 py-2">In Stock</span>';
                } else if (avail >= 1 && avail <= 4) {
                    availabilityHtml = `<span class="badge bg-warning text-dark px-3 py-2">Limited Stock (${avail} left)</span>`;
                } else {
                    availabilityHtml = '<span class="badge bg-danger px-3 py-2">Out of Stock</span>';
                }

                // Publication Date formatted
                const pubDate = book.publication_date
                    ? new Date(book.publication_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
                    : '-';

                return `
                <div class="child-detail p-4 bg-light border-top">
                    <div class="row g-4">

                        <!-- Left: Description + PDF Files -->
                        <div class="col-md-8">
                            <h5 class="fw-bold text-teal mb-3">
                                <i class="fa-solid fa-align-left me-2"></i>Description
                            </h5>
                            <div class="p-3 bg-white rounded shadow-sm border mb-4 description-container" style="min-height: 161px;">
                                ${descriptionHtml}
                            </div>

                            <h5 class="fw-bold text-teal mb-3">
                                <i class="fa-solid fa-file-pdf me-2"></i>PDF Files
                            </h5>
                            <div class="d-flex gap-3 p-3 bg-white rounded shadow-sm border mb-4">
                                ${book.sample_file_url
                        ? `<div><a href="${book.sample_file_url}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i>View Sample</a></div>`
                        : '<div class="text-muted small">No sample file uploaded</div>'}

                                ${book.complete_file_url
                        ? `<div><a href="${book.complete_file_url}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fas fa-eye me-1"></i>View Full Book</a></div>`
                        : '<div class="text-muted small">No complete file uploaded</div>'}
                            </div>
                        </div>

                        <!-- Right: Book Details + Actions -->
                        <div class="col-md-4">
                            <h5 class="fw-bold text-teal mb-3">
                                <i class="fa-solid fa-info-circle me-2"></i>Book Details
                            </h5>
                            <table class="table table-sm table-borderless mb-4 bg-white rounded shadow-sm border">
                                <tbody>
                                    <tr><th width="40%">ISBN</th><td>${book.isbn || '-'}</td></tr>
                                    <tr><th>Pages</th><td>${book.pages ? book.pages + ' pages' : '-'}</td></tr>
                                    <tr><th>Language</th><td>${book.language || '-'}</td></tr>
                                    <tr><th>Publication Date</th><td>${pubDate}</td></tr>
                                    <tr>
                                        <th>Availability</th>
                                        <td>${availabilityHtml}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <h5 class="fw-bold text-teal mb-3">
                                <i class="fa-solid fa-wrench me-2"></i>Actions
                            </h5>
                            ${actionsHtml}
                        </div>

                    </div>
                </div>
            `;
            }

            // ────────────────────────────────────────────────
            // DataTable Initialization
            // ────────────────────────────────────────────────
            let table = $('#booksTable').DataTable({
                processing: true,
                serverSide: false,
                responsive: true,
                scrollX: true,
                paging: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],

                ajax: {
                    url: "{{ route('admin.books.index') }}",
                    dataSrc: "books",
                    error: function (xhr) {
                        hideLoader();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Failed to load books'
                        });
                    }
                },

                columns: [
                    { className: 'dt-control text-center align-middle', orderable: false, data: null, defaultContent: '<i class="fa-solid fa-plus text-primary fa-lg"></i>' },
                    {
                        data: null,
                        render: function (data) {
                            let src = data.cover_image_url || "{{ asset('images/book-placeholder.jpg') }}";
                            return `<img src="${src}" alt="cover" class="rounded shadow-sm" style="width:50px; height:70px; object-fit:cover;">`;
                        },
                        className: 'align-middle text-center',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'title', className: 'align-middle fw-medium' },
                    { data: 'category.name', defaultContent: '-', className: 'align-middle' },
                    { data: 'author.name', defaultContent: '-', className: 'align-middle' },
                    { data: 'publisher.name', defaultContent: '-', className: 'align-middle' },
                    { data: 'price', render: d => '$' + (parseFloat(d) || 0).toFixed(2), className: 'text-center align-middle' },
                    { data: 'discount', render: d => (parseInt(d) || 0) > 0 ? d + '%' : '-', className: 'text-center align-middle' },
                    {
                        data: null,
                        render: function (data) {
                            let p = parseFloat(data.price) || 0;
                            let d = parseInt(data.discount) || 0;
                            let final = p - (p * d / 100);
                            let html = '$' + final.toFixed(2);
                            if (d > 0) html += ` <small class="text-success">(${d}% off)</small>`;
                            return html;
                        },
                        className: 'text-center align-middle fw-bold'
                    },
                    { data: null, render: d => `${d.quantity} / ${d.available || d.quantity}`, className: 'text-center align-middle' }
                ],

                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search books...",
                    lengthMenu: "Show _MENU_ entries",
                    zeroRecords: "No books found",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "No entries",
                    paginate: { previous: "Previous", next: "Next" }
                },

                drawCallback: function () {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                },

                initComplete: function () {
                    hideLoader();
                }
            });

            // ────────────────────────────────────────────────
            // Toggle child rows
            // ────────────────────────────────────────────────
            $('#booksTable tbody').on('click', 'td.dt-control', function (e) {
                e.stopPropagation();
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

            // Read more / Show less
            $('#booksTable').on('click', '.read-more, .read-less', function (e) {
                e.preventDefault();
                const $this = $(this);
                const $container = $this.closest('.description-container');
                if ($this.hasClass('read-more')) {
                    $container.find('.description-short').addClass('d-none');
                    $container.find('.description-full').removeClass('d-none');
                } else {
                    $container.find('.description-full').addClass('d-none');
                    $container.find('.description-short').removeClass('d-none');
                }
            });
            // ────────────────────────────────────────────────
            // Edit button (from child row)
            // ────────────────────────────────────────────────
            $(document).on('click', '.editBtn', function () {
                const book = $(this).data('book');

                // ────────────────────────────────────────────────
                // Very detailed logging 
                // ────────────────────────────────────────────────
                console.log('=== EDIT BUTTON CLICKED ===');
                console.log('Full book object:', book);
                console.log('publication_date raw value:', book.publication_date);
                console.log('Type of publication_date:', typeof book.publication_date);
                console.log('Is it null/undefined?', book.publication_date == null);

                $('#edit_id').val(book.id);
                $('#edit_title').val(book.title || '');
                $('#edit_category_id').val(book.category_id || '');
                $('#edit_author_id').val(book.author_id || '');
                $('#edit_publisher_id').val(book.publisher_id || '');
                $('#edit_quantity').val(book.quantity || '');
                $('#edit_price').val(book.price || '0.00');
                $('#edit_discount').val(book.discount || '0');
                $('#edit_description').val(book.description || '');
                $('#edit_isbn').val(book.isbn || '');
                $('#edit_language').val(book.language || '');
                $('#edit_pages').val(book.pages || '');

                let pubDate = book.publication_date;
                if (pubDate) {
                    console.log('Original pubDate:', pubDate);
                    let dateStr = String(pubDate).trim();
                    dateStr = dateStr.split('T')[0].split(' ')[0];
                    if (/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) {
                        $('#edit_publication_date').val(dateStr);
                        console.log('SUCCESS: Set date input to:', dateStr);
                    } else {
                        console.log('FAILED: Does not match YYYY-MM-DD format');
                        $('#edit_publication_date').val('');
                    }
                } else {
                    console.log('No publication_date value received');
                    $('#edit_publication_date').val('');
                }

                $('#edit_imagePreview').attr('src', book.cover_image_url || "{{ asset('images/book-placeholder.jpg') }}");

                $('#current_sample_file').html(
                    book.sample_file_name
                        ? `Current: <a href="${book.sample_file_url}" target="_blank">${book.sample_file_name}</a>`
                        : 'No sample file uploaded yet'
                );

                $('#current_complete_file').html(
                    book.complete_file_name
                        ? `Current: <a href="${book.complete_file_url}" target="_blank">${book.complete_file_name}</a>`
                        : 'No complete file uploaded yet'
                );

                $('#editBookModal').modal('show');
            });
            // ────────────────────────────────────────────────
            // Delete button
            // ────────────────────────────────────────────────
            $(document).on('click', '.deleteBtn', function () {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This book and its files will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoader();
                        $.ajax({
                            url: "{{ route('admin.books.index') }}/" + id,
                            type: 'DELETE',
                            data: { _token: "{{ csrf_token() }}" },
                            success: function (response) {
                                if (response.success) {
                                    table.ajax.reload(null, false);
                                    Swal.fire('Deleted!', response.message || 'Book deleted.', 'success');
                                }
                            },
                            error: function () {
                                Swal.fire('Error!', 'Failed to delete book.', 'error');
                            },
                            complete: function () {
                                hideLoader();
                            }
                        });
                    }
                });
            });

            // ────────────────────────────────────────────────
            // Add Book Form Submit
            // ────────────────────────────────────────────────
            $('#addBookForm').on('submit', function (e) {
                e.preventDefault();
                showLoader();
                const $btn = $('#submitBtn');
                const originalText = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.books.store') }}",
                    type: 'POST',
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    cache: false,
                    success: function (response) {
                        if (response.success) {
                            $('#addBookModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Book added successfully',
                                timer: 1800,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.is-invalid').removeClass('is-invalid');
                            $('.invalid-feedback').text('').hide();

                            Object.keys(errors).forEach(key => {
                                const input = $(`[name="${key}"]`);
                                input.addClass('is-invalid')
                                    .next('.invalid-feedback').text(errors[key][0]).show();
                            });

                            Swal.fire('Validation Error', 'Please check the form', 'warning');
                        } else {
                            Swal.fire('Error', 'Something went wrong', 'error');
                        }
                    },
                    complete: function () {
                        hideLoader();
                        $btn.html(originalText).prop('disabled', false);
                    }
                });
            });

            // ────────────────────────────────────────────────
            // Edit Form Submit
            // ────────────────────────────────────────────────
            $('#editBookForm').on('submit', function (e) {
                e.preventDefault();

                const id = $('#edit_id').val();
                showLoader();

                const $btn = $('#editSubmitBtn');
                const originalText = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Updating...').prop('disabled', true);

                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                const formData = new FormData(this);
                formData.append('_method', 'PUT');

                $.ajax({
                    url: "{{ route('admin.books.index') }}/" + id,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    cache: false,
                    headers: {
                        "X-CSRF-TOKEN": csrfToken
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#editBookModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Book updated successfully',
                                timer: 1800,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.is-invalid').removeClass('is-invalid');
                            $('.invalid-feedback').text('').hide();

                            Object.keys(errors).forEach(key => {
                                const input = $('#editBookForm').find(`[name="${key}"]`);
                                input.addClass('is-invalid')
                                    .next('.invalid-feedback').text(errors[key][0]).show();
                            });

                            Swal.fire('Validation Error', 'Please correct the errors', 'warning');
                        } else {
                            console.log('Server error response:', xhr.responseText); // ← helpful for debug
                            Swal.fire('Error', 'Failed to update book', 'error');
                        }
                    },
                    complete: function () {
                        hideLoader();
                        $btn.html(originalText).prop('disabled', false);
                    }
                });
            });

            // Reset forms on modal close
            $('#addBookModal, #editBookModal').on('hidden.bs.modal', function () {
                $(this).find('form')[0].reset();
                $('.image-preview-wrapper img').attr('src', "{{ asset('images/book-placeholder.jpg') }}");
                $('.current-file-info, #current_sample_file, #current_complete_file').html('');
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('').hide();
            });
        });
    </script>
@endsection