<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
 
  <div class="container" style="margin-top: 50px;">
    <form action="check_admin.php" method="post">
      <div class="row">
        <div class="col-12 col-md-6">
          <label for="a" class="form-label">Login</label>
          <input type="text" name="a" class="form-control">
        </div>
        <div class="col-12 col-md-6">
          <label for="b" class="form-label">parol</label>
          <input type="password" name="b" class="form-control">
        </div>
        <div class="col-12 col-md-6 mt-5">
          <button type="submit" class="btn btn-primary"> OK</button>
        </div>
      </div>
    </form>

  </div>
</body>

</html>