<?php 
use shop\classes\product;
require_once 'classes/product.php';
$product=new product();

foreach($product->getAll() as $p){
    echo "<br>";
    echo $p['name'];
    echo "<br>";
}
