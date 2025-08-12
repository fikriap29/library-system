@extends('layouts.app')
@section('title', 'Books Categories List')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Book Categories List</h1>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Book Categories</h6>
        <button type="button" class="btn btn-success float-end me-2" data-toggle="modal" data-target="#addBookCategoryModal">
            <i class="fas fa-solid fa-plus"></i> Add Book Category
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="Table_BookCategory" class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Book</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Book Category Modal -->
<div class="modal fade" id="addBookCategoryModal" tabindex="-1" aria-labelledby="addBookCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBookCategoryModalLabel">Add Book Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="addBookCategoryForm">
                    <div class="mb-3">
                        <label for="book_id" class="form-label">Book <span style="color:red;">*</span></label>
                        <select class="form-control select2" id="book_id" name="book_id" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category <span style="color:red;">*</span></label>
                        <select class="form-control select2" id="category_id" name="category_id" required></select>
                    </div>
                    <div class="modal-footer d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> 

<!-- Edit Book Category Modal -->
<div class="modal fade" id="editBookCategoryModal" tabindex="-1" aria-labelledby="editBookCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBookCategoryModalLabel">Edit Book Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editBookCategoryForm">
                    <input type="hidden" id="editBookCategoryId" name="id">
                    <div class="mb-3">
                        <label for="editBookId" class="form-label">Book<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="editBookId" name="book_id" required>
                            
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryId" class="form-label">Category<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="editCategoryId" name="category_id" required>
                            
                        </select>
                    </div>
                    <div class="modal-footer d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Script Read Book Categories -->
<script>
    $(document).ready(function () {
        $('#Table_BookCategory').DataTable({
            processing: true,
            serverSide: false, 
            ajax: {
                url: '/api/book-categories',
                type: 'GET',
                dataSrc: function (json) {
                    return json.data_book_categories || [];
                }
            },
            columns: [
                {
                    data: null,
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                        return meta.row + 1; 
                    }
                },
                {
                    data: 'book.title',
                    className: 'text-center',
                    defaultContent: ''
                },
                {
                    data: 'category.name',
                    className: 'text-center',
                    defaultContent: ''
                },
                {
                    data: null,
                    className: 'text-center',
                    render: function (data) {
                        return `
                            <button class="btn btn-warning btn-sm edit-btn"
                                data-toggle="modal"
                                data-target="#editBookCategoryModal"
                                data-id="${data.id}"
                                data-book-id="${data.book_id}"
                                data-category-id="${data.category_id}">
                                <i class="fas fa-edit"></i>
                            </button>
                      
                        `;
                    }
                }
            ],
            responsive: true,
        });
    });
</script>

<!-- Script Add Book Category -->
<script>
    $(document).ready(function () {

        function loadBooksAndCategories() {
            $.ajax({
                url: '/api/books',
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    let bookSelect = $('#book_id');
                    bookSelect.select2('destroy'); 
                    bookSelect.empty().append('<option></option>');
                    (data.data_books || []).forEach(function (book) {
                        bookSelect.append(`<option value="${book.id}">${book.title}</option>`);
                    });
                    bookSelect.select2({
                        theme: 'bootstrap4',
                        placeholder: 'Please select',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#addBookCategoryModal')
                    });
                },
                error: function () {
                    $('#book_id').html('<option value="" disabled>Error loading books</option>');
                }
            });

            $.ajax({
                url: '/api/categories',
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    let categorySelect = $('#category_id');
                    categorySelect.select2('destroy'); 
                    categorySelect.empty().append('<option></option>');
                    (data.data_categories || []).forEach(function (category) {
                        categorySelect.append(`<option value="${category.id}">${category.name}</option>`);
                    });
                    categorySelect.select2({
                        theme: 'bootstrap4',
                        placeholder: 'Please select',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#addBookCategoryModal')
                    });
                },
                error: function () {
                    $('#category_id').html('<option value="" disabled>Error loading categories</option>');
                }
            });
        }

        $('#addBookCategoryModal').on('shown.bs.modal', function () {
            loadBooksAndCategories();
        });

        $('#addBookCategoryModal').on('hidden.bs.modal', function () {
            $('#addBookCategoryForm')[0].reset();
            $('.select2').val(null).trigger('change');
        });

        $('#addBookCategoryForm').on('submit', function (event) {
            event.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: '/api/book-categories',
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function (response) {
                    alert('Book created successfully');
                    addBookCategoryModal.modal('hide');
                    location.reload();
                    loadBooksAndCategories();
                },
                error: function(xhr) {
                    let msg = 'Failed to add book category';
                    if (xhr.status === 409 && xhr.responseJSON && xhr.responseJSON.message) {
                        if (typeof xhr.responseJSON.message === 'object') {
                            msg = Object.values(xhr.responseJSON.message).flat().join('\n');
                        } else {
                            msg = xhr.responseJSON.message;
                        }
                    }
                    alert(msg);
                }
            });
        });
    });
</script>

<!-- Script Edit Book Category -->
<script>
    $(document).ready(function() {
        const editBookCategoryModal = $('#editBookCategoryModal');
        const editBookCategoryForm = $('#editBookCategoryForm'); 
        const editBookSelect = $('#editBookId');
        const editCategorySelect = $('#editCategoryId');
        const editBookCategoryIdInput = $('#editBookCategoryId');

        function initSelect2() {
            $('.select2').select2({
                theme: 'bootstrap4',
                placeholder: 'Please select',
                allowClear: true,
                width: '100%',
                dropdownParent: editBookCategoryModal
            });
        }

        function loadBooks() {
            $.ajax({
                url: '/api/books',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    editBookSelect.empty().append('<option value="" disabled selected>Select Book</option>');
                    (data.data_books || []).forEach(book => {
                        editBookSelect.append(`<option value="${book.id}">${book.title}</option>`);
                    });
                    editBookSelect.trigger('change.select2');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching books:', error);
                    editBookSelect.html('<option value="" disabled>Error loading books</option>');
                }
            });
        }

        function loadCategories() {
            $.ajax({
                url: '/api/categories',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    editCategorySelect.empty().append('<option value="" disabled selected>Select Category</option>');
                    (data.data_categories || []).forEach(category => {
                        editCategorySelect.append(`<option value="${category.id}">${category.name}</option>`);
                    });
                    editCategorySelect.trigger('change.select2');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching categories:', error);
                    editCategorySelect.html('<option value="" disabled>Error loading categories</option>');
                }
            });
        }

        function loadBooksAndCategoriesForEdit() {
            loadBooks();
            loadCategories();
        }

        initSelect2();
        loadBooksAndCategoriesForEdit();

        editBookCategoryModal.on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const bookCategoryId = button.data('id');
            const bookId = button.data('book-id');
            const categoryId = button.data('category-id');

            editBookCategoryIdInput.val(bookCategoryId);
            editBookSelect.val(bookId).trigger('change.select2');
            editCategorySelect.val(categoryId).trigger('change.select2');
        });

        editBookCategoryForm.on('submit', function(event) {
            event.preventDefault();

            const bookCategoryId = editBookCategoryIdInput.val();
            const formData = $(this).serialize();

            $.ajax({
                url: `/api/book-categories/${bookCategoryId}`,
                method: 'PUT',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    alert('Book category updated successfully');
                    editBookCategoryModal.modal('hide');
                    location.reload();
                    loadBooksAndCategoriesForEdit();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating book categories:', error);

                    let msg = 'Failed to update book categories'; 

                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            if (typeof xhr.responseJSON.message === 'string') {
                                msg = xhr.responseJSON.message;
                            } else if (typeof xhr.responseJSON.message === 'object') {
                                msg = Object.values(xhr.responseJSON.message).flat().join('\n');
                            }
                        }
                    }
                    alert(msg);
                }
            });
        });
    });
</script>

<!-- Script Delete Book Category -->
<script>
    function confirmDelete(bookCategoriesId) {
        if (confirm('Are you sure you want to delete this book?')) {
            $.ajax({
                url: `/api/book-categories/${bookCategoriesId}`,
                method: 'DELETE',
                success: function(response) {
                    alert('Book category deleted successfully');
                    location.reload();
                    loadBooksAndCategories();
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting book category:', error);
                    alert('Failed to delete book category');
                }
            });
        }
    }
</script>
@endpush
@endsection