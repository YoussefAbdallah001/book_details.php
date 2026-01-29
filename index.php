<?php
$about="Home";
include_once('./inc/header.php');
include_once('./inc/data.php');
?>


<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div id="libraryCarousel" class="carousel slide mb-4 mx-auto" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php 
                        for($i=1;$i<=2;$i++):?>
                            
                            <div class="carousel-item <?php if($i==1){echo "active";} ?>">
                                <img src="./img/carosel_img_<?= $i ?>.jpg" class="d-block w-100 rounded" alt="Library 1">
                            </div>
                    
                    <?php endfor; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#libraryCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#libraryCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<h2 class="text-center mb-4">Featured Books</h2>
<div class="container">
    <div class="row">
        <?php foreach ($books as $book): ?>
            <div class="col-md-4 mb-4  text-center ">
                <div class="card h-100">
                    <img src="<?php echo $book['image']; ?>" class="card-img-top img-fluid h-75 w-75 m-auto mt-2" alt="img">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $book['title']; ?></h5>
                        <a href="details.php?id=<?php echo $book['id']; ?>" class="btn btn-primary p-2">Learn more</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
include_once('./inc/footer.php')
?>