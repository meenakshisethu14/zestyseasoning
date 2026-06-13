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
                <a href="add_tools.php" class="nav-item nav-link">ADD PRODUCTS</a>
                
                <div class="nav-item dropdown">
                    <a href="view_products.php" class="nav-link dropdown-toggle" data-bs-toggle="ACCOUNT">VIEW  PRODUCTS</a>
                <div class="dropdown-menu fade-down m-0">
                    <ul class="dropdown-menu">
								<?php
                                    $sql="select * from tbl_categorys";
                                    $tbl=getDatas($sql);
                                    foreach($tbl as $row){
                                    ?>
									<li><a href="view_products.php?mode=<?php echo $row[1];?>"><?php echo $row[1];?></a></li>
                                    <?php
                                    }
                                    ?>
							  </ul>
                    
                    
                  
                </div>
                </div>
                                <a href="part_order.php" class="nav-item nav-link">VIEW ORDERS</a>
                                                <a href="view_news.php" class="nav-item nav-link">NEWS</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="ACCOUNT">ACCOUNT</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="profile.php" class="dropdown-item">profile</a>
                        <a href="changepassword.php" class="dropdown-item">Change Password</a>
                        <a href="../common/login.php" class="dropdown-item">SIGNOUT</a>
                    </div>
                </div>

            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Join Now<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->
