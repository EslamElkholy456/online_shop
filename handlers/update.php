<?php 



require_once '../app.php';
use shop\Classes\Helpers\Img;

if($request->isPost()){

    if(!$request->has('id')){
        $request->redirect('../index.php');
    }
    $productId=$request->get('id');
    $selectedProduct= $product ->getOne($productId);
    if(!$selectedProduct){
        $request->redirect('../index.php');
    }

    $name = $request->post('name');
    $desc = $request->post('desc');
    $price = $request->post('price');
    $img =$request->file('img');
    if(empty($img['name'])){
        $imgName=$selectedProduct['img'];
    }else{
        $image= new Img($img);
        $imgName=$image->newName;
    }
    $image= new Img($img);

    $validator->rules('name' ,$name,['required','mi:3','max:50']);
    
    $validator->rules('price' ,$price,['required','number']);
    $validator->rules('desc' ,$desc,['required','max:1000','mi:3']);
    $validator->rules('image' ,$img['name'],['img']);
    if($validator->errors){
        $session->set('errors',$validator->errors);
        $request->redirect('../edit.php?id=' . $productId);
    }

    if($product->update($name, $price, $desc, $imgName , $productId)){
        if(!empty($img['name'])){
            $image->store('../images');
            $image->removeOld('../images',$selectedProduct['img']);
        }
        
        $session->set('success','product added successfully');
        
    }else{
        $session->push('error','failed to add product');
        
    }
    $request->redirect('../index.php');
}else{
    $request->redirect('../index.php');
}