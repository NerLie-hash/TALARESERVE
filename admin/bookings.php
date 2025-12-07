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
    <title>Admin Panel - Bookings</title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container-fluid" id="main-content">
                
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="fw-bold">BOOKINGS MANAGEMENT</h3>
            <div>
                <button class="btn btn-sm btn-primary shadow-none" onclick="loadBookings()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status Filter</label>
                        <select class="form-select shadow-none" id="status-filter" onchange="filterBookings()">
                            <option value="all">All Bookings</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Search</label>
                        <input type="text" class="form-control shadow-none" id="search-input" placeholder="Name, Email, Phone..." onkeyup="filterBookings()">
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="card border-0 shadow-none bg-transparent fade-in-up">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table custom-table" id="bookings-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Amenity</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Days</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Booked On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="bookings-data">
                            <tr>
                                <td colspan="11" class="text-center">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <?php require('inc/footer.php'); ?>

    <script>
        let allBookings = [];

        // Load all bookings
        function loadBookings() {
            console.log('Loading bookings...');
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/bookings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                console.log('Response status:', this.status);
                console.log('Response text:', this.responseText);
                
                if(this.status == 200) {
                    try {
                        allBookings = JSON.parse(this.responseText);
                        console.log('Parsed bookings:', allBookings);
                        displayBookings(allBookings);
                    } catch(e) {
                        console.error('JSON parse error:', e);
                        console.error('Response was:', this.responseText);
                        alert('Error loading bookings. Check console for details.');
                    }
                } else {
                    console.error('HTTP error:', this.status);
                    alert('Failed to load bookings. Status: ' + this.status);
                }
            }
            
            xhr.onerror = function() {
                console.error('Network error occurred');
                alert('Network error. Could not connect to server.');
            }

            xhr.send('get_all_bookings=1');
        }

        // Display bookings in table
        function displayBookings(bookings) {
            let tbody = document.getElementById('bookings-data');
            
            if(bookings.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="11" class="text-center text-muted">No bookings found</td>
                    </tr>
                `;
                return;
            }

            let html = '';
            bookings.forEach(booking => {
                let statusClass = 'status-' + booking.booking_status;
                let statusText = booking.booking_status.charAt(0).toUpperCase() + booking.booking_status.slice(1);
                
                html += `
                    <tr>
                        <td>#${booking.booking_id}</td>
                        <td>${booking.user_name}</td>
                        <td>
                            <small>${booking.user_email}</small><br>
                            <small>${booking.user_phone}</small>
                        </td>
                        <td>${booking.amenity_type}</td>
                        <td>${formatDate(booking.check_in)}</td>
                        <td>${formatDate(booking.check_out)}</td>
                        <td>${booking.total_days}</td>
                        <td>₱${parseFloat(booking.trans_amt).toLocaleString()}</td>
                        <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                        <td>${formatDateTime(booking.datentime)}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                ${booking.booking_status === 'pending' ? `
                                    <button class="btn btn-success" onclick="updateStatus(${booking.booking_id}, 'confirmed')" title="Confirm">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                ` : ''}
                                ${booking.booking_status !== 'cancelled' && booking.booking_status !== 'completed' ? `
                                    <button class="btn btn-danger" onclick="updateStatus(${booking.booking_id}, 'cancelled')" title="Cancel">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                ` : ''}
                                ${booking.booking_status === 'confirmed' ? `
                                    <button class="btn btn-secondary" onclick="updateStatus(${booking.booking_id}, 'completed')" title="Complete">
                                        <i class="bi bi-check2-all"></i>
                                    </button>
                                ` : ''}
                                <button class="btn btn-outline-danger" onclick="deleteBooking(${booking.booking_id})" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        // Filter bookings
        function filterBookings() {
            let statusFilter = document.getElementById('status-filter').value;
            let searchText = document.getElementById('search-input').value.toLowerCase();

            let filtered = allBookings.filter(booking => {
                let matchesStatus = statusFilter === 'all' || booking.booking_status === statusFilter;
                let matchesSearch = searchText === '' || 
                    booking.user_name.toLowerCase().includes(searchText) ||
                    booking.user_email.toLowerCase().includes(searchText) ||
                    booking.user_phone.includes(searchText) ||
                    booking.amenity_type.toLowerCase().includes(searchText);

                return matchesStatus && matchesSearch;
            });

            displayBookings(filtered);
        }

        // Update booking status
        function updateStatus(bookingId, status) {
            if(!confirm(`Are you sure you want to mark this booking as ${status}?`)) {
                return;
            }

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/bookings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if(this.responseText === 'success') {
                    alert('Booking status updated successfully!');
                    loadBookings();
                } else {
                    alert('Failed to update booking status!');
                }
            }

            xhr.send(`update_booking_status=1&booking_id=${bookingId}&status=${status}`);
        }

        // Delete booking
        function deleteBooking(bookingId) {
            if(!confirm('Are you sure you want to delete this booking? This action cannot be undone.')) {
                return;
            }

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/bookings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if(this.responseText === 'success') {
                    alert('Booking deleted successfully!');
                    loadBookings();
                } else {
                    alert('Failed to delete booking!');
                }
            }

            xhr.send(`delete_booking=1&booking_id=${bookingId}`);
        }

        // Format date
        function formatDate(dateString) {
            let date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        // Format datetime
        function formatDateTime(dateString) {
            let date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Load bookings on page load
        window.onload = function() {
            loadBookings();
        }
    </script>
</body>
</html>
