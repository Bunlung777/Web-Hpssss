<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="./register.css">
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
    <div class="container">
<form action="./register_process.php" method="post">
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="username" required> 
    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
  </div>
  <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1" name="password">
  </div>
  <div class="form-group form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
  setTimeout(() => {

let alert = document.querySelector(".notice-success");

if(alert){
alert.remove();
}

},3000);
</script>
</body>
</html>