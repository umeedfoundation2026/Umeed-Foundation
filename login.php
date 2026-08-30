<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Umeed Foundation</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef6fb;
            color: #174a73;
        }

        /* NAVBAR */

        .navbar {
            background: #123b5d;
            padding: 16px 6%;

            display: flex;
            align-items: center;
            justify-content: space-between;

            box-shadow: 0 3px 12px rgba(0,0,0,0.18);
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;

            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;

            font-size: 14px;
            font-weight: bold;

            transition: 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #f2c14e;
        }


        /* LOGIN SECTION */

        .login-section {
            min-height: 650px;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 60px 20px;

            background: linear-gradient(
                135deg,
                #dcecf7,
                #f8fbfd
            );
        }


        /* LOGIN BOX */

        .login-box {
            width: 100%;
            max-width: 450px;

            background: white;

            padding: 45px 40px;

            border-radius: 14px;

            box-shadow: 0 10px 35px rgba(23,74,115,0.18);

            text-align: center;
        }

        .login-box > span {
            color: #2f80c0;

            font-size: 13px;
            font-weight: bold;

            letter-spacing: 2px;
        }

        .login-box h1 {
            color: #174a73;

            font-size: 38px;

            margin: 12px 0;
        }

        .login-box p {
            color: #5d6d7e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 30px;
        }


        /* FORM */

        .login-box form {
            text-align: left;
        }

        .login-box label {
            display: block;

            color: #174a73;

            font-size: 14px;
            font-weight: bold;

            margin-bottom: 7px;
        }

        .login-box input {
            width: 100%;

            padding: 13px 14px;

            margin-bottom: 20px;

            border: 1px solid #b9cbd8;

            border-radius: 7px;

            font-size: 14px;

            outline: none;

            transition: 0.3s;
        }

        .login-box input:focus {
            border-color: #2f80c0;

            box-shadow: 0 0 0 3px rgba(47,128,192,0.12);
        }


        /* LOGIN BUTTON */

        .login-box button {
            width: 100%;

            padding: 13px;

            background: #2f80c0;

            color: white;

            border: none;

            border-radius: 7px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .login-box button:hover {
            background: #174a73;

            transform: translateY(-2px);
        }


        /* FOOTER */

        .footer {
            background: #123b5d;

            color: white;

            text-align: center;

            padding: 22px;
        }

        .footer p {
            color: #d9eaf5;

            font-size: 13px;
        }


        /* MOBILE */

        @media (max-width: 800px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

        }

    </style>

</head>


<body>


<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        Umeed Foundation
    </div>


    <ul class="nav-links">

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="about.php">About Us</a>
        </li>

        <li>
            <a href="programs.php">Programs</a>
        </li>

        <li>
            <a href="gallery.php">Gallery</a>
        </li>

        <li>
            <a href="get-help.php">Get Help</a>
        </li>

        <li>
            <a href="volunteer.php">Volunteer</a>
        </li>

        <li>
            <a href="contact.php">Contact</a>
        </li>

        <li>
            <a href="login.php" class="active">Login</a>
        </li>

    </ul>

</nav>


<!-- LOGIN -->

<section class="login-section">

    <div class="login-box">

        <span>WELCOME BACK</span>

        <h1>Login</h1>

        <p>
            Login to access your Umeed Foundation account.
        </p>


        <form action="login-success.php" method="post">

            <label for="email">
                Email Address
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >


            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >


            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

    </div>

</section>


<!-- FOOTER -->

<footer class="footer">

    <p>
        © 2026 Umeed Foundation. All Rights Reserved.
    </p>

</footer>


</body>

</html>