<?php 
session_start();
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true){
  $loggedin= true;
  $userId = $_SESSION['userId'];
  $username = $_SESSION['username'];
}
else{
  $loggedin = false;
  $userId = 0;
}

$sql = "SELECT * FROM `sitedetail`";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$systemName = $row['systemName'];

echo '<nav class="navbar navbar-expand-lg brownie-nav fixed-top">
        <div class="container">
          <a class="navbar-brand" href="index.php">
            <span>'.strtoupper($systemName).'</span>
            <small>Burst in Brownies</small>
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item active">
                <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Signature Bites
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">';
                $sql = "SELECT categorieName, categorieId FROM `categories`"; 
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)){
                  echo '<a class="dropdown-item" href="viewPizzaList.php?catid=' .$row['categorieId']. '">' .$row['categorieName']. '</a>';
                }
                echo '</div>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="viewOrder.php">Your Orders</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="about.php">About Us</a>
              </li>
            </ul>

            <form method="get" action="/OnlinePizzaDelivery/search.php" class="form-inline brownie-search">
              <input class="form-control" type="search" name="search" id="search" placeholder="Search brownies, bars, toppings" aria-label="Search" required>
              <button class="btn btn-primary" type="submit">Search</button>
            </form>';

        $countsql = "SELECT SUM(`itemQuantity`) FROM `viewcart` WHERE `userId`=$userId"; 
        $countresult = mysqli_query($conn, $countsql);
        $countrow = mysqli_fetch_assoc($countresult);      
        $count = $countrow['SUM(`itemQuantity`)'];
        if(!$count) {
          $count = 0;
        }
        echo '<a href="viewCart.php" class="cart-chip" title="My Cart">
                <i class="fas fa-shopping-bag"></i>
                <span>Cart</span>
                <span class="badge badge-pill">' .$count. '</span>
              </a>';

        if($loggedin){
          echo '<div class="d-flex align-items-center ml-3">
                  <div class="text-right mr-3">
                    <span class="text-white-50 small">Sweet greetings</span>
                    <div class="text-white font-weight-bold">' .$username. '</div>
                  </div>
                  <div class="text-center image-size-small position-relative">
                    <a href="viewProfile.php"><img src="img/person-' .$userId. '.jpg" class="rounded-circle" onError="this.src = \'img/profilePic.jpg\'" style="width:44px; height:44px"></a>
                  </div>
                  <a class="btn btn-outline-light ml-3" href="partials/_logout.php">Logout</a>
                </div>';
        }
        else {
          echo '<div class="d-flex flex-wrap ml-lg-3">
                  <button type="button" class="btn btn-primary mx-1" data-toggle="modal" data-target="#loginModal">Login</button>
                  <button type="button" class="btn btn-outline-light mx-1" data-toggle="modal" data-target="#signupModal">Sign Up</button>
                </div>';
        }
            
  echo '  </div>
        </div>
      </nav>';

    include 'partials/_loginModal.php';
    include 'partials/_signupModal.php';

    if(isset($_GET['signupsuccess']) && $_GET['signupsuccess']=="true") {
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Success!</strong> You can now login.
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
            </div>';
    }
    if(isset($_GET['error']) && $_GET['signupsuccess']=="false") {
      echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>Warning!</strong> ' .$_GET['error']. '
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
            </div>';
    }
    if(isset($_GET['loginsuccess']) && $_GET['loginsuccess']=="true"){
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Success!</strong> You are logged in
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
            </div>';
    }
    if(isset($_GET['loginsuccess']) && $_GET['loginsuccess']=="false"){
      echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>Warning!</strong> Invalid Credentials
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
            </div>';
    }
?>

