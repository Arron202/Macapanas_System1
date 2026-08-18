<?php
require_once "config/database.php";

// Fetch hotels
try {
    $stmt = $pdo->query("SELECT * FROM hotels ORDER BY id DESC");
    $hotels = $stmt->fetchAll();
} catch(PDOException $e) {
    $hotels = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🏨 Hotel Management System</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHotelModal">Add Hotel</button>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Hotel List</h2>
        <?php if(empty($hotels)): ?>
            <div class="alert alert-info">No hotels found. Add your first hotel!</div>
        <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Rating</th>
                    <th>Employee Manager</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($hotels as $hotel): ?>
                <tr>
                    <td><?= $hotel["id"] ?></td>
                    <td><?= htmlspecialchars($hotel["name"]) ?></td>
                    <td><?= htmlspecialchars($hotel["location"]) ?></td>
                    <td><?= $hotel["rating"] ?? 0 ?> ⭐</td>
                    <td id="manager_<?= $hotel["id"] ?>">
                        <?php 
                        if(!empty($hotel["employee_manager_id"])) {
                            // Updated to use /system2/ path
                            $ch = curl_init("http://nginx/system2/get_employee.php?id=" . $hotel["employee_manager_id"]);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                            $response = curl_exec($ch);
                            curl_close($ch);
                            $employee = json_decode($response, true);
                            echo htmlspecialchars($employee["name"] ?? "N/A");
                        } else {
                            echo "N/A";
                        }
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editHotel(<?= $hotel["id"] ?>)">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteHotel(<?= $hotel["id"] ?>)">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <!-- Add Hotel Modal -->
    <div class="modal fade" id="addHotelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="add_hotel.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Hotel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Hotel Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Rating</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5">
                        </div>
                        <div class="mb-3">
                            <label>Employee Manager</label>
                            <select name="employee_manager_id" class="form-control" id="employeeDropdown">
                                <option value="">Select Employee</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Hotel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Hotel Modal -->
    <div class="modal fade" id="editHotelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="update_hotel.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Hotel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label>Hotel Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Location</label>
                            <input type="text" name="location" id="edit_location" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Rating</label>
                            <input type="number" name="rating" id="edit_rating" class="form-control" step="0.1" min="0" max="5">
                        </div>
                        <div class="mb-3">
                            <label>Employee Manager</label>
                            <select name="employee_manager_id" class="form-control" id="edit_employeeDropdown">
                                <option value="">Select Employee</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Hotel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
    function loadEmployees() {
        $.ajax({
            // Updated to use /system2/ path
            url: "http://nginx/system2/get_employees.php",
            type: "GET",
            dataType: "json",
            timeout: 5000,
            success: function(data) {
                let options = '<option value="">Select Employee</option>';
                if(Array.isArray(data)) {
                    data.forEach(function(employee) {
                        options += `<option value="${employee.id}">${employee.name}</option>`;
                    });
                }
                document.getElementById("employeeDropdown").innerHTML = options;
                document.getElementById("edit_employeeDropdown").innerHTML = options;
            },
            error: function() {
                console.log("Could not load employees from System 2");
            }
        });
    }

    $(document).ready(function() {
        loadEmployees();
        $("#hotelsTable").DataTable();
    });

    function editHotel(id) {
        $.ajax({
            url: "get_hotel.php?id=" + id,
            type: "GET",
            dataType: "json",
            success: function(data) {
                document.getElementById("edit_id").value = data.id;
                document.getElementById("edit_name").value = data.name;
                document.getElementById("edit_location").value = data.location;
                document.getElementById("edit_rating").value = data.rating;
                document.getElementById("edit_employeeDropdown").value = data.employee_manager_id;
                var myModal = new bootstrap.Modal(document.getElementById("editHotelModal"));
                myModal.show();
            }
        });
    }

    function deleteHotel(id) {
        if(confirm("Are you sure you want to delete this hotel?")) {
            window.location.href = "delete_hotel.php?id=" + id;
        }
    }
    </script>
</body>
</html>
