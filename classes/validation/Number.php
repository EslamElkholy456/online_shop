<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class Number implements ValidationInterface{

    public function validate($name, $value){
        
        $msg='';
        if(!is_numeric($value)){
            $msg= "$name must be valid numbers ";
        }
        return $msg;
    }


}