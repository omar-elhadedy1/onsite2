<?php include "./include/Admin_header.php" ?>
<?php include "./include/Admin_nav.php" ?>
<?php include "./include/Admin_sidebar.php" ?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <?php include("../inc/config.php") ?>


    <div class="container mt-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">
                <i class="bi bi-speedometer2"></i> Categories
            </h1>
        </div>

        <div class="d-flex">
            <div class="col-md-12 col-lg-6">

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white text-center">
                        <h5 class="card-title">Add New Category</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="Name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">password</label>
                                <input type="text" class="form-control" name="password">
                            </div>
                            <button name="btn_add" class="btn btn-primary w-100">Add New Category</button>
                        </form>

                        <?php
                        if (isset($_POST['btn_add'])) {
                            $name = $_POST['name'];
                            $password = $_POST['password'];
                            $stmt = $pdo->prepare("INSERT INTO users(name, password) VALUES (?,?)");
                            $stmt->execute([$name, $password]);
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php

            if (isset($_GET["update"])):
                $id = $_GET["update"];
                $stmt = $pdo->query("SELECT * FROM users where id=$id");
                foreach ($stmt as $category):

            ?>

                    <div class="col-md-12 col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-white text-center">
                                <h5 class="card-title">Update New Category</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label for="Name" class="form-label">Name</label>
                                        <input type="text" class="form-control" value="<?= $category["name"] ?>" name="name">
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">password</label>
                                        <input type="text" class="form-control" value="<?= $category["password"] ?>" name="password">
                                    </div>
                                    <button name="btn_update" class="btn btn-warning w-100">Update Category</button>
                                </form>
                                <?php
                                if (isset($_POST["btn_update"])) {
                                    $name = $_POST['name'];
                                    $password = $_POST['password'];
                                    $stmt = $pdo->prepare("UPDATE `users` SET `name`=?,`password`=? WHERE id=?");
                                    $stmt->execute([$name, $password , $id]);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="py-4">
            <table class="table table-dark table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created_at</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $categories = $pdo->query("SELECT * FROM users");
                    foreach ($categories as $category) {
                    ?>
                        <tr>
                            <td><?= $category['id'] ?></td>
                            <td><?= $category['name'] ?></td>
                            <td><?= $category['password'] ?></td>
                            <td><?= $category['created_at'] ?></td>
                            <td>
                                <a href="categoury.php?update=<?= $category['id'] ?>" class="btn btn-warning">Update</a>
                                <a href="#" class="btn btn-primary">Show</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php include("./include/Admin_footer.php") ?>