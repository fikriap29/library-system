@extends('layouts.app')
@section('title', 'Loans List')
@section('content')

<h1 class="h3 mb-4 text-gray-800">Loans List</h1>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Loans</h6>
        <button type="button" class="btn btn-success float-end me-2" data-toggle="modal" data-target="#addLoanModal">
            <i class="fas fa-solid fa-plus"></i> Add Loan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="Table_Loan" class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Book</th>
                        <th>Librarian</th>
                        <th>Member</th>
                        <th>Loan at</th>
                        <th>Returned at</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Loan Modal -->
<div class="modal fade" id="addLoanModal" tabindex="-1" role="dialog" aria-labelledby="addLoanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLoanModalLabel">Add Loan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addLoanForm">
                    <div class="form-group">
                        <label for="book_id">Book<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="book_id" name="book_id" required></select>
                    </div>
                    <div class="form-group">
                        <label for="librarian_id">Librarian<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="librarian_id" name="librarian_id" required></select>
                    </div>
                    <div class="form-group">
                        <label for="member_id">Member<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="member_id" name="member_id" required></select>
                    </div>
                    <div class="form-group">
                        <label for="loan_at">Loan at<span style="color:red;">*</span></label>
                        <input type="datetime-local" class="form-control" id="loan_at" name="loan_at" required>
                    </div>
                    <div class="form-group">
                        <label for="note">Note<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="note" name="note" required>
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

<!-- Edit Loan Modal -->
<div class="modal fade" id="editLoanModal" tabindex="-1" aria-labelledby="editLoanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLoanModalLabel">Edit Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editLoanForm">
                    <input type="hidden" id="editLoanId" name="id">
                    <div class="form-group">
                        <label for="editBookId">Book<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="editBookId" name="book_id" required></select>
                    </div>
                    <div class="form-group">
                        <label for="editLibrarianId">Librarian<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="editLibrarianId" name="librarian_id" required></select>
                    </div>
                    <div class="form-group">
                        <label for="editMemberId">Member<span style="color:red;">*</span></label>
                        <select class="form-control select2" id="editMemberId" name="member_id" required></select>
                    </div>
                    <div class="form-group">
                        <label for="edit_loan_at">Loan at<span style="color:red;">*</span></label>
                        <input type="datetime-local" class="form-control" id="edit_loan_at" name="loan_at" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_note">Note<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="edit_note" name="note" required>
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
<!-- Script Read Loans -->
<script>
    $(document).ready(function(){
        function formatDateToMysql(date) {
            let yyyy = date.getFullYear();
            let mm = String(date.getMonth() + 1).padStart(2, '0');
            let dd = String(date.getDate()).padStart(2, '0');
            let hh = String(date.getHours()).padStart(2, '0');
            let mi = String(date.getMinutes()).padStart(2, '0');
            let ss = String(date.getSeconds()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd} ${hh}:${mi}:${ss}`;
        }

        $('#Table_Loan').DataTable({
            processing: true,
            serverSide: false, 
            ajax: {
                url: '/api/loans',
                type: 'GET',
                dataSrc: function(json) {
                    return json.data_loans || [];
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
                { data: 'book.title', className: 'text-center', defaultContent: '' },
                { data: 'librarian.name', className: 'text-center', defaultContent: '' },
                { data: 'member.name', className: 'text-center', defaultContent: '' },
                {
                    data: 'loan_at',
                    className: 'text-center',
                    render: function(data) {
                        if (!data) return '';
                        let date = new Date(data);
                        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
                    }
                },
                {
                    data: 'returned_at',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (!data) {
                            return `<button class="btn btn-secondary btn-sm btn-return" data-id="${row.id}" title="Mark as returned"><i class="fas fa-check"></i></button>`;
                        } else {
                            let date = new Date(data);
                            let time = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
                            return `
                                <button class="btn btn-success btn-sm" title="Returned at ${date.toLocaleDateString()} ${time}">
                                    <i class="fas fa-check"></i><br/>
                                    <small>${date.toLocaleDateString()} ${time}</small>
                                </button>
                            `;
                        }
                    }
                },
                { data: 'note', className: 'text-center', defaultContent: '' },
                {
                    data: null,
                    className: 'text-center',
                    render: function(data) {
                        if (data.returned_at) {
                            return '';
                        }
                        return `
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editLoanModal"
                                data-id="${data.id}"
                                data-book-id="${data.book_id || ''}"
                                data-librarian-id="${data.librarian_id || ''}"
                                data-member-id="${data.member_id || ''}"
                                data-loan-at="${data.loan_at || ''}"
                                data-note="${data.note || ''}">
                                <i class="fas fa-solid fa-edit"></i>
                            </button>
                        `;
                    }
                }

            ],
            responsive: true
        });

        $('#Table_Loan').on('click', '.btn-return', function() {
            let loanId = $(this).data('id');
            if (!confirm('Mark this book as returned now?')) return;

            let now = new Date();
            let formattedDate = formatDateToMysql(now);

            $.ajax({
                url: `/api/loans/return/${loanId}`,
                method: 'PUT',
                data: { returned_at: formattedDate },
                success: function(response) {
                    $('#Table_Loan').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    alert('Failed to update return status! ' + xhr.responseText);
                }
            });

        });
    });
</script>

<!-- Script Add Loan -->
<script>
    $(document).ready(function(){
        function loadBookAndUser(){
            let bookSelect = $('#book_id');
            if (bookSelect.hasClass("select2-hidden-accessible")) {
                bookSelect.select2('destroy'); 
            }
            bookSelect.empty().append('<option></option>');

            $.ajax({
                url: '/api/books',
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    (data.data_books || []).forEach(function (book) {
                        bookSelect.append(`<option value="${book.id}">${book.title}</option>`);
                    });
                    bookSelect.select2({
                        theme: 'bootstrap4',
                        placeholder: 'Please select',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#addLoanModal')
                    });
                },
                error: function () {
                    bookSelect.html('<option value="" disabled>Error loading books</option>');
                }
            });

            $.ajax({
                url: '/api/users',
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    let librarians = (data.data_users || []).filter(u => u.role === 'librarian');
                    let members = (data.data_users || []).filter(u => u.role === 'member');

                    let librarianSelect = $('#librarian_id');
                    if (librarianSelect.hasClass("select2-hidden-accessible")) {
                        librarianSelect.select2('destroy');
                    }
                    librarianSelect.empty().append('<option value=""></option>');
                    librarians.forEach(u => {
                        librarianSelect.append(`<option value="${u.id}">${u.name}</option>`);
                    });
                    librarianSelect.select2({
                        theme: 'bootstrap4',
                        placeholder: 'Select librarian',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#addLoanModal')
                    });

                    let memberSelect = $('#member_id');
                    if (memberSelect.hasClass("select2-hidden-accessible")) {
                        memberSelect.select2('destroy');
                    }
                    memberSelect.empty().append('<option value=""></option>');
                    members.forEach(u => {
                        memberSelect.append(`<option value="${u.id}">${u.name}</option>`);
                    });
                    memberSelect.select2({
                        theme: 'bootstrap4',
                        placeholder: 'Select member',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#addLoanModal')
                    });
                },
                error: function () {
                    $('#librarian_id, #member_id').html('<option value="" disabled>Error loading users</option>');
                }
            });

        }

        $('#addLoanModal').on('show.bs.modal', function () {
            loadBookAndUser();
        });

        $('#addLoanModal').on('hidden.bs.modal', function () {
            $('#addLoanForm')[0].reset();
            $('.select2').val(null).trigger('change');
        });

        $('#addLoanForm').on('submit', function (event) {
            event.preventDefault();
            let formData = $(this).serialize();
            
            $.ajax({
                url: '/api/loans',
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function (response) {
                    alert('Loan created successfully');
                    $('#addLoanModal').modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error adding loan:', error);
                    alert('Failed to add loan');
                }
            });
        });
    });
</script>

<!-- Script Edit Loan -->
<script>
$(document).ready(function(){
    const editLoanModal = $('#editLoanModal');
    const editLoanForm = $('#editLoanForm');
    const editLoanId = $('#editLoanId');       
    const editBookSelect = $('#editBookId');   
    const editLibrarianSelect = $('#editLibrarianId'); 
    const editMemberSelect = $('#editMemberId');        

    function initSelect2(){
        $('.select2').select2({
            theme: 'bootstrap4',
            placeholder: 'Please select',
            allowClear: true,
            width: '100%',
            dropdownParent: editLoanModal
        });
    }

    function parseDateToLocalISO(dateString) {
        if (!dateString) return '';

        const [datePart, timePart] = dateString.split(' ');
        if (!datePart || !timePart) return '';

        const [year, month, day] = datePart.split('-');
        const [hour, minute, second] = timePart.split(':');

        return `${year}-${month.padStart(2,'0')}-${day.padStart(2,'0')}T${hour.padStart(2,'0')}:${minute.padStart(2,'0')}`;
    }

    function loadBookAndUserForEdit() {
        if (editBookSelect.hasClass("select2-hidden-accessible")) editBookSelect.select2('destroy');
        editBookSelect.empty().append('<option></option>');
        $.ajax({
            url: '/api/books',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                (data.data_books || []).forEach(function(book) {
                    editBookSelect.append(`<option value="${book.id}">${book.title}</option>`);
                });
                editBookSelect.select2({
                    theme: 'bootstrap4',
                    placeholder: 'Select book',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: editLoanModal
                });
            },
            error: function() {
                editBookSelect.html('<option value="" disabled>Error loading books</option>');
            }
        });

        if (editLibrarianSelect.hasClass("select2-hidden-accessible")) editLibrarianSelect.select2('destroy');
        editLibrarianSelect.empty().append('<option></option>');

        if (editMemberSelect.hasClass("select2-hidden-accessible")) editMemberSelect.select2('destroy');
        editMemberSelect.empty().append('<option></option>');

        $.ajax({
            url: '/api/users',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                let librarians = (data.data_users || []).filter(u => u.role === 'librarian');
                let members = (data.data_users || []).filter(u => u.role === 'member');

                librarians.forEach(u => {
                    editLibrarianSelect.append(`<option value="${u.id}">${u.name}</option>`);
                });
                editLibrarianSelect.select2({
                    theme: 'bootstrap4',
                    placeholder: 'Select librarian',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: editLoanModal
                });

                members.forEach(u => {
                    editMemberSelect.append(`<option value="${u.id}">${u.name}</option>`);
                });
                editMemberSelect.select2({
                    theme: 'bootstrap4',
                    placeholder: 'Select member',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: editLoanModal
                });
            },
            error: function() {
                editLibrarianSelect.html('<option value="" disabled>Error loading users</option>');
                editMemberSelect.html('<option value="" disabled>Error loading users</option>');
            }
        });
    }

    initSelect2();
    loadBookAndUserForEdit();

    editLoanModal.on('show.bs.modal', function(event) {
        const button = $(event.relatedTarget);
        const loanId = button.data('id');
        editLoanId.val(loanId);

        editBookSelect.val(button.data('book-id')).trigger('change');
        editLibrarianSelect.val(button.data('librarian-id')).trigger('change');
        editMemberSelect.val(button.data('member-id')).trigger('change');

        let loanAt = button.data('loan-at');
        if (loanAt) {
            $('#edit_loan_at').val(parseDateToLocalISO(loanAt));
        } else {
            let now = new Date();
            $('#edit_loan_at').val(now.toISOString().slice(0,16));
        }

        $('#edit_note').val(button.data('note') || '');
    });

    editLoanForm.on('submit', function(event) {
        event.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            url: `/api/loans/${editLoanId.val()}`,
            method: 'PUT',
            data: formData,
            dataType: 'json',
            success: function(response) {
                alert('Loan updated successfully');
                editLoanModal.modal('hide');
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error('Error updating loan:', error);
                alert('Failed to update loan');
            }
        });
    });
});
</script>

@endpush
@endsection