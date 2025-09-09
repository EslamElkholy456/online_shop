<?php 
namespace shop\classes\helpers;

class Session{

    public function __construct(){
        if(session_status() == PHP_SESSION_NONE){
            session_start();
    }
}

    public function set($key,$value){
        return $_SESSION[$key] = $value;
    }

    public function push($key,$value){
        if(!isset($_SESSION[$key])){
            $_SESSION[$key] = [];
        }
        return $_SESSION[$key][] = $value;
    }

    public function get($key){
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }

    public function has($key){
        return isset($_SESSION[$key]) && !empty($_SESSION[$key]);
    }

    public function remove($key){
        if(isset($_SESSION[$key])){
            unset($_SESSION[$key]);
        }
    }

    public function destroy(){
        if(session_status() == PHP_SESSION_ACTIVE){
            session_unset();
            session_destroy();
        }
    }
}