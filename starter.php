<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

	<head>
		<?php include('./partials/head.php') ?>
	</head>

    <body>

        <!-- Begin page -->
        <div class="layout-wrapper">

            <!-- @@include('partials/menu.html') -->

            <!-- Start Page Content here -->
            <div class="page-content">

		<?php include('./partials/topbar.html') ?>



                <div class="px-3">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
			<?php include('./partials/topbar.html') ?>

                        
                    </div> <!-- container -->

                </div> <!-- content -->

                @@include('partials/footer.html')

            </div>
            <!-- End Page content -->


        </div>
        <!-- END wrapper -->
        
        @@include('partials/footer-scripts.html')

    </body>
</html>