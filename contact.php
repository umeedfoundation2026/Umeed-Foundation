<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* CONTACT PAGE */

        .contact-hero {
            padding: 80px 7%;
            text-align: center;
            background: #e1f0fa;
        }

        .contact-hero span {
            color: #2f80c0;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .contact-hero h1 {
            color: #174a73;
            font-size: 46px;
            margin: 15px 0;
        }

        .contact-hero p {
            color: #34495e;
            font-size: 17px;
        }


        .contact-section {
            padding: 70px 7%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: #ffffff;
        }


        .contact-info,
        .contact-form {
            padding: 35px;
            border-radius: 12px;
            background: #f3f8fc;
            border: 2px solid #6fa8cc;
        }


        .contact-info h2,
        .contact-form h2 {
            color: #174a73;
            margin-bottom: 20px;
        }


        .contact-info p {
            color: #34495e;
            line-height: 1.8;
            margin-bottom: 15px;
        }


        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 13px;
            margin-bottom: 15px;

            border: 1px solid #b7d0df;
            border-radius: 6px;

            font-size: 15px;
            box-sizing: border-box;
        }


        .contact-form textarea {
            resize: vertical;
        }


        .contact-form button {
            padding: 13px 25px;

            background: #174a73;
            color: white;

            border: none;
            border-radius: 6px;

            font-size: 15px;
            font-weight: bold;

            cursor: pointer;
            transition: 0.3s;
        }


        .contact-form button:hover {
            background: #800020;
            color: #d4af37;
        }


        @media (max-width: 768px) {

            .contact-section {
                grid-template-columns: 1fr;
            }

            .contact-hero h1 {
                font-size: 36px;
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

            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="programs.php">Programs</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="get-help.php">Get Help</a></li>
            <li><a href="volunteer.php">Volunteer</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
            <li><a href="login.php">Login</a></li>

        </ul>

        <a href="get-help.php" class="help-btn">
            Get Help
        </a>

    </nav>


    <!-- HERO -->

    <section class="contact-hero">

        <span>GET IN TOUCH</span>

        <h1>Contact Umeed Foundation</h1>

        <p>
            We would love to hear from you.
            Send us a message or contact us directly.
        </p>

    </section>


    <!-- CONTACT -->

    <section class="contact-section">


        <!-- CONTACT INFORMATION -->

        <div class="contact-info">

            <h2>Contact Information</h2>

            <p>
                Have a question, suggestion or want to support
                our mission? Feel free to contact us.
            </p>

            <p>
                <strong>Email:</strong><br>
                info@umeedfoundation.com
            </p>

            <p>
                <strong>Phone:</strong><br>
                +92 300 1234567
            </p>

            <p>
                <strong>Address:</strong><br>
                Pakistan
            </p>

        </div>


        <!-- CONTACT FORM -->

        <div class="contact-form">

            <h2>Send Us a Message</h2>

            <form action="save_message.php" method="post">

                <input
                    type="text"
                    name="name"
                    placeholder="Your Name"
                    required
                >

                <input
                    type="email"
                    name="email"
                    placeholder="Your Email"
                    required
                >

                <input
                    type="text"
                    name="subject"
                    placeholder="Subject"
                    required
                >

                <textarea
                    name="message"
                    rows="5"
                    placeholder="Your Message"
                    required
                ></textarea>

                <button type="submit">
                    Send Message
                </button>

            </form>

        </div>


    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-bottom">

            <p>
                © 2026 Umeed Foundation. All Rights Reserved.
            </p>

        </div>

    </footer>


</body>

</html>