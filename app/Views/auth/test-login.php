<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess - Quick Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>iAssess - Quick Login Test</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('auth/login_ac') ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Account Type</label>
                                <select class="form-select" id="accountType" onchange="setCredentials()">
                                    <option value="">Select Account Type</option>
                                    <option value="owner">Property Owner</option>
                                    <option value="assessor">Property Assessor</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <hr>
                        <h6>Test Accounts:</h6>
                        <small class="text-muted">
                            <strong>Property Owner:</strong> dareyes@my.cspc.edu.ph / password123<br>
                            <strong>Assessor:</strong> assessor@iassess.local / assessor123<br>
                            <strong>Admin:</strong> admin@iassess.local / admin123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setCredentials() {
            const accountType = document.getElementById('accountType').value;
            const emailField = document.getElementById('email');
            const passwordField = document.getElementById('password');

            switch (accountType) {
                case 'owner':
                    emailField.value = 'dareyes@my.cspc.edu.ph';
                    passwordField.value = 'password123';
                    break;
                case 'assessor':
                    emailField.value = 'assessor@iassess.local';
                    passwordField.value = 'assessor123';
                    break;
                case 'admin':
                    emailField.value = 'admin@iassess.local';
                    passwordField.value = 'admin123';
                    break;
                default:
                    emailField.value = '';
                    passwordField.value = '';
            }
        }
    </script>
</body>

</html>