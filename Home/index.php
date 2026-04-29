<?php
require_once "../Service/ProductService.php";
require_once "../auth/auth.php";
$service = new ProductService();
$page = $_GET['page'] ?? 1;
$limit = 5;
$search = $_POST['search'] ?? '';
$start = ($page - 1) * $limit;
if($search != ''){
    $products = $service->searchPagination($search,$start,$limit);
    $total = $service->countSearch($search);
}else{
    $products = $service->getPagination($start,$limit);
    $total = $service->countProducts();
}

$pages = ceil($total / $limit);

// print_r($_SESSION['user']);
// var_dump($_SESSION['user']);
// echo json_encode($_SESSION['user']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="./index.css">  
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
   <?php if(isset($_SESSION['success'])) {?>
  <div class="container">
    <div class="notice notice-success">
        <strong>Notice</strong> <?php     
        echo $_SESSION['success'];
    unset($_SESSION['success']); ?>
    </div>
</div>
    <?php } ?>
      <?php if(isset($_SESSION['error'])) {?>
  <div class="container">
    <div class="notice notice-warning">
        <strong>Notice</strong> <?php     
        echo $_SESSION['error'];
    unset($_SESSION['error']); ?>
    </div>
</div>
    <?php } ?>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#AddModal" data-bs-whatever="@getbootstrap">Open modal for @getbootstrap</button>
  <form method="POST" action="">
    <input type="text" name="search" placeholder="ค้นหาสินค้า..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>
<form action="./delete.php" method="POST">
<table class="table">
  <thead>
    <tr>
      <th>
  <input type="checkbox" id="checkAll">
</th>
      <th scope="col">#</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Handle</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    foreach($products as $row => $product){
    ?>
    <tr>
    <td>
    <input type="checkbox" name="ids[]" value="<?= $product['id'] ?>">
    </td>
      <td scope="row"><?php echo $start + $row + 1 ?></td>
      <td> <img src="data:image/jpeg;base64,<?= base64_encode($product['img']) ?>" width="80" height="80"></td>
      <td><?= $product['name'] ?></td>
            <td><?= $product['price'] ?></td>
          <td><?= implode(", ", json_decode($product['item'], true) ?? []) ?></td>
      <td> 
         <button 
         type="button"
        class="btn btn-primary editBtn"
        data-id="<?= $product['id'] ?>"
        data-bs-toggle="modal"
        data-bs-target="#EditModal"
        >
        Edit
        </button>
        </td>
            <td>
              <button 
                class="btn btn-danger"
                name="id"
                value="<?= $product['id'] ?>"
                onclick="return confirm('คุณต้องการลบข้อมูลนี้หรือไม่?')"
                >
                Delete
                </button>
    </td>
    </tr>
    <?php 
    }
    ?>
  </tbody>
</table>
<a href="./logout.php" class="btn btn-danger">Logout</a>
</form>
<nav>
<ul class="pagination">

<?php for($i=1;$i<=$pages;$i++){ ?>

<li class="page-item">
<a href="?page=<?= $i ?>&search=<?= $search ?>">
<?= $i ?>
</a>
</li>

<?php } ?>

</ul>
</nav>
<div class="modal fade" id="AddModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">New message</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="./insert.php" method="post" enctype="multipart/form-data">
          
          <div class="mb-3">
            <label for="recipient-name" class="col-form-label">name:</label>
            <input type="text" class="form-control" id="recipient-name" name="name">
          </div>
          <div class="mb-3">
            <label for="message-text" class="col-form-label">Price:</label>
            <textarea class="form-control" id="message-text" name="price"></textarea>
          </div>
                    <div class="mb-3">
            <label for="message-text" class="col-form-label">Price:</label>
            <input type="file" class="form-control" id="recipient-name" name="img">
          </div>
                    <div class="mb-3">
            <label for="message-text" class="col-form-label">Price:</label>
            <input type="text" class="form-control" id="recipient-name" name="item[]">
          </div>
                              <div class="mb-3">
            <label for="message-text" class="col-form-label">Price:</label>
            <input type="text" class="form-control" id="recipient-name" name="item[]">
          </div>
                <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="submit" class="btn btn-primary">Send message</button>
      </div>
        </form>
      </div>

    </div>
  </div>
</div>
<div class="modal fade" id="EditModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit message</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="./edit.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" id="edit_id">
          <div class="mb-3">
            <label for="recipient-name" class="col-form-label">name:</label>
            <input type="text" class="form-control" id="edit_name" name="name">
          </div>
          <div class="mb-3">
            <label for="message-text" class="col-form-label">Price:</label>
            <textarea class="form-control" id="edit_price" name="price"></textarea>
          </div>
            <div class="mb-3">
            <label for="message-text" class="col-form-label">item:</label>
            <textarea class="form-control" id="edit_item1" name="item[]"></textarea>
          </div>
                      <div class="mb-3">
            <label for="message-text" class="col-form-label">item:</label>
            <textarea class="form-control" id="edit_item2" name="item[]"></textarea>
          </div>
                <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="submit" class="btn btn-primary">Send message</button>
      </div>
        </form>
      </div>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.querySelectorAll(".editBtn").forEach(btn => {

btn.addEventListener("click", function(){
console.log("clicked");
let id = this.dataset.id;

fetch("getProduct.php?id=" + id)
.then(res => res.json())
.then(data => {
console.log(data)
document.getElementById("edit_id").value = data.id;
document.getElementById("edit_name").value = data.name;
document.getElementById("edit_price").value = data.price;
document.getElementById("edit_item1").value = data.item[0];
document.getElementById("edit_item2").value = data.item[1];

});

});

});

</script>
<script>
document.getElementById("checkAll").onclick = function() {

let checkboxes = document.querySelectorAll('input[name="ids[]"]');

checkboxes.forEach(cb => cb.checked = this.checked);

}
</script>
</body>
</html>