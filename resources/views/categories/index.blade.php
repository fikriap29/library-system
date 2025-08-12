@extends('layouts.app')

@section('title', 'Categories List')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Categories List</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Categories</h6>
        <button type="button" class="btn btn-success float-end me-2" data-toggle="modal" data-target="#addCategoryModal">
            <i class="fas fa-solid fa-plus"></i> Add Category
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="Table_Category" class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addCategoryForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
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

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editCategoryForm">
                    <input type="hidden" id="editCategoryId" name="id">
                    <div class="mb-3">
                        <label for="editName" class="form-label">Category Name<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="editName" name="name" required>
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
<!-- Script Read Category  -->
<script>
    $(document).ready(function(){
        $('#Table_Category').DataTable({
            processing: true,
            serverSide: false, 
            ajax: {
                url: '/api/categories',
                type: 'GET',
                dataSrc: function(json) {
                    return json.data_categories || [];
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
                { data: 'name', className: 'text-center', defaultContent: '' },
                {
                    data: null,
                    className: 'text-center',
                    render: function(data) {
                        return `
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editCategoryModal"
                                data-id="${data.id}"
                                data-name="${data.name || ''}">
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


<!-- Script Add Category -->
<script>
    $(document).ready(function(){
        const addCatForm = $('#addCategoryForm');
        const addCatModal = $('#addCategoryModal');

        addCatForm.on('submit', function(e) {
            e.preventDefault(); 
            const formData = $(this).serialize();

            $.ajax({
                url: '/api/categories',
                method: 'POST',
                data: formData,
                success: function(response) {
                    alert('Category created successfully');
                    addCatModal.modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error adding category:', error);
                    alert('Failed to add category');
                }
            });
        });
    })
</script>

<!-- Script Edit Category -->
<script>
    $(document).ready(function() {
        const editCatForm = $('#editCategoryForm');
        const editCatModal = $('#editCategoryModal');  
        
        $('#Table_Category').on('click', '.btn-warning', function() {
            const catId = $(this).data('id');
            const catName = $(this).data('name');

            $('#editCategoryId').val(catId);
            $('#editName').val(catName);
        });

        editCatForm.on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();
            const catId = $('#editCategoryId').val();

            $.ajax({
                url: `/api/categories/${catId}`,
                method: 'PUT',
                data: formData,
                success: function(response) {
                    alert('Category updated successfully');
                    editCatModal.modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating category:', error);
                    alert('Failed to update category');
                }
            });
        });
    });
</script>

<!-- Script Delete Category -->
<script>
    function confirmDelete(catId) {
        if (confirm('Are you sure you want to delete this category?')) {
            $.ajax({
                url: `/api/categories/${catId}`,
                method: 'DELETE',
                success: function(response) {
                    alert('Category deleted successfully');
                    location.reload();
                    loadCategories();
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting category:', error);
                    alert('Failed to delete category');
                }
            });
        }
    }
</script>
@endpush
@endsection