<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Message Sent | Umeed Foundation</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e9f7fc;
            color: #17324d;
        }

        .success-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
        }

        .success-container {
            width: 100%;
            max-width: 700px;
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(13, 49, 80, 0.15);
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 25px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #2f80c0;
            color: white;

            border-radius: 50%;
            font-size: 38px;
            font-weight: bold;
        }

        .success-container h1 {
            color: #0d3150;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .success-container h2 {
            color: #d39b18;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .success-container p {
            max-width: 560px;
            margin: 0 auto 15px;

            color: #5c7182;
            font-size: 17px;
            line-height: 1.8;
        }

        .welcome-box {
            margin: 30px 0;
            padding: 22px;

            background: #e9f7fc;
            border-left: 4px solid #2f80c0;
            border-radius: 10px;
        }

        .welcome-box p {
            margin: 0;
            color: #34566e;
            font-size: 15px;
        }

        .buttons {
            margin-top: 30px;

            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .home-btn,
        .contact-btn {
            display: inline-block;

            padding: 13px 26px;

            border-radius: 7px;

            text-decoration: none;

            font-weight: bold;

            transition: 0.3s;
        }

        .home-btn {
            background: #2f80c0;
            color: white;
        }

        .home-btn:hover {
            background: #174a73;
            transform: translateY(-2px);
        }

        .contact-btn {
            background: white;
            color: #174a73;
            border: 2px solid #174a73;
        }

        .contact-btn:hover {
            background: #174a73;
            color: white;
            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 35px;
            color: #8095a3;
            font-size: 13px;
        }

        @media (max-width: 600px) {

            .success-container {
                padding: 40px 25px;
            }

            .success-container h1 {
                font-size: 30px;
            }

            .success-container h2 {
                font-size: 21px;
            }

            .success-container p {
                font-size: 15px;
            }

        }

    </style>

</head>

<body>

<div class="success-page">

    <div class="success-container">

        <div class="success-icon">
            ✓
        </div>

        <h1>Message Sent Successfully!</h1>

        <h2>Welcome to Umeed Foundation</h2>

        <p>
            Thank you for reaching out to Umeed Foundation.
            Your message has been received successfully.
        </p>

        <div class="welcome-box">

            <p>
                We appreciate your trust and interest in our mission.
                Our team will review your message and connect with
                you when needed.
            </p>

        </div>

        <p>
            Together, we can support children, families and
            communities and make a positive difference.
        </p>


        <div class="buttons">

            <a href="index.php" class="home-btn">
                Back to Home
            </a>

            <a href="contact.php" class="contact-btn">
                Back to Contact
            </a>

        </div>


        <div class="footer-text">

            Umeed Foundation — Child Protection & Education Development

        </div>

    </div>

</div>

</body>

</html>