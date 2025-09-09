<?php



require_once('../app.php');
use shop\Classes\Helpers\Img;


if(!$request->has('id')){
    $request->redirect('../index.php');
}
$productId=$request->get('id');
$deletedProduct= $product ->getOne($productId);
if(!$deletedProduct){

    $request->redirect('../index.php');
    $session->push('error','product not found');
}

if($product->delete($productId)){
    $session->set('success','product deleted successfully');
    Img::removeOld('../images',$deletedProduct['img']);
}else{
    $session->push('error','failed to delete');
}
$request->redirect('../index.php');

