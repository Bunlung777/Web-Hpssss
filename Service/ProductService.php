<?php

session_start();
require_once "../Config/DB.php";

class ProductService {

public function getAll(){

        global $conn;

        $stmt = $conn->prepare("SELECT * FROM products");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
public function create($name,$price,$img,$item){

        global $conn;

        $image = file_get_contents($img);
        $json = json_encode($item);
        $stmt = $conn->prepare(
            "INSERT INTO products(name,price,img,item)
            VALUES(:name,:price,:img,:item)"
        );

        $stmt->bindParam(":name",$name);
        $stmt->bindParam(":pri  ce",$price);
        $stmt->bindParam(":img",$image,PDO::PARAM_LOB);
        $stmt->bindParam(":item",$json);
        $stmt->execute();
    }
    public function delete($id){

        global $conn;

        $stmt = $conn->prepare(
            "DELETE FROM products WHERE id=:id"
        );

        $stmt->execute(["id"=>$id]);
    }
public function deleteMultiple($ids){

    global $conn;

    $deletes = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $conn->prepare(
        "DELETE FROM products WHERE id IN ($deletes)"
    );

    $stmt->execute($ids);
}
public function getById($id){

    global $conn;

    $stmt = $conn->prepare(
        "SELECT     id,name,price,item FROM products WHERE id = :id"
    );

    $stmt->execute([
        "id"=>$id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

public function update($id,$name,$price,$item){

    global $conn;
    $json = json_encode($item);
    $stmt = $conn->prepare(
        "UPDATE products
         SET name=:name, price=:price , item=:item
         WHERE id=:id"
    );
        $stmt->bindParam(":id",$id);
        $stmt->bindParam(":name",$name);
        $stmt->bindParam(":price",$price);
        $stmt->bindParam(":item",$json);
        $stmt->execute();

}
public function getImage($id){

    global $conn;

    $stmt = $conn->prepare("SELECT img FROM products WHERE id=?");
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function getPagination($start,$limit){

    global $conn;

    $stmt = $conn->prepare(
        "SELECT * FROM products LIMIT :start,:limit"
    );

    $stmt->bindParam(':start',$start,PDO::PARAM_INT);
    $stmt->bindParam(':limit',$limit,PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function countProducts(){

    global $conn;

    $stmt = $conn->query("SELECT COUNT(*) FROM products");

    return $stmt->fetchColumn();
}

public function searchPagination($search,$start,$limit){
    global $conn;
    $sql = "SELECT * FROM products 
            WHERE name LIKE ?
            LIMIT ?, ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(1,"%$search%");
    $stmt->bindValue(2,$start,PDO::PARAM_INT);
    $stmt->bindValue(3,$limit,PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function countSearch($search){
    global $conn;
    $sql = "SELECT COUNT(*) FROM products WHERE name LIKE ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$search%"]);

    return $stmt->fetchColumn();
}
}
?>