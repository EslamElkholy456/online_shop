<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class MinLength implements ValidationInterface{
    private $minLength;
    public function __construct($minLength){
        $this->minLength = $minLength;
    }
    public function validate($name, $value){
        
        $msg='';
        if(strlen($value) < $this->minLength){
            $msg= "$name must be at least $this->minLength characters";
        }
        return $msg;
    }


}