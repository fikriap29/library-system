@extends('layouts.app')

@section('title', 'Users List')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Users List</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Users</h6>
        <button type="button" class="btn btn-success float-end me-2" data-toggle="modal" data-target="#addUserModal">
            <i class="fas fa-solid fa-plus"></i> Add User
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="Table_User" class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email<span style="color:red;">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password<span style="color:red;">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address<span style="color:red;">*</span></label>
                        <textarea class="form-control" id="address" name="address"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role<span style="color:red;">*</span></label>
                        <select class="form-control" id="role" name="role">
                            <option value="" disabled selected>Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="librarian">Librarian</option>
                            <option value="member">Member</option>
                        </select>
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

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">      
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" id="editUserId" name="id">
                    <div class="mb-3">
                        <label for="editName" class="form-label">Name<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="editName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email<span style="color:red;">*</span></label>
                        <input type="email" class="form-control" id="editEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="editOldPassword" class="form-label">Old Password</label>
                        <input type="password" class="form-control" id="editOldPassword" name="old_password" placeholder="Enter current password if changing">
                    </div>
                    <div class="mb-3">
                        <label for="editNewPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="editNewPassword" name="password" placeholder="Enter new password">
                    </div>
                    <div class="mb-3">
                        <label for="editPhone" class="form-label">Phone<span style="color:red;">*</span></label>
                        <input type="text" class="form-control" id="editPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="editAddress" class="form-label">Address<span style="color:red;">*</span></label>
                        <textarea class="form-control" id="editAddress" name="address"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editRole" class="form-label">Role<span style="color:red;">*</span></label>
                        <select class="form-control" id="editRole" name="role">
                            <option value="" disabled selected>Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="librarian">Librarian</option>
                            <option value="member">Member</option>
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
<!-- Script Read User -->
<script>
    $(document).ready(function () {
        function capitalizeRole(role) {
            if (!role) return '';
            return role.charAt(0).toUpperCase() + role.slice(1);
        }

        $('#Table_User').DataTable({
            processing: true,
            serverSide: false, 
            ajax: {
                url: '/api/users',
                type: 'GET',
                dataSrc: function(json) {
                    return json.data_users || [];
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
                { data: 'email', className: 'text-center', defaultContent: '' },
                { data: 'phone', className: 'text-center', defaultContent: '' },
                { data: 'address', className: 'text-center', defaultContent: '' },
                { 
                    data: 'role', 
                    className: 'text-center',
                    render: function(data, type, row) {
                        return capitalizeRole(data);
                    },
                    defaultContent: ''
                },
                {
                    data: null,
                    className: 'text-center',
                    render: function(data) {
                        return `
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editBookModal"
                                data-id="${data.id}"
                                data-name="${data.name || ''}"
                                data-email="${data.email || ''}"
                                data-phone="${data.phone || ''}"
                                data-address="${data.address || ''}"
                                data-role="${data.role || ''}">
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

<!-- Script Add User -->
<script>
    $(document).ready(function(){
        const addUserForm = $('#addUserForm');
        const addUserModal = $('#addUserModal');

        addUserForm.on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: '/api/users',
                method: 'POST',
                data: formData,
                success: function(response) {
                    alert('User created successfully');
                    addUserModal.modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error adding user:', xhr.responseJSON);
                    let message = 'Failed to add user';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        if (typeof xhr.responseJSON.message === 'object') {
                            message = Object.values(xhr.responseJSON.message).flat().join('\n');
                        } else {
                            message = xhr.responseJSON.message;
                        }
                    }
                    alert(message);
                }

            });
        });
    })
</script>

<!-- Script Edit User -->
<script>
    $(document).ready(function() {
        const editUserForm = $('#editUserForm');
        const editUserModal = $('#editUserModal');

        $('#Table_User').on('click', '.btn-warning', function() {
            const userId = $(this).data('id');
            const userName = $(this).data('name');
            const userEmail = $(this).data('email');
            const userPhone = $(this).data('phone');
            const userAddress = $(this).data('address');
            const userRole = $(this).data('role');

            $('#editUserId').val(userId);
            $('#editName').val(userName);
            $('#editEmail').val(userEmail);

            $('#editPassword').val('');
            $('#editPasswordConfirmation').val(''); 

            $('#editPhone').val(userPhone);
            $('#editAddress').val(userAddress);
            $('#editRole').val(userRole);

            editUserModal.modal('show');
        });

        editUserForm.on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: `/api/users/${$('#editUserId').val()}`,
                method: 'PUT',
                data: formData,
                success: function(response) {
                    alert('User updated successfully');
                    editUserModal.modal('hide');
                    location.reload();
                },
                error: function(xhr) {
                    console.error('Error updating user:', xhr.responseJSON);
                    let message = 'Failed to update user';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        if (typeof xhr.responseJSON.message === 'object') {
                            message = Object.values(xhr.responseJSON.message).flat().join('\n');
                        } else {
                            message = xhr.responseJSON.message;
                        }
                    }
                    alert(message);
                }
            });
        });
    });
</script>

<!-- Script Delete User -->
<script>
    function confirmDelete(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
            $.ajax({
                url: `/api/users/${userId}`,
                method: 'DELETE',
                success: function(response) {
                    alert('User deleted successfully');
                    location.reload();
                    loadUsers();
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting user:', error);
                    alert('Failed to delete user');
                }
            });
        }
    }
</script>

@endpush
@endsection
