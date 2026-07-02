<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>ICT - IM</title>
    <!-- CSS files -->
    <link href="user/dist/css/tabler.min.css?1684106062" rel="stylesheet" />
    <link href="user/dist/css/tabler-flags.min.css?1684106062" rel="stylesheet" />
    <link href="user/dist/css/tabler-payments.min.css?1684106062" rel="stylesheet" />
    <link href="user/dist/css/tabler-vendors.min.css?1684106062" rel="stylesheet" />
    <link href="user/dist/css/demo.min.css?1684106062" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="assets/img/desktop.png">

    <style>
        @import url('user/css/rsms.me_inter_inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
    </style>
</head>

<body style=" background: radial-gradient(circle at -3.1% -4.3%, rgb(57, 255, 186) 0%, rgb(21, 38, 82) 90%)">
    <script src="./dist/js/demo-theme.min.js?1684106062"></script>
    <div class="page page-center">
        <div class="container container-tight py-4">

            <div class="card card-md">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="navbar-brand navbar-brand-autodark"><img src="user/static/Noritake Logo.png" width="120" height="45" alt=""></div>
                    </div>
                    <h2 class="h2 text-center mb-4">Login to your account</h2>
                    <form action="formhandle.php" method="POST" autocomplete="off" novalidate>
                        <div class="mb-3">
                            <label class="form-label">User Name</label>
                            <input type="email" name="empno" class="form-control" autocomplete="off">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">
                                Password
                            </label>
                            <div class="input-group input-group-flat">
                                <input type="password" name="password" class="form-control" autocomplete="off">
                            </div>
                            <label class="form-label">
                                <span class="form-label-description">
                                    <a href="contactus.php">I forgot password</a>
                                </span>
                            </label>
                        </div>
                        <div class="form-footer">
                            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Libs JS -->
        <!-- Tabler Core -->
        <script src="user/dist/js/tabler.min.js?1684106062" defer></script>
        <script src="user/dist/js/demo.min.js?1684106062" defer></script>
</body>

</html>