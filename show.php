<?php include 'inc/header.php';
if(!$request->has('id')){
    $request->redirect('index.php');
}
$productId=$request->get('id');
$product= $product ->getOne($productId);
if(!$product){
    $request->redirect('index.php');
}


?>




<div class="container my-5">

    <div class="row">


    <div class="col-lg-6">
            <img src="images/<?= $product['img'] ?>" class="card-img-top">
            </div>
            <div class="col-lg-6">
            <h5 ><?= $product['name'] ?></h5>
            <p class="text-muted">Price:<?= $product['price'] ?> EGP</p>
            <p><?= $product['desc'] ?></p>
            <a href="index.php" class="btn btn-primary">Back</a>
            <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-info">Edit</a>
            <a href="handlers/delete.php?id=<?= $product['id'] ?>" class="btn btn-danger">Delete</a>
        </div>
        
    </div>
</div>



<?php include 'inc/footer.php'; ?>