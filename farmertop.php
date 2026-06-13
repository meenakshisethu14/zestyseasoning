<head>
    <meta charset="utf-8">
    <title>eLEARNING - eLearning HTML Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../temp/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../temp/lib/animate/animate.min.css" rel="stylesheet">
    <link href="../temp/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../temp/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../temp/css/style.css" rel="stylesheet">
</head>
  <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary">Zesty Seasoning</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link active">HOME</a>
                <div class="nav-item dropdown">
                    <a href="add_crops.php" class="nav-link dropdown-toggle" data-bs-toggle="ACCOUNT">ADD CROPS</a>
                <div class="dropdown-menu fade-down m-0">

                </div>
                </div>
                                <div class="nav-item dropdown">
                    <a href="view_product.php" class="nav-link dropdown-toggle" data-bs-toggle="ACCOUNT">VIEW CROPS</a>
                <div class="dropdown-menu fade-down m-0">
                    <ul class="dropdown-menu">
								<?php
                                    $sql="select * from tbl_category";
                                    $tbl=getDatas($sql);
                                    foreach($tbl as $row){
                                    ?>
									<li><a href="view_product.php?mode=<?php echo $row[1];?>"><?php echo $row[1];?></a></li>
                                    <?php
                                    }
                                    ?>
							  </ul>
                    
                    
                  
                </div>
                </div>
                <a href="view_news.php" class="nav-item nav-link active">VIEW NEWS</a>

                </div>
                
                <a href="search_plants.php" class="nav-item nav-link">BUY TOOLS</a>
             <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="ACCOUNT">ORDERS DETAILS</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="plant_order.php" class="dropdown-item">CROP ORDERS</a>
                                        <a href="product_order.php" class="dropdown-item">PRODUCT ORDERS</a>

                   
                </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="ACCOUNT">ACCOUNT</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="profile.php" class="dropdown-item">PROFILE</a>
                                        <a href="changepassword.php" class="dropdown-item">CHANGE PASSWORD</a>

                    <a href="../common/login.php" class="dropdown-item">SIGNOUT</a>
                </div>
                </div>
                
            </div>
            <div>
        </div>
    </nav>
    <!-- Navbar End -->
