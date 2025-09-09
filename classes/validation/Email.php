<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class Email implements ValidationInterface{

    public function validate($name, $value){
        
        $msg='';
        if(!filter_var($value, FILTER_VALIDATE_EMAIL)){
            $msg= "$name must be a valid email";
        }
        return $msg;
    }


}