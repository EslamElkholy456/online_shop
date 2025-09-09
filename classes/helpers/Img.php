<?php 
namespace shop\Classes\Helpers;

 class Img{
    public $newName='';
    private $tmpName;

    public function __construct($img){
        $name =$img['name'];
        $this->tmpName=$img['tmp_name'];
        $ext=pathinfo($name,PATHINFO_EXTENSION);
        $this->newName="".uniqid().time().'.'.$ext;
    }

    public function store($path){

        move_uploaded_file($this->tmpName,$path."/". $this->newName);
    }

    public static function removeOld($path ,$imgName){
        if(file_exists($path."/". $imgName)){
            unlink($path."/". $imgName);
        }
    }
 }