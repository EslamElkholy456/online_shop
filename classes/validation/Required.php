<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class Requiered implements ValidationInterface{

    public function validate($name, $value){
        $value = trim(htmlspecialchars($value));
        $msg='';
        if(empty($value)){
            $msg= "$name is requierd";
        }
        return $msg;
    }


}