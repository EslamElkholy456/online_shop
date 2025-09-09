<?php 

namespace shop\classes;
require_once 'MySql.php';
require_once 'helpers/Session.php';
use shop\classes\helpers\Session;
class Admin extends MySql{
    private $session;
    public function __construct(){
        parent::__construct();
        $this->session = new Session();

    }
   public function attempt($email,$password){
    $sql='SELECT * FROM admins WHERE email = ?';
    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $result=$stmt->get_result();
    if($result->num_rows> 0){
      $admin=$result->fetch_object();
      if(password_verify($password,$admin->password)){
        $this->session->set('admin',$admin);
        $this->session->set('is_admin',true);
        return true;

      } else{
        return false;
      }      
   }else{
    return false;
   }
}
public function isAdmin(){
    return $this->session->has('is_admin');
}

public function logout(){
    $this->session->remove('admin');
    $this->session->remove('is_admin');
    $this->session->destroy();
}

}