<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <?php include 'navbar.php'; ?>
        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Manage Team Members</h1>

            <?php
            include '../../db.connection/db_connection.php';

            // --- DELETE LOGIC ---
            if (isset($_GET['delete_id'])) {
                $id = $_GET['delete_id'];

                // 1. Get the filename from DB first to delete the physical file
                $stmt = $conn->prepare("SELECT image_path FROM team_table WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
                    $file_to_delete = "../uploads/gallery/team/" . $row['image_path'];

                    // 2. Delete the physical file from the folder
                    if (file_exists($file_to_delete)) {
                        unlink($file_to_delete);
                    }

                    // 3. Delete the record from the database
                    $del_sql = "DELETE FROM team_table WHERE id = $id";
                    if ($conn->query($del_sql)) {
                        echo '<div class="alert alert-success">Member deleted successfully!</div>';
                    }
                }
            }
            ?>

            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Team Members List</h6>
                    <a href="add_team.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Add New</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Photo</th>
                                    <th>Filename</th>
                                    <th>Uploaded At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $team_list = $conn->query("SELECT * FROM team_table ORDER BY id DESC");
                                if ($team_list->num_rows > 0) {
                                    $sn = 1; // Initialize the Serial Number counter
                                    while ($member = $team_list->fetch_assoc()) {
                                        echo "<tr>
                            <td>{$sn}</td> <td><img src='../uploads/gallery/team/{$member['image_path']}' style='width: 80px; height: auto; border-radius: 5px;'></td>
                            <td>{$member['image_path']}</td>
                            <td>{$member['uploaded_at']}</td>
                            <td>
                                <a href='manage_team.php?delete_id={$member['id']}' 
                                   class='btn btn-danger btn-sm' 
                                   onclick='return confirm(\"Are you sure you want to delete this member?\")'>
                                   <i class='fas fa-trash'></i> Delete
                                </a>
                            </td>
                          </tr>";
                                        $sn++; // Increment the counter for the next row
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No team members found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</div>