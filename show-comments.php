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
		    <?php
		    		$user = app('current_user');
				print_r($user->role_id);

				if ( $user->role_id  == '4') :
		 
		 	?>

		        <!-- start: Comments List -->
			<div id="comment-list">
				<?php 
					$comments = app('comment')->getCommentsStudents();
					foreach ($comments as $comment) : 
				?>

				<figure class="mb-4 border-start ps-3">
				<blockquote class="blockquote pt-2 pb-2">
					<p><?= $comment['first_name']?> <?= $comment['last_name']?></p>
				</blockquote>
				<table class="table">
					<thead>
						<tr>
							
							<th scope="col">نوع الجزء</th>
							<th scope="col">نوع الحفظ</th>
							<th scope="col">عدد الأخطاء</th>
							<th scope="col">تقييم الطلاقة (4/5)</th>
							<th scope="col">التقييم العام</th>
							<th scope="col">ملاحظات إضافية</th>
						</tr>
					</thead>
					<tbody>
					<tr>
					<th scope="row"><?= $comment['part_size'] ?></th>
					<td><?= $comment['memorization_type'] ?></td>
					<td><?= $comment['mistakes_count'] ?></td>
					<td><?= $comment['fluency_rating']?></td>
					<td><?= $comment['overall_rating']?></td>
					<td><?= $comment['comment']?></td>
					</tr>

					</tbody>
					</table>
				<figcaption class="blockquote-footer">
					<strong><?= e($comment['posted_by_name'])  ?></strong>
					<em><?= trans('at') . " " . $comment['post_time'] ?></em>
				</figcaption>
				</figure>
			<?php endforeach; ?>
			</div>
			<?php  endif; ?>
			<!-- end: Comments List -->

			
          
                        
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