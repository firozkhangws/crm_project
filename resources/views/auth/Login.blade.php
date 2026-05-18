<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kajabi Style Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .sectionlogin_wrapper .dashboard_img {
            width: 100%;
            height: 97vh;
        }

        .sectionlogin_wrapper {
            height: 100vh;
            background-color: #EEF5FD;
        }

        .sectionlogin_wrapper .account_ligin {
            border-bottom: 1px solid #e5e5e5;
            padding: 0px 30px;
        }

        .sectionlogin_wrapper .form-tag_title {
            padding: 0px 30px 0px 30px;
        }

        /* RIGHT SIDE */

        .sectionlogin_wrapper .login_right {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 0px;
            position: relative;
        }



        .sectionlogin_wrapper .login_card {
            background: #fff;
            border-radius: 40px;
            padding: 30px 0px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
        }

        .sectionlogin_wrapper .login_card h2 {
            font-size: 26px;
            font-weight: 500;
            color: #262833;
        }

        .sectionlogin_wrapper .login_card p {
            color: #676970;
            margin-bottom: 22px;
            font-size: 16px;
            font-weight: 500;
        }

        .sectionlogin_wrapper .form_group {
            margin-top: 22px;
            margin-bottom: 0px;
        }

        .sectionlogin_wrapper .form_group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
            color: #696C8C;
            text-transform: uppercase;
        }

        .sectionlogin_wrapper .form_group input {
            width: 100%;
            height: 48px;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 0 18px;
            font-size: 14px;
            font-weight: 500;
            outline: none;
            transition: 0.3s;
        }

        .sectionlogin_wrapper .form_group input:focus {
            border-color: #0066ff;
            box-shadow: 0 0 0 4px rgba(0, 102, 255, 0.1);
        }

        .sectionlogin_wrapper .password_box {
            position: relative;
        }

        .sectionlogin_wrapper .password_box span {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
            cursor: pointer;
            font-size: 18px;
        }

        .sectionlogin_wrapper .login_bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 10px;
        }

        .sectionlogin_wrapper .login_btn {
            min-width: 246px;
            height: 44px;
            border: none;
            border-radius: 10px;
            background-color: #007AFF;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        .sectionlogin_wrapper .login_btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(13, 110, 253, 0.25);
        }

        .sectionlogin_wrapper .forgot_link {
            font-size: 14px;
            text-decoration: none;
            color: #696C8C;
            font-weight: 500;
            padding-top: 10px;
        }

        .sectionlogin_wrapper .login_left {
            border-radius: 40px;
            overflow: hidden;
            padding: 10px 0px;
        }

        .sectionlogin_wrapper .forgot_link:hover {
            color: #0056d6;
        }

        .sectionlogin_wrapper .logo {
            margin-bottom: 25px;
        }

        .logog {
            position: absolute;
            top: 0px;
        }


        @media (max-width:991px) {
            .sectionlogin_wrapper .centerderr {
                height: 100vh;
            }

            .sectionlogin_wrapper .dashboard_img {
                height: 91vh;
            }

            .sectionlogin_wrapper .form-tag_title {
                padding: 0px 20px 0px 20px;
            }

            .sectionlogin_wrapper .account_ligin {
                padding: 0px 20px;
            }

            .sectionlogin_wrapper .login_card {
                border-radius: 20px;
                padding: 20px 0px;
            }


        }

        @media (max-width:767px) {
            .sectionlogin_wrapper .img_mobile {
                display: none;
            }

            .sectionlogin_wrapper .login_card p {
                margin-bottom: 20px;
            }

        }
    </style>
</head>

<body>

    <section class="sectionlogin_wrapper">

        <div class="container-fluid">
            <div class="login_wrapper">
                <div class="row align-items-center  centerderr">

                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 img_mobile">
                        <!-- LEFT SIDE -->
                        <div class="login_left">
                            <!-- YOUR FULL IMAGE -->
                            <img src="{{asset('asset/image/loginimg.png')}}" height="100%" alt="CRM Dashboard" class="dashboard_img">

                        </div>
                    </div>
                    <!-- RIGHT SIDE -->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <div class="login_right">

                            <div class="logo">
                                <!-- YOUR FULL IMAGE -->
                                <img src="{{asset('asset/image/enterprise-blue.png')}}" alt="enterprise" class="logog">

                            </div>

                            <form method="POST" action="{{ route('admin.authenticate') }}" class="login_card">
                                @csrf
                                <div class="account_ligin">
                                    <h2>Login to your account</h2>
                                    <p>Enter your details to login into your account</p>
                                </div>

                                <div class="form-tag_title">
                                    <div class="form_group">
                                        <label>Company Email</label>
                                        <input type="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="e.g. companyemail@gmail.com">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form_group">
                                        <label>Password</label>

                                        <div class="password_box">
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="**********" id="password">
                                            @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span id="togglePassword">

                                                <!-- EYE OPEN -->
                                                <svg id="eyeOpen" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">

                                                    <path
                                                        d="M1 12C1 12 5 4 12 4C19 4 23 12 23 12C23 12 19 20 12 20C5 20 1 12 1 12Z"
                                                        stroke="black" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />

                                                    <circle cx="12" cy="12" r="3" stroke="black" stroke-width="2" />
                                                </svg>

                                                <!-- EYE CLOSE -->
                                                <svg id="eyeClose" width="18" height="18" viewBox="0 0 18 18"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg"
                                                    style="display:none;">

                                                    <g opacity="0.7">
                                                        <path
                                                            d="M13.455 13.455C12.1729 14.4323 10.6118 14.9737 9 15C3.75 15 0.75 9.00002 0.75 9.00002C1.68292 7.26144 2.97685 5.74247 4.545 4.54502M7.425 3.18002C7.94125 3.05918 8.4698 2.99877 9 3.00002C14.25 3.00002 17.25 9.00002 17.25 9.00002C16.7947 9.85172 16.2518 10.6536 15.63 11.3925M10.59 10.59C10.384 10.8111 10.1356 10.9884 9.85961 11.1114C9.58362 11.2343 9.28568 11.3005 8.98357 11.3058C8.68146 11.3111 8.38137 11.2555 8.10121 11.1424C7.82104 11.0292 7.56654 10.8608 7.35288 10.6471C7.13923 10.4335 6.97079 10.179 6.85763 9.89881C6.74447 9.61865 6.68889 9.31856 6.69423 9.01645C6.69956 8.71434 6.76568 8.4164 6.88866 8.1404C7.01163 7.86441 7.18894 7.61601 7.41 7.41002"
                                                            stroke="black" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />

                                                        <path d="M0.75 0.75L17.25 17.25" stroke="black"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </g>
                                                </svg>

                                            </span>
                                        </div>

                                    </div>

                                    <div class="text-end">
                                        <a href="#" class="forgot_link">
                                            FORGOT PASSWORD?
                                        </a>
                                    </div>

                                    <div class="login_bottom">
                                        <button type="submit" class="login_btn">
                                            Login
                                        </button>


                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
    <!-- dashboard start  -->


    <script>
        const password = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");

        const eyeOpen = document.getElementById("eyeOpen");
        const eyeClose = document.getElementById("eyeClose");

        togglePassword.addEventListener("click", function () {

            if (password.type === "password") {

                password.type = "text";

                eyeOpen.style.display = "none";
                eyeClose.style.display = "block";

            } else {

                password.type = "password";

                eyeOpen.style.display = "block";
                eyeClose.style.display = "none";
            }

        });
    </script>


</body>

</html>