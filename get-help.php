<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Get Help | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="logo">
            <div class="logo-circle">U</div>

            <div class="logo-text">
                <h2>Umeed Foundation</h2>
                <span>Hope for Every Child</span>
            </div>
        </div>

        <nav class="navbar">

            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="programs.php">Programs</a>
            <a href="gallery.php">Gallery</a>
            <a href="get-help.php" class="active">Get Help</a>
            <a href="volunteer.php">Volunteer</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>

        </nav>

    </header>


    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <span>GET SUPPORT</span>

            <h1>You Are Not Alone</h1>

            <p>
                If you or your family need support,
                Umeed Foundation is here to help.
            </p>

        </div>

    </section>


    <!-- TWO SUPPORT CARDS -->
    <section class="support-section">

        <div class="section-heading">

            <span>HOW WE HELP</span>

            <h2>Support We Provide</h2>

        </div>


        <div class="support-cards">

            <!-- Card 1 -->
            <div class="support-card">

                <div class="card-icon">📚</div>

                <h3>Education Support</h3>

                <p>
                    We support children with books,
                    stationery, school bags and other
                    educational needs.
                </p>

            </div>


            <!-- Card 2 -->
            <div class="support-card">

                <div class="card-icon">🤝</div>

                <h3>Basic Needs Support</h3>

                <p>
                    We provide support for food,
                    clothing and other basic needs
                    of children and families.
                </p>

            </div>

        </div>

    </section>


   
                    and contact you.
                </p>

            </div>


            <!-- REQUEST HELP FORM -->
<section class="form-section">

    <div class="form-container">

        <div class="form-heading">

            <span>REQUEST HELP</span>

            <h2>How Can We Help?</h2>

            <p>
                Please fill in the form below.
                Our team will review your request
                and contact you.
            </p>

        </div>


        <form action="save_help.php" method="post" class="help-form">

            <!-- Name & Phone -->
            <div class="form-row">

                <div class="form-group">

                    <label for="full_name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        placeholder="Enter your full name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        required
                    >

                </div>

            </div>


            <!-- Email & Category -->
            <div class="form-row">

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                    >

                </div>


                <div class="form-group">

                    <label for="category">
                        Help Category
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                    >

                        <option value="">
                            Select support needed
                        </option>

                        <option value="education">
                            Education Support
                        </option>

                        <option value="basic_needs">
                            Basic Needs Support
                        </option>

                        <option value="other">
                            Other Support
                        </option>

                    </select>

                </div>

            </div>


            <!-- Number of Children -->
            <div class="form-group">

                <label for="children">
                    Number of Children
                </label>

                <input
                    type="number"
                    id="children"
                    name="children"
                    min="1"
                    placeholder="Enter number of children"
                    required
                >

            </div>


            <!-- Message -->
            <div class="form-group">

                <label for="message">
                    Describe Your Need
                </label>

                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Please describe how we can help..."
                    required
                ></textarea>

            </div>


            <!-- Submit Button -->
            <button
                type="submit"
                class="submit-btn"
            >
                Submit Help Request
            </button>

        </form>

    </div>

</section>

                      

               

                           


        </div>

    </section>


    <!-- CTA -->
    <section class="cta">

        <h2>Need More Information?</h2>

        <p>
            Our team is here to listen and support you.
        </p>

        <a href="contact.php">
            Contact Us
        </a>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-content">

            <div class="footer-about">

                <h3>Umeed Foundation</h3>

                <p>
                    Creating hope, supporting children
                    and building a better future.
                </p>

            </div>


            <div class="footer-links">

                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="programs.php">Programs</a>
                <a href="gallery.php">Gallery</a>
                <a href="get-help.php">Get Help</a>
                <a href="volunteer">Volunteer</a>
                <a href="contact.php">Contact</a>
                <a href="login.php">Login</a>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                © 2026 Umeed Foundation. All Rights Reserved.
            </p>

        </div>

    </footer>

</body>
</html>