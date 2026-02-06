<?php
function get_occasions()
{
    global $con;

    $select_occasions = "SELECT * from `occasions`";
    $result_occasions = mysqli_query($con, $select_occasions);
    while ($row = mysqli_fetch_assoc($result_occasions)) {
        $occasion_id = $row['occasions_id'];
        $occasion_title = $row['occasions_title'];
        echo "<li class='nav-item'><a href='index.php?occasion_id=$occasion_id' class='nav-link'>$occasion_title</a></li>";
    }
}

function get_gift_categories()
{
    global $con;

    $select_categories = "SELECT * from `gift_categories`";
    $result_categories = mysqli_query($con, $select_categories);
    while ($row = mysqli_fetch_assoc($result_categories)) {
        $category_id = $row['category_id'];
        $category_title = $row['category_title'];
        echo "<li class='nav-item'><a href='index.php?category_id=$category_id' class='nav-link'>$category_title</a></li>";
    }
}

function getproducts(){
    global $con;
    $select_query = "SELECT * FROM `products`";
    $result_query = mysqli_query($con, $select_query);
    while($row=mysqli_fetch_assoc($result_query)){
        $product_id=$row['product_id'];
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price=$row['product_price'];
        echo"<div class='col-md-4'>
          <div class='card h-100'>
            <img src='images/' class='card-img-top' alt=''>
            <div class='card-body'>
              <h6 class='card-title'>$product_title</h6>
              <p class='card-text'>".substr($product_description,0,30)."....</p>
              <strong class='card-actions d-block mb-2'>₹ $product_price/-</strong>
              <div class='d-flex gap-2 mt-2'>
                <a href='index.php?' class='btn btn-custom btn-sm'>
                  <i class='fas fa-cart-plus'></i> Add To Cart
                </a>
                <a href='#' class='btn btn-view-product btn-sm'>
                  <i class='fas fa-eye'></i> View
                </a>
              </div>
            </div>
          </div>
        </div>";
    }
}

?>