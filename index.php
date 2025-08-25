<?php
	include "ASEngine/AS.php";

	if ( !app('login')->isLoggedIn()) {
		redirect('login.php');
	}

	$horizontal = 'not-active';
	$sidebarActive = 'home';
?>

<!-- Start Page    -->
	<?php include('./partials/head.php') ?>
	</head>

    <body>

        <!-- Begin page -->
        <div class="layout-wrapper">

		<?php 
			
			
			if ($horizontal == 'active') {
				include('./partials/sidebar-horizontal.php') ;
				
			}
			include('./partials/sidebar.php') ;

		?>

            <!-- Start Page Content here -->
            <div class="page-content">

		<?php include('./partials/header.php') ?>



                <div class="px-3">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
		    <?php include('./partials/breadcrumb.php') ?>
		

                        
                    </div> <!-- container -->

                </div> <!-- content -->

		<?php include('./partials/footer.php') ?>

            </div>
            <!-- End Page content -->


        </div>
        <!-- END wrapper -->
        
	<?php include('./partials/scripts.php') ?>


    </body>
</html>