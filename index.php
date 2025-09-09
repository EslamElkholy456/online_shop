<?php include 'inc/header.php';
use shop\classes\helpers\Str;
 $products=$product->getAll(); 
?>
<div class="container my-5">
<?php if(!empty($products)): ?>

    <?php include 'inc\messages.php'; ?>

    <div class="row">
        <?php foreach($products as $p): ?>
    <div class="col-lg-4 mb-3">
            <div class="card">
            <img src="images/<?= $p['img']; ?>" class="card-img-top">
            <div class="card-body">
            <h5 class="card-title"><?= $p['name']; ?></h5>
            <p class="text-muted"><?= $p['price']; ?> EGP</p>
            <p class="card-text"><?= Str::limit($p['desc']); ?></p>
            <a href="show.php?id=<?= $p['id']; ?>" class="btn btn-primary">Show</a>

            <a href="edit.php?id=<?= $p['id']; ?>" class="btn btn-info">Edit</a>
            <a href="handlers/delete.php?id=<?= $p['id']; ?>" class="btn btn-danger">Delete</a>

            </div>
        </div>
        
    </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="alert alert-danger">No products found</div>
    <?php endif; ?>

</div>



<?php include 'inc/footer.php'; ?>