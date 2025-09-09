<?php 

namespace shop\classes\helpers;
class Request{

        public function get($key){
            if(isset($_GET[$key])){
                return $_GET[$key];
            }
            return null;
        }

        public function post($key){
            if(isset($_POST[$key])){
                return $_POST[$key];
            }
            return null;
            }


        public function isPost(){
            return $_SERVER['REQUEST_METHOD']==='POST';
        }
        public function isGet(){
            return $_SERVER['REQUEST_METHOD']==='GET';
        }
        
        public function has($key){
            return isset( $_POST[$key]) || isset( $_GET[$key]);
        }

        public function redirect($url){
            header("Location: $url");
            exit;
        }

        public function file($key){
            if(isset($_FILES[$key])){
                return $_FILES[$key];
            }
            return null;
        }
}