<?php 

namespace shop\classes\Validation;
require_once 'ValidationInterface.php';


class MaxLength implements ValidationInterface{
    private $maxLength;
    public function __construct($maxLength){
        $this->maxLength = $maxLength;
    }
    public function validate($name, $value){
        
        $msg='';
        if(strlen($value) > $this->maxLength){
            $msg= "$name must be at Most $this->maxLength characters";
        }
        return $msg;
    }


}