<?php
include "header.php";
?>
<?php

if (isset($_POST['submit'])) {


    $filename = $_FILES['fileupload']['name'];
    $tempname = $_FILES['fileupload']['tmp_name'];


    $folder = "uploads/" . $filename;

    if (move_uploaded_file($tempname, $folder)) {
        echo "Image uploaded successfully.";
    } else {
        echo "Upload failed.";
    }
}

?>
<main>
    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3">
        <div class="container-fluid justify-content-center">
            <a class="navbar-brand text-white" href="#">Settings</a>
        </div>
    </nav>
    <div>
        <div class="row g-0">
            <div style="min-height: 100vh;" class="col-md-3 bg-dark border-end ">
                <div class="p-4">
                    <h6 class="mb-4 text-white text-uppercase">
                        Settings Menu
                    </h6>
                    <div class="nav flex-column gap-5">
                        <a href="#" class="nav-link active">Profile</a>
                        <a href="#" class="nav-link text-dark">Mail Settings</a>
                        <a href="#" class="nav-link text-dark">Mail Settings</a>
                        <a href="#" class="nav-link">Upload Settings</a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="d-flex">
                    <div class="col-2">
                        <img src="img/98681.jpg" class="w-50 rounded-circle" alt="">
                    </div>
                    <div class="col-6">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="file" name="fileupload" id="fileupload">
                            <input type="submit" value="upload image" name="submit" id="">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</main>
<?php
include "footer.php";
?>