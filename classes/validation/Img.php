<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class Img implements ValidationInterface{

    public function validate($name, $value){
        
        $msg='';
        if(empty($value)){
            return $msg;
        }
        $ext= pathinfo($value , PATHINFO_EXTENSION);
        $allowExt= ['jpg','png','gif','jpeg'];

        if(!in_array(strtolower($ext),$allowExt)){
            $msg= "$name must be a valid image ";
        }
        return $msg;
    }


}