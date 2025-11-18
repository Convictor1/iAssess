<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reset Password</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Bootstrap JS Bundle -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            color: #000;
            overflow-x: hidden;
            height: 100%;
            background-color: #f8eedf;
            /* Light background */
            background-repeat: no-repeat;
        }

        .card0 {
            box-shadow: 0px 4px 8px 0px #aaa;
            border-radius: 0px;
        }

        .card2 {
            margin: 0px 40px;
        }

        .logo {
            width: 120px;
            height: 120px;
            margin-top: 20px;
            margin-left: 35px;
            object-fit: contain;
            border-radius: 50%;
        }

        .image {
            width: 360px;
            height: 280px;
        }

        .border-line {
            border-right: 1px solid #e8c999;
            /* soft gold */
        }

        input,
        textarea {
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 2px;
            margin-bottom: 5px;
            width: 100%;
            color: #000;
            font-size: 14px;
            letter-spacing: 1px;
        }

        input:focus,
        textarea:focus {
            border: 1px solid #8e1616;
            outline-width: 0;
        }

        button:focus {
            outline-width: 0;
        }

        a {
            color: #8e1616;
            cursor: pointer;
        }

        .btn-blue {
            background-color: #8e1616;
            width: 150px;
            color: #fff;
            border-radius: 2px;
        }

        .btn-blue:hover {
            background-color: #000;
        }

        .bg-blue {
            color: #fff;
            background-color: #8e1616;
        }

        .error-msg {
            color: #8e1616;
            font-weight: 500;
            margin-bottom: 15px;
        }

        @media screen and (max-width: 991px) {
            .logo {
                margin-left: 0px;
            }

            .image {
                width: 300px;
                height: 220px;
            }

            .border-line {
                border-right: none;
            }

            .card2 {
                border-top: 1px solid #e8c999 !important;
                margin: 0px 15px;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid px-1 px-md-5 px-lg-1 px-xl-5 py-5 mx-auto">
        <div class="card card0 border-0">
            <div class="row d-flex">
                <div class="col-lg-6">
                    <div class="card1 pb-5">
                        <div class="row">
                            <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" class="logo" alt="Logo">
                        </div>
                        <div class="row px-3 justify-content-center mt-4 mb-5 border-line">
                            <img src="https://i.imgur.com/uNGdWHi.png" class="image" alt="Illustration">
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card2 card border-0 px-4 py-5">
                        <div class="row mb-4 px-3">
                            <h3 class="mb-0">Reset Password</h3>
                        </div>

                        <div class="row px-3 mb-4">
                            <p class="text-muted">Enter your new password below.</p>
                        </div>

                        <!-- Show success and error messages here -->
                        <div class="row px-3">
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success"> <?= session()->getFlashdata('success') ?> </div>
                            <?php endif; ?>
                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="error-msg"> <?= session()->getFlashdata('error') ?> </div>
                            <?php endif; ?>
                            <?php if ($errors = \Config\Services::validation()->getErrors()): ?>
                                <div class="error-msg">
                                    <ul class="mb-0 pl-3">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= esc($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($token)): ?>
                            <form method="post" action="<?= base_url('auth/update-password') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="token" value="<?= esc($token) ?>">

                                <div class="row px-3">
                                    <label class="mb-1">
                                        <h6 class="mb-0 text-sm">New Password</h6>
                                    </label>
                                    <input class="mb-4" type="password" name="password" placeholder="Enter new password"
                                        required minlength="6">
                                </div>

                                <div class="row px-3">
                                    <label class="mb-1">
                                        <h6 class="mb-0 text-sm">Confirm Password</h6>
                                    </label>
                                    <input class="mb-4" type="password" name="password_confirm"
                                        placeholder="Confirm new password" required minlength="6">
                                </div>

                                <div class="row mb-3 px-3">
                                    <button type="submit" class="btn btn-blue text-center">Reset Password</button>
                                    <button type="button" class="btn btn-secondary ml-3"
                                        onclick="window.location.href='<?= base_url('auth/login') ?>'">Back to
                                        Login</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="row px-3">
                                <div class="alert alert-danger">
                                    <strong>Invalid Reset Link</strong><br>
                                    The password reset link is invalid or has expired.
                                </div>
                                <div class="row mb-3 px-3">
                                    <a href="<?= base_url('auth/forgot-password') ?>"
                                        class="btn btn-blue text-center">Request New Reset Link</a>
                                    <button type="button" class="btn btn-secondary ml-3"
                                        onclick="window.location.href='<?= base_url('auth/login') ?>'">Back to
                                        Login</button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row mb-4 px-3">
                            <small class="font-weight-bold">
                                Remember your password? <a href="<?= base_url('auth/login') ?>"
                                    class="text-danger">Login here</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue py-4">
                <div class="row px-3">
                    <small class="ml-4 ml-sm-5 mb-2">Copyright &copy; 2019. All rights reserved.</small>
                    <div class="social-contact ml-4 ml-sm-auto">
                        <span class="fa fa-facebook mr-4 text-sm"></span>
                        <span class="fa fa-google-plus mr-4 text-sm"></span>
                        <span class="fa fa-linkedin mr-4 text-sm"></span>
                        <span class="fa fa-twitter mr-4 mr-sm-5 text-sm"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>