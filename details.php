<?php
include_once("./inc/data.php");
$id = $_GET['id'];
$book = $books[$id];
$title= "details of  " .  $book['title'];
$about= $title ; 
include_once("./inc/header.php");
?>

<div class="container d-flex justify-content-center align-items-center mt-4">
    <div class="card text-center h-100" style="max-width: 430px;">
        <img class="card-img-top img-fluid h-75 w-75 m-auto mt-2" src="<?php echo $book['image']; ?>" alt="img" />
        <div class="card-body">
            <h3 class="card-title"><?php echo $book['title']; ?></h3>
            <h5 class="card-title fw-bold"><?php echo $book['author']; ?></h5>
            <p class="card-text"><?php echo $book['description']; ?></p>
            <a href="index.php" class="btn btn-outline-primary w-100 p-2">Back</a>
        </div>
    </div>
</div>


<?php include_once("./inc/footer.php")  ?>