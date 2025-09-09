<?php 



require_once '../app.php';
use shop\Classes\Helpers\Img;

if($request->isPost()){
    $name = $request->post('name');
    $desc = $request->post('desc');
    $price = $request->post('price');
    $img =$request->file('img');
    $image= new Img($img);

    $validator->rules('name' ,$name,['required','str','mi:3','max:50']);
    $validator->rules('desc' ,$desc,['required','str','max:1000','mi:3']);
    $validator->rules('price' ,$price,['required','number']);
    $validator->rules('image' ,$img['name'],['required','img']);
    if($validator->errors){
        $session->set('errors',$validator->errors);
        $request->redirect('../add.php');
    }

    if($product->add($name, $price, $desc, $image->newName)){
        $image->store('../images');
        $session->set('success','product added successfully');
        $request->redirect('../index.php');
    }else{
        $session->push('error','failed to add product');
        $request->redirect('../add.php');
    }
}else{
    $request->redirect('../add.php');
}