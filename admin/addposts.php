<?php include "./include/Admin_header.php" ?>
<?php include "./include/Admin_nav.php" ?>
<?php include "./include/Admin_sidebar.php" ?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <?php include("../inc/config.php") ?>


    <div class="col-md-10">
        <h1 class="text-dark p-5">Add new posts</h1>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="Name" class="form-label">Name</label>
                <input type="text" class="form-control"  name="name">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">description</label>
                <input type="text" class="form-control" name="description">
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">image</label>
                <input type="file" class="form-control" name="image">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">carwgories namw</label>
                <select name="category_id">
                    <?php 
                    $stmt=$pdo->prepare(("SELECT * FROM users "));
                    $stmt->execute();
                    $category=$stmt->fetchAll();
                    foreach($category as $cat){?>
                        
                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    
                    <?php }  ?>
                </select>
            </div>
            <button name="btn_update" class="btn btn-warning w-100">Update Category</button>
        </form>
        <?php
        if($_SERVER['REQUEST_METHOD']=="POST"){
            $name=$_POST['name'];
            $description=$_POST['description'];
            $image=$_FILES['image']['name'];
            $category_id=$_POST['category_id'];

            // echo $category_id;

            if($image){
                $targetpath="../uploads/";
                $targetfile=$targetpath.basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'],$targetfile);
                $stmt=$pdo->prepare("INSERT INTO `posts`( `title`, `content`, `image`, `cat_id`) VALUES (?,?,?,?)");
                $stmt->execute([$name,$description,$image,$category_id]);
            }
        }
        
        ?>
    </div>
    <?php include("./include/Admin_footer.php") ?>