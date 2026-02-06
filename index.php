    <?php
     
     include('includes/connect.php');
     include('includes/common_functions.php');
     include('includes/header.php');
     ?>

     <?php include('includes/navbar.php');?>
     <script>document.title='Ecommers';</script>

     <!-- Home page -->
      <div class="container my-4">
        <div class="hero-banner">
            Find the perfect Gift for Every Occasion!
        </div>
      </div>

      <div class="container">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-lg-3 mb-4 sidebar">
      <h4>Occasions</h4>
      <ul class="navbar-nav">
        <?php get_occasions(); ?>
      </ul>

      <h4 class="mt-3">Gift Categories</h4>
      <ul class="navbar-nav">
        <?php get_gift_categories(); ?>
      </ul>
    </div>

    <!-- Products -->
    <div class="col-lg-9">
      <div class="row g-4">

        <!-- Card 1 -->
        <?php getproducts(); ?>

        <!-- Card 2 -->
        

        <!-- Card 3 -->
        

      </div>
    </div>

  </div>
</div>

     <!-- Footer -->
     <?php include('includes/footer.php');?>
    
</body>
</html> 