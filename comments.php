<?php
	include "ASEngine/AS.php";

	if ( !app('login')->isLoggedIn()) {
		redirect('login.php');
	}

	$horizontal = 'not-active';
	$sidebarActive = 'home';

	// Admin user have role id equal to 3,
	// and we will omit admin from this result.
	$students = app('db')->select(
	"SELECT `as_users`.*, `as_user_details`.*
	FROM `as_users` 
	INNER JOIN `as_user_details` ON `as_users`.`user_id` = `as_user_details`.`user_id`
	WHERE `as_users`.`user_role`= '5' 
	ORDER BY `as_users`.`register_date` DESC"
	);

	// print_r($students);
	$comments = app('comment')->getComments();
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
		        <!-- start: Comments List -->
			<div id="comment-list">
			<?php foreach ($comments as $comment) : ?>
				<figure class="mb-4 border-start ps-3">
				<blockquote class="blockquote pt-2 pb-2">
					<p><?= e($comment['comment']) ?></p>
				</blockquote>
				<figcaption class="blockquote-footer">
					<strong><?= e($comment['posted_by_name'])  ?></strong>
					<em><?= trans('at') . " " . $comment['post_time'] ?></em>
				</figcaption>
				</figure>
			<?php endforeach; ?>
			</div>
			<!-- end: Comments List -->

			
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">إدارة التقييمات </h4>
                                        <p class="sub-header">
                                            إضافة تقييم جديد
                                        </p>
    
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="p-2">
                                                  <?php if (app('current_user')->role != 'user') : ?>
            						<form id="new-comment-form" class="mt-5">

                                                        <div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label">اختر الطالب </label>
                                                            <div class="col-md-10">
									<select class="form-control" name="student_user_id">
										<?php foreach ($students as $user) : ?>
											<option value="<?= $user['user_id'] ?>" > <?= $user['first_name'] ?> <?= $user['last_name'] ?>  </option>
										<?php endforeach; ?>

									</select>
								</div>
							</div>

                                                        <div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label">نوع الجزء</label>
                                                            <div class="col-md-10">
                                                                <select class="form-control" name="part_size"> 
                                                                    <option>جزء كامل</option>
                                                                    <option>نص جزء</option>
                                                                    <option>ربع جزء</option>
                                                                </select>
								</div>
							</div>

                                                        <div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label">نوع الحفظ</label>
                                                            <div class="col-md-10">
                                                                <select class="form-control" name="memorization_type">
                                                                    <option>جديد</option>
                                                                    <option>مراجعة</option>
                                                                    <option>اختبار</option>
                                                                </select>
								</div>
							</div>

                                                        <div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label" for="example-number">عدد الأخطاء</label>
                                                            <div class="col-md-10">
                                                                <input class="form-control" name="mistakes_count" type="number" id="example-number" name="number">
                                                            </div>
                                                        </div>

    
                                                        <div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label" for="form-range">تقييم الطلاقة (4/5)</label>
                                                            <div class="col-md-10 align-self-center">
                                                                <input class="form-range" type="range" id="form-range" name="fluency_rating" min="0" max="5">
                                                            </div>
                                                        </div>

                                                        <div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label">التقييم العام</label>
                                                            <div class="col-md-10">
                                                                <select class="form-control" name="overall_rating">
                                                                    <option>ممتاز</option>
                                                                    <option>جيد جدا</option>
                                                                    <option>جيد</option>
                                                                    <option>ضعيف</option>
                                                                </select>
								</div>
							</div>

							<div class="mb-2 row">
                                                            <label class="col-md-2 col-form-label" for="example-textarea">ملاحظات إضافية</label>
                                                            <div class="col-md-10">
                                                                <textarea class="form-control" id="example-textarea"  name="comment" rows="5"></textarea>
                                                            </div>
                                                        </div>

   

							<div class="mb-2 row">
								<button class="btn btn-primary" id="btn-comment" type="submit">
									<i class="fa fa-comment"></i>
									<?= trans('comment'); ?>
								</button>
								</div>


    


    

    


    
                                                    </form>
						            <?php else : ?>
						<p><?= trans('you_cant_post'); ?></p>
					<?php endif; ?>
                                                </div>
                                            </div>
    
                                        </div>
                                        <!-- end row -->
                                    </div>
                                </div> <!-- end card -->
                            </div><!-- end col -->
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container -->

                </div> <!-- content -->

		<?php include('./partials/footer.php') ?>

            </div>
            <!-- End Page content -->


        </div>
        <!-- END wrapper -->
        
	<?php include('./partials/scripts.php') ?>

	<script src="assets/js/vendor/jquery-validate/jquery.validate.min.js"></script>
	<script src="assets/js/app/bootstrap.php"></script>
	<script src="assets/js/app/common.js"></script>

	<?php if (ASLang::getLanguage() != DEFAULT_LANGUAGE) : ?>
	<script src="assets/js/vendor/jquery-validate/localization/messages_<?= ASLang::getLanguage() ?>.js"></script>
	<?php endif; ?>

    	<script src="assets/js/app/index.js"></script>

    </body>
</html>