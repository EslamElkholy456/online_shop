<?php 

namespace shop\classes\Validation;

interface ValidationInterface{
    public function validate(string $name ,$value);

}