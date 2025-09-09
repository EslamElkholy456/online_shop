<?php 
namespace shop\Classes\Validation;

require_once 'Email.php';
require_once 'Img.php';
require_once 'MaxLength.php';
require_once 'MinLength.php';
require_once 'Number.php';
require_once 'Str.php';
require_once 'Required.php';
require_once 'ValidationInterface.php';


use shop\classes\Validation\Requiered;
use shop\classes\Validation\Email;
use shop\classes\Validation\Img;
use shop\classes\Validation\MinLength;
use shop\classes\Validation\Number;
use shop\classes\Validation\Str;
use shop\classes\Validation\ValidationInterface;
use shop\classes\Validation\MaxLength;

class Validator{
    public $errors=[];

    private function makeValidation($name ,$value ,$obj){
        return $obj->validate($name,$value);
    }

    public function rules($name ,$value,$rules){
        foreach($rules as $rule){
            if($rule==='required'){
                $error=$this->makeValidation($name,$value,new Requiered());
            }elseif($rule==='str'){
                $error=$this->makeValidation($name,$value,new Str());
            }elseif($rule==='email'){
                $error=$this->makeValidation($name,$value,new Email());
            }elseif($rule==='img'){
                $error=$this->makeValidation($name,$value,new Img());
            }elseif($rule==='number'){
                $error=$this->makeValidation($name,$value,new Number());
            }elseif(explode(':', $rule)[0]=== 'max'){
                $maxLength=explode(':', $rule)[1];
                $error=$this->makeValidation($name,$value,new MaxLength($maxLength));
            }elseif(explode(':', $rule)[0]=== 'min'){
                $minLength=explode(':', $rule)[1];
                $error=$this->makeValidation($name,$value,new MinLength($minLength));
            }else{
                $error='';
            }

            if(!empty($error)){
                $this->errors[]=$error;
                break;
        }
    }

    }
}