<?php 
namespace shop\classes;

require_once 'MySql.php';
class Product extends MySql {

    public function getAll(){
        $query="SELECT * FROM products";
       $result= $this->conn->query($query);
       $products=[];
       if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $products[]= $row;
        }
       }
        return $products;

    }

    public function getOne($id){
        $query="SELECT * FROM products WHERE id=?";
        $stmt=$this->conn->prepare($query);
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result=$stmt->get_result();
        $product=$result->fetch_assoc();
        return $product;
    }
 
    public function add($name,$price,$desc,$img){
        $query="INSERT INTO products (`name`,`price`,`desc`,`img`) VALUES (?,?,?,?)";
        $stmt=$this->conn->prepare($query);
        $stmt->bind_param("sdss",$name,$price,$desc,$img);
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    }
    public function update($name,$price,$desc,$img,$id){
        $query="UPDATE products SET `name`=?,`price`=?,`desc`=?,`img`=? WHERE id=?";
        $stmt=$this->conn->prepare($query);
        $stmt->bind_param("sdssi",$name,$price,$desc,$img,$id);
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    }
    public function delete($id){
        $query="DELETE FROM products WHERE id=?";
        $stmt=$this->conn->prepare($query);
        $stmt->bind_param("i",$id);
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    }


}
