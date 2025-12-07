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
    <title>Admin Panel - Amenities</title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container-fluid" id="main-content">
                
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="fw-bold">AMENITIES MANAGEMENT</h3>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-success shadow-none" data-bs-toggle="modal" data-bs-target="#addAmenityModal">
                    <i class="bi bi-plus-lg me-1"></i> Add Amenity
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-body p-4">
            
                <!-- Amenities Table -->
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table custom-table" id="amenities-table">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Image</th>
                                <th scope="col">Name</th>
                                <th scope="col">Price</th>
                                <th scope="col">Description</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $q = "SELECT * FROM `amenities` ORDER BY `id` DESC";
                                $data = mysqli_query($con,$q);
                                $i=1;

                                if(mysqli_num_rows($data) == 0) {
                                    echo '<tr><td colspan="6" class="text-center text-muted py-4">No amenities found. Click "Add Amenity" to create one.</td></tr>';
                                } else {
                                    while($row = mysqli_fetch_assoc($data)){
                                        // Check if it's a new upload or old image
                                        if(strpos($row['icon'], 'IMG_') === 0) {
                                            $img_src = '../images/amenities/' . $row['icon'];
                                        } else {
                                            $img_src = '../img/photos/' . $row['icon'];
                                        }
                                        echo<<<query
                                            <tr class="align-middle">
                                                <td>$i</td>
                                                <td><img src="$img_src" width="80" class="rounded" onerror="this.src='../img/placeholder.jpg'"></td>
                                                <td><strong>{$row['name']}</strong></td>
                                                <td>₱{$row['price']}</td>
                                                <td style="max-width: 250px;">{$row['description']}</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <button class="btn btn-primary btn-sm" onclick="editAmenity({$row['id']})" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn btn-danger btn-sm" onclick="deleteAmenity({$row['id']}, '{$row['name']}')" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        query;
                                        $i++;
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <!-- Add Amenity Modal -->
    <div class="modal fade" id="addAmenityModal" tabindex="-1" aria-labelledby="addAmenityModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAmenityModalLabel"><i class="bi bi-plus-circle me-2"></i>Add New Amenity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="add-amenity-form" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Amenity Name</label>
                            <input type="text" name="name" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" name="price" class="form-control shadow-none" required min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="desc" class="form-control shadow-none" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="icon" class="form-control shadow-none" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Add Amenity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Amenity Modal -->
    <div class="modal fade" id="editAmenityModal" tabindex="-1" aria-labelledby="editAmenityModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAmenityModalLabel"><i class="bi bi-pencil me-2"></i>Edit Amenity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="edit-amenity-form" enctype="multipart/form-data">
                    <input type="hidden" name="amenity_id" id="edit-amenity-id">
                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <img id="edit-amenity-preview" src="" class="rounded" style="max-width: 150px; max-height: 150px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amenity Name</label>
                            <input type="text" name="name" id="edit-amenity-name" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" name="price" id="edit-amenity-price" class="form-control shadow-none" required min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="desc" id="edit-amenity-desc" class="form-control shadow-none" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Image (optional)</label>
                            <input type="file" name="icon" class="form-control shadow-none" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php'); ?>

    <script>
        // Add Amenity Form Submit
        document.getElementById('add-amenity-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let formData = new FormData(this);
            formData.append('add_amenity', '1');
            
            let xhr = new XMLHttpRequest();
            xhr.open('POST', '../ajax/amenities_crud.php', true);
            
            xhr.onload = function() {
                if(this.responseText == '1') {
                    alert('Amenity added successfully!');
                    location.reload();
                } else if(this.responseText == 'inv_img') {
                    alert('Invalid image format. Please use JPG, PNG, or WEBP.');
                } else if(this.responseText == 'inv_size') {
                    alert('Image size too large. Maximum 2MB allowed.');
                } else if(this.responseText == 'upd_failed') {
                    alert('Failed to upload image.');
                } else {
                    alert('Failed to add amenity: ' + this.responseText);
                }
            };
            
            xhr.send(formData);
        });

        // Edit Amenity - Load Data
        function editAmenity(id) {
            let xhr = new XMLHttpRequest();
            xhr.open('POST', '../ajax/amenities_crud.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                try {
                    let data = JSON.parse(this.responseText);
                    if(data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    
                    document.getElementById('edit-amenity-id').value = data.id;
                    document.getElementById('edit-amenity-name').value = data.name;
                    document.getElementById('edit-amenity-price').value = data.price;
                    document.getElementById('edit-amenity-desc').value = data.description;
                    document.getElementById('edit-amenity-preview').src = data.icon_path;
                    
                    let modal = new bootstrap.Modal(document.getElementById('editAmenityModal'));
                    modal.show();
                } catch(e) {
                    alert('Error loading amenity data');
                }
            };
            
            xhr.send('get_amenity=1&amenity_id=' + id);
        }

        // Edit Amenity Form Submit
        document.getElementById('edit-amenity-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let formData = new FormData(this);
            formData.append('edit_amenity', '1');
            
            let xhr = new XMLHttpRequest();
            xhr.open('POST', '../ajax/amenities_crud.php', true);
            
            xhr.onload = function() {
                if(this.responseText == '1') {
                    alert('Amenity updated successfully!');
                    location.reload();
                } else if(this.responseText == 'inv_img') {
                    alert('Invalid image format. Please use JPG, PNG, or WEBP.');
                } else if(this.responseText == 'inv_size') {
                    alert('Image size too large. Maximum 2MB allowed.');
                } else if(this.responseText == 'upd_failed') {
                    alert('Failed to upload image.');
                } else {
                    alert('Failed to update amenity: ' + this.responseText);
                }
            };
            
            xhr.send(formData);
        });

        // Delete Amenity
        function deleteAmenity(id, name) {
            if(confirm('Are you sure you want to delete "' + name + '"? This action cannot be undone!')) {
                let xhr = new XMLHttpRequest();
                xhr.open('POST', '../ajax/amenities_crud.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                
                xhr.onload = function() {
                    if(this.responseText == '1') {
                        alert('Amenity deleted successfully!');
                        location.reload();
                    } else {
                        alert('Failed to delete amenity: ' + this.responseText);
                    }
                };
                
                xhr.send('rem_amenity=' + id);
            }
        }
    </script>
</body>
</html>
