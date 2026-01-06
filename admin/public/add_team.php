<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <?php include 'navbar.php'; ?>
        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Add Team Member</h1>

            <?php
            include '../../db.connection/db_connection.php';

            if (isset($_POST['upload_team'])) {
                $file = $_FILES['team_file'];

                // 1. Set specific target directory
                $target_dir = "../uploads/gallery/team/";
                
                // 2. Create directory if it doesn't exist
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }

                // 3. Prepare unique filename
                $file_ext = pathinfo($file["name"], PATHINFO_EXTENSION);
                $db_filename = uniqid('team_') . '.' . $file_ext; 
                $target_file = $target_dir . $db_filename;

                // 4. Move file and Save to DB
                if (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // We only save the filename as requested
                    $sql = "INSERT INTO team_table (image_path) VALUES ('$db_filename')";
                    
                    if ($conn->query($sql)) {
                        echo '<div class="alert alert-success">Team member photo added successfully!</div>';
                    } else {
                        echo '<div class="alert alert-danger">Database Error: ' . $conn->error . '</div>';
                    }
                } else {
                    echo '<div class="alert alert-danger">Error moving file. Please check folder permissions.</div>';
                }
            }
            ?>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Upload Team Image</h6>
                </div>
                <div class="card-body">
                    <form action="add_team.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-group">
                            <label>Team Member Photo</label>
                            <div class="custom-file">
                                <input type="file" name="team_file" class="custom-file-input" id="teamFile" accept="image/*" required>
                                <label class="custom-file-label" for="teamFile">Choose image...</label>
                            </div>
                            <small class="form-text text-muted">Supported formats: JPG, PNG, WEBP.</small>
                        </div>

                        <button type="submit" name="upload_team" class="btn btn-primary btn-block">
                            Add to Team
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</div>

<script>
    // To show the name of the file in the custom file input label
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("teamFile").files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
</script>