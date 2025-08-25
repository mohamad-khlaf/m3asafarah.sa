<?php

	include "ASEngine/AS.php";

	if (app('login')->isLoggedIn()) {
	redirect('index.php');
	}

	$token = app('register')->socialToken();
	ASSession::set('as_social_token', $token);
	app('register')->botProtection();
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Register & Signup | Dashtrap - Responsive Bootstrap 5 Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Myra Studio" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- App css -->
    <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <script src="assets/js/config.js"></script>
</head>

<body class="bg-dark d-flex justify-content-center align-items-center min-vh-100 p-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-md-5">
                <div class="card" id="create">
                    <div class="card-body p-4">

                        <div class="text-center w-75 mx-auto auth-logo mb-4">
                            <a href="index.html" class="logo-dark">
                                <span><img src="assets/images/logo-dark.png" alt="" height="22"></span>
                            </a>

                            <a href="index.html" class="logo-light">
                                <span><img src="assets/images/logo-light.png" alt="" height="22"></span>
                            </a>
                        </div>

                        <form>
				

                                    <div class="mb-3">
                                        <label>
                                            <?= trans('email') ?> <span class="required">*</span>
                                        </label>
                                        <input type="text" name="email" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>
                                            <?= trans('username') ?> <span class="required">*</span>
                                        </label>
                                        <input type="text" name="username" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>
                                            <?= trans('password') ?> <span class="required">*</span>
                                        </label>
                                        <input type="password" name="password" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>
                                            <?= trans('repeat_password') ?> <span class="required">*</span>
                                        </label>
                                        <input type="password" name="password_confirmation" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>
                                            <?= ASSession::get("bot_first_number") ?> +
                                            <?= ASSession::get("bot_second_number") ?>
                                            <span class="required">*</span>
                                        </label>
                                        <input type="text" name="bot_protection" class="form-control">
                                    </div>

				<div class="form-group mb-0 text-center">
						<button id="btn-register"
							type="submit"
							class="btn btn-success mt-4 btn-block btn-lg"
							data-loading-text="<?= trans('creating_account') ?>">
						<?= trans('create_account') ?>
						</button>
				</div>

                        </form>
                    </div> <!-- end card-body -->
                </div>
                <!-- end card -->

                <div class="row mt-3">
                    <div class="col-12 text-center">                        
                        <p class="text-white-50">Already have an account ? <a href="pages-login.html" class="text-white font-weight-medium ms-1">Log In</a></p>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </div>
        <!-- Common Scripts -->
        <script src="assets/js/vendor/sha512.js"></script>
        <script src="assets/js/vendor/jquery.min.js"></script>
        <script src="assets/js/vendor/jquery-validate/jquery.validate.min.js"></script>
        <script src="assets/js/app/bootstrap.php"></script>
        <script src="assets/js/app/common.js"></script>
        <?php if (ASLang::getLanguage() != DEFAULT_LANGUAGE) : ?>
        <script src="assets/js/vendor/jquery-validate/localization/messages_<?= ASLang::getLanguage() ?>.js"></script>
        <?php endif; ?>

        <!-- Page Scripts -->
        <script type="text/javascript" src="assets/js/app/register.js"></script>

</body>

</html>