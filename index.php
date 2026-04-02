<?php
$categories = [
'Technology'
'Health'
'Science'
'Education'
'Entertaiment'
]


?>

<ul>
    <?php
    foreach($categories as $item){
        echo "<li>$item</li>"
    }
    
            ?>
    
//<li><?= $categories[0] ?></li>
//</ul>

<!DOCTYPE html>
<html>
  <head>
    <title>HW Checker</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="#">HW Checker</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Submit HW</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="all-hw.php">ALL HW</a>
        </li>
     <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="all-hw.php">About Us</a>
        </li>
      
      </ul>
      
    </div>
  </div>
</nav>

<?php
include_once "header.php"
    ?>
      
<main>
    <div class="col-lg-5 mx-auto mt-5">
    <div class="card">
        <div class="card-header">
            submit your hw
            </div>
        <div class="card-body">
            <form action="HwStore.php" method="POST">
                <div class="form-group">
                    <label class="mb-2">Student Name</label>
                    <input type="text" name="student_name" class="form-control" placeholder="Enter your name">
                    </div>
            </form>
            </div>
        </div>
    </div>
<h1>Submit</h1>
      </main>
<?php
include_once "footer.php"
      ?>
  </body>
</html>