<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>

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
            color: #000000;
            /* Black */
            overflow-x: hidden;
            height: 100%;
            background-color: #f8eedf;
            /* Cream/Off-white */
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
        }

        .card0 {
            box-shadow: 0px 4px 8px 0px rgba(142, 22, 22, 0.3);
            /* Dark Red shadow */
            border-radius: 0px;
            background-color: #f8eedf;
            /* Cream */
        }

        .card2 {
            margin: 0px 40px;
            background-color: #fff;
            /* white for the form card */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(142, 22, 22, 0.15);
            color: #000000;
            /* Black text */
        }

        .logo {
            width: 200px;
            height: 100px;
            margin-top: 20px;
            margin-left: 35px;
        }

        .image {
            width: 360px;
            height: 280px;
        }

        .border-line {
            border-right: 1px solid #e8c999;
            /* Beige */
        }

        .facebook,
        .twitter,
        .linkedin {
            color: #fff;
            font-size: 18px;
            padding-top: 5px;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
        }

        .facebook {
            background-color: #8e1616;
        }

        /* Dark Red */
        .twitter {
            background-color: #e8c999;
            color: #8e1616;
        }

        /* Beige bg with dark red text */
        .linkedin {
            background-color: #8e1616;
        }

        .facebook:hover,
        .twitter:hover,
        .linkedin:hover {
            opacity: 0.8;
            transition: 0.3s;
        }

        .line {
            height: 1px;
            width: 45%;
            background-color: #e8c999;
            /* Beige */
            margin-top: 10px;
        }

        .or {
            width: 10%;
            font-weight: bold;
            color: #8e1616;
            /* Dark Red */
        }

        input,
        textarea {
            padding: 10px 12px;
            border: 1px solid #8e1616;
            /* Dark Red */
            border-radius: 2px;
            margin-bottom: 5px;
            width: 100%;
            color: #2C3E50;
            font-size: 14px;
            letter-spacing: 1px;
            background-color: #f8eedf;
            /* Cream */
        }

        input:focus,
        textarea:focus {
            border: 1px solid #8e1616;
            /* Dark Red */
            outline-width: 0;
            background-color: #fff;
            /* White on focus */
        }

        button:focus {
            outline-width: 0;
        }

        a {
            color: #8e1616;
            /* Dark Red */
            cursor: pointer;
        }

        .btn-blue {
            background-color: #8e1616;
            /* Dark Red */
            width: 150px;
            color: #f8eedf;
            /* Cream */
            border-radius: 2px;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-blue:hover {
            background-color: #6b0f0f;
            /* Darker Red */
            color: #f8eedf;
        }

        .bg-blue {
            color: #f8eedf;
            /* Cream */
            background-color: #8e1616;
            /* Dark Red */
            padding: 1rem 0;
        }

        .success-msg {
            color: #8e1616;
            /* Dark Red */
            font-weight: bold;
            margin-bottom: 15px;
        }

        .error-msg {
            color: #8e1616;
            /* Dark Red */
            font-weight: bold;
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
                            <img src="https://i.imgur.com/CXQmsmF.png" class="logo" alt="Logo" />
                        </div>
                        <div class="row px-3 justify-content-center mt-4 mb-5 border-line">
                            <img src="https://i.imgur.com/uNGdWHi.png" class="image" alt="Illustration" />
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card2 card border-0 px-4 py-5">
                        <div class="row mb-4 px-3">
                            <h4 style="color: #8e1616;">Register</h4>
                        </div>

                        <!-- Success message -->
                        <div class="row px-3">
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="success-msg"><?= session()->getFlashdata('success') ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Validation errors -->
                        <div class="row px-3">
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

                        <form method="post" action="<?= base_url('auth/register') ?>">
                            <?= csrf_field() ?>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">First Name</h6>
                                </label>
                                <input
                                    type="text"
                                    name="firstname"
                                    placeholder="First Name"
                                    value="<?= old('firstname') ?>"
                                    required>
                            </div>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">Last Name</h6>
                                </label>
                                <input
                                    type="text"
                                    name="lastname"
                                    placeholder="Last Name"
                                    value="<?= old('lastname') ?>"
                                    required>
                            </div>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">Email Address</h6>
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    placeholder="Email"
                                    value="<?= old('email') ?>"
                                    required>
                            </div>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">Phone</h6>
                                </label>
                                <input
                                    type="text"
                                    name="phone"
                                    placeholder="Phone"
                                    value="<?= old('phone') ?>"
                                    required>
                            </div>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">Password</h6>
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Password"
                                    required>
                            </div>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">Confirm Password</h6>
                                </label>
                                <input
                                    type="password"
                                    name="pass_confirm"
                                    placeholder="Confirm Password"
                                    required>
                            </div>
                            <div class="row px-3">
                                <label class="mb-1">
                                    <h6 class="mb-0 text-sm" style="color:#8e1616;">Role</h6>
                                </label>
                                <select name="role" class="form-control" required>
                                    <option value="">Select a role</option>
                                    <option value="owner" <?= old('role') == 'owner' ? 'selected' : '' ?>>Owner</option>
                                    <option value="assessor" <?= old('role') == 'assessor' ? 'selected' : '' ?>>Assessor</option>
                                    <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                            <div class="row mb-3 px-3">
                                <button type="submit" class="btn btn-blue text-center">Register</button>
                            </div>
                        </form>

                        <div class="row mb-4 px-3">
                            <small class="font-weight-bold" style="color:#8e1616;">
                                Already have an account? <a href="login" style="color:#8e1616; text-decoration: underline;">Login</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue py-4">
                <div class="row px-3">
                    <small class="ml-4 ml-sm-5 mb-2">&copy; 2019. All rights reserved.</small>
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