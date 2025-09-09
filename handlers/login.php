<?php 



require_once '../app.php';


if($request->isPost()){
    $email = $request->post('email');
    $password = $request->post('password');
   

    $validator->rules('email' ,$email,['required','email']);
    $validator->rules('password' ,$password,['required']);
     if($validator->errors){
        $session->set('errors',$validator->errors);
        $request->redirect('../login.php');
    }

    if($admin->attempt($email, $password)){
      
        
        $request->redirect('../index.php');
    }else{
        $session->push('error','Invalid Email Or Password');
        $request->redirect('../login.php');
    }
}else{
    $request->redirect('../login.php');
}