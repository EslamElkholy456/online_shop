<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class Str implements ValidationInterface{

    public function validate($name, $value){
        
        $msg='';
        
        if(!preg_match('/^[a-zA-Z]+$/', $value)){
            $msg= "$name must contain letters and spaces only";
        }
        return $msg;
    }


}