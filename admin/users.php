<?php
    require('inc/essentials.php');
    require('../tala-backend/db_config.php');
    adminLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Users</title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container-fluid" id="main-content">
                
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="fw-bold">USERS MANAGEMENT</h3>
            <div class="card gradient-purple text-white border-0 shadow-sm p-2 px-3 d-inline-block">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0 me-2">
                        <?php 
                            $q = "SELECT COUNT(*) AS `count` FROM `user_cred`";
                            $res = mysqli_query($con,$q);
                            $data = mysqli_fetch_assoc($res);
                            echo $data['count'];
                        ?>
                    </h5>
                    <small>Total Users</small>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-body p-4">
            
                <!-- Search and Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="search-input" class="form-control border-start-0 shadow-none" placeholder="Search by name, email, or phone...">
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-outline-secondary btn-sm shadow-none" onclick="filterStatus('all')">
                            <i class="bi bi-funnel"></i> All
                        </button>
                        <button class="btn btn-outline-success btn-sm shadow-none" onclick="filterStatus('active')">
                            <i class="bi bi-check-circle"></i> Active
                        </button>
                        <button class="btn btn-outline-danger btn-sm shadow-none" onclick="filterStatus('inactive')">
                            <i class="bi bi-x-circle"></i> Inactive
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table custom-table" id="users-table">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone No.</th>
                                <th scope="col">Location</th>
                                <th scope="col">DOB</th>
                                <th scope="col">Status</th>
                                <th scope="col">Registered</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $q = "SELECT * FROM `user_cred` ORDER BY `id` DESC";
                                $data = mysqli_query($con,$q);
                                $i=1;

                                while($row = mysqli_fetch_assoc($data)){
                                    $status_badge = "<span class='badge bg-success'>Active</span>";
                                    $status_class = "active";
                                    $toggle_btn = "<button class='btn btn-danger btn-sm' onclick='toggleStatus({$row['id']}, 0)' title='Deactivate'>
                                                    <i class='bi bi-x-circle'></i>
                                                  </button>";
                                    
                                    if($row['status']==0){
                                        $status_badge = "<span class='badge bg-danger'>Inactive</span>";
                                        $status_class = "inactive";
                                        $toggle_btn = "<button class='btn btn-success btn-sm' onclick='toggleStatus({$row['id']}, 1)' title='Activate'>
                                                        <i class='bi bi-check-circle'></i>
                                                      </button>";
                                    }

                                    $date = date("d M Y",strtotime($row['datentime']));

                                    echo<<<query
                                        <tr class="user-row" data-status="$status_class" data-search="{$row['name']} {$row['email']} {$row['phonenum']}">
                                            <td>$i</td>
                                            <td><strong>{$row['name']}</strong></td>
                                            <td>{$row['email']}</td>
                                            <td>{$row['phonenum']}</td>
                                            <td>{$row['address']} | {$row['pincode']}</td>
                                            <td>{$row['dob']}</td>
                                            <td>$status_badge</td>
                                            <td>$date</td>
                                            <td>
                                                <div class="user-actions">
                                                    $toggle_btn
                                                    <button class="btn btn-info btn-sm" onclick="viewUser({$row['id']})" title="View Details">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" onclick="deleteUser({$row['id']}, '{$row['name']}')" title="Delete User">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    query;
                                    $i++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <!-- User Details Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">User Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="user-details">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php'); ?>

    <script>
        // Search functionality
        document.getElementById('search-input').addEventListener('keyup', function() {
            let searchTerm = this.value.toLowerCase();
            let rows = document.querySelectorAll('.user-row');
            
            rows.forEach(row => {
                let searchData = row.getAttribute('data-search').toLowerCase();
                if(searchData.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter by status
        function filterStatus(status) {
            let rows = document.querySelectorAll('.user-row');
            
            rows.forEach(row => {
                if(status === 'all') {
                    row.style.display = '';
                } else {
                    let rowStatus = row.getAttribute('data-status');
                    if(rowStatus === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        }

        // Toggle user status
        function toggleStatus(userId, newStatus) {
            if(confirm('Are you sure you want to change this user\'s status?')) {
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "../ajax/users_crud.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                
                xhr.onload = function() {
                    if(this.responseText == '1') {
                        alert('Status updated successfully!');
                        location.reload();
                    } else {
                        alert('Failed to update status: ' + this.responseText);
                    }
                };
                
                xhr.send("toggle_status=1&user_id=" + userId + "&status=" + newStatus);
            }
        }

        // View user details
        function viewUser(userId) {
            let modal = new bootstrap.Modal(document.getElementById('userModal'));
            modal.show();
            
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "../ajax/users_crud.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            
            xhr.onload = function() {
                document.getElementById('user-details').innerHTML = this.responseText;
            };
            
            xhr.send("view_user=1&user_id=" + userId);
        }
        
        // Delete user
        function deleteUser(userId, userName) {
            if(confirm('Are you sure you want to delete user "' + userName + '"? This action cannot be undone!')) {
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "../ajax/users_crud.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                
                xhr.onload = function() {
                    if(this.responseText == '1') {
                        alert('User deleted successfully!');
                        location.reload();
                    } else {
                        alert('Failed to delete user: ' + this.responseText);
                    }
                };
                
                xhr.send("delete_user=1&user_id=" + userId);
            }
        }
    </script>
</body>
</html>
