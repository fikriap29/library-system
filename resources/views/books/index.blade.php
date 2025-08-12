@extends('layouts.app')

@section('title', 'Books List')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Books List</h1>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Books</h6>
        <button type="button" class="btn btn-success float-end me-2" data-toggle="modal" data-target="#addBookModal">
            <i class="fas fa-solid fa-plus"></i> Add Book
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="Table_Book" class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Book Modal -->
<div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBookModalLabel">Add Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addBookForm">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description<span style="color:red;">*</span></label>
                        <textarea class="form-control" id="description" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="authors" class="form-label">Author<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="authors" name="authors" required>
                    </div>
                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="isbn" name="isbn" required>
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

<!-- Edit Book Modal -->
<div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBookModalLabel">Edit Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editBookForm">
                    <input type="hidden" id="editBookId" name="id">
                    <div class="mb-3">
                        <label for="editTitle" class="form-label">Title<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="editTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDescription" class="form-label">Description<span style="color:red;">*</span></label>
                        <textarea class="form-control" id="editDescription" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editAuthors" class="form-label">Author<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="editAuthors" name="authors" required>
                    </div>
                    <div class="mb-3">
                        <label for="editIsbn" class="form-label">ISBN<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="editIsbn" name="isbn" required>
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
<!-- Script Read Books -->
<script>
    $(document).ready(function(){
        $('#Table_Book').DataTable({
            processing: true,
            serverSide: false, 
            ajax: {
                url: '/api/books',
                type: 'GET',
                dataSrc: function(json) {
                    return json.data_books || [];
                }
            },
            columns: [
                {
                    data: null,
                    className: 'text-center',
                    render: function(data, type, row, meta){
                        return meta.row + 1;
                    }
                },
                { data: 'title', className: 'text-center', defaultContent: '' },
                { data: 'description', className: 'text-center', defaultContent: '' },
                { data: 'authors', className: 'text-center', defaultContent: '' },
                { data: 'isbn', className: 'text-center', defaultContent: '' },
                {
                    data: null,
                    className: 'text-center',
                    render: function(data) {
                        return `
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editBookModal"
                                data-id="${data.id}"
                                data-title="${data.title || ''}"
                                data-description="${data.description || ''}"
                                data-author="${data.authors || ''}"
                                data-isbn="${data.isbn || ''}">
                                <i class="fas fa-solid fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" type="button" onclick="confirmDelete(${data.id})">
                                <i class="fas fa-solid fa-trash"></i>
                            </button>
                        `;
                    }
                }
            ],
            responsive: true
        });
    });
</script>

<!-- Script Add Book -->
<script>
    $(document).ready(function(){
        const addBookForm = $('#addBookForm');
        const addBookModal = $('#addBookModal');

        addBookForm.on('submit', function(e){
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: '/api/books',
                method: 'POST',
                data: formData,
                success: function(response) {
                    alert('Book created successfully');
                    addBookModal.modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error adding book:', error);
                    alert('Failed to add book');
                }
            });
        });
    })
</script>

<!-- Script Edit Book -->
<script>
    $(document).ready(function(){
        const editBookForm = $('#editBookForm');
        const editBookModal = $('#editBookModal');

        $('#Table_Book').on('click', '.btn-warning', function() {
            const bookId = $(this).data('id');
            const bookTitle = $(this).data('title');
            const bookDescription = $(this).data('description');
            const bookAuthor = $(this).data('author');
            const bookIsbn = $(this).data('isbn');

            $('#editBookId').val(bookId);
            $('#editTitle').val(bookTitle);
            $('#editDescription').val(bookDescription);
            $('#editAuthors').val(bookAuthor);
            $('#editIsbn').val(bookIsbn);
        });

        editBookForm.on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: '/api/books/' + $('#editBookId').val(),
                method: 'PUT',
                data: formData,
                success: function(response) {
                    alert('Book updated successfully');
                    editBookModal.modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating book:', error);
                    alert('Failed to update book');
                }
            });
        });
    });
</script>

<!-- Script Delete Book -->
<script>
    function confirmDelete(bookId) {
        if (confirm('Are you sure you want to delete this book?')) {
            $.ajax({
                url: `/api/books/${bookId}`,
                method: 'DELETE',
                success: function(response) {
                    alert('Book deleted successfully');
                    location.reload();
                    loadBooks();
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting book:', error);
                    alert('Failed to delete book');
                }
            });
        }
    }
</script>   
@endpush
@endsection