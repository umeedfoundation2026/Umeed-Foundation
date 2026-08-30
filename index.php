<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">

    <style>
        
        /* HOME BANNER IMAGE */

.home-banner {
    width: 100%;
    min-height: 850px;
    overflow: hidden;
    position: relative;
    background: #dff5ff;
}

.home-banner img {
    width: 100%;
    height:850px;
    object-fit: cover;
    object-position: center;
    display: block;
}


/* BANNER CONTENT */

.home-banner-content {
    position: absolute;
    top: 70%;
    left: 7%;
    transform: translateY(-50%);
    max-width: 500px;
}

.home-banner-content h1 {
    color: goldenrod;
    font-size: 44px;
    margin-bottom: 10px;

}
.home-banner-content p {
    color: goldenrod;
    font-size: 18px;
    line-height: 1.7;
}


/* BANNER BUTTON */

.home-banner-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 13px 28px;
    background: goldenrod;
    color: maroon;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.3s;
}

.home-banner-btn:hover {
    background:maroon;
    color: goldenrod;
    transform: translateY(-2px);
}


/* MOBILE */

@media (max-width: 700px) {

    .home-banner {
        min-height: 350px;
    }

    .home-banner img {
        height: 350px;
    }

    .home-banner-content {
        left: 5%;
        right: 5%;
        text-align: center;
    }

    .home-banner-content h1 {
        font-size: 32px;
    }

    .home-banner-content p {
        font-size: 16px;
    }
}

    </style>
</head>

<body>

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

        <li><a href="contact.php">Contact</a></li>

        <li><a href="login.php">Login</a></li>

    </ul>

    <a href="get-help.php" class=" help-btn">Get Help</a>

</nav> 

    <section class="home-banner">

    <img src="images/team-banner.jpeg" alt="Umeed Foundation Team">

    <div class="home-banner-content">

        <h1>Umeed Foundation</h1>

        <p>
            Child Protection & Education Development
        </p>

        <a href="get-help.php" class="home-banner-btn">
            Get Help
        </a>

    </div>

</section>
    

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">

            <p class="hero-small-title">
                CHILD PROTECTION & EDUCATION
            </p>

            <h1>
                Every Child Deserves
                <span>Education & Hope</span>
            </h1>

            <p class="hero-text">
                Umeed Foundation works to support vulnerable children
                through education, protection, basic needs and community support.
            </p>

            <div class="hero-buttons">
                <a href="get-help.php" class="primary-btn">Get Help</a>
                <a href="learn-more.php" class="secondary-btn">Learn More</a>
            </div>

        </div>

    </section>
    <!-- Our Mission Section -->

<section class="mission">

    <div class="mission-heading">
        <p>OUR MISSION</p>

        <h2>
            Building a Safer and Brighter Future for Every Child
        </h2>

        <p class="mission-intro">
            Umeed Foundation works to connect vulnerable children
            with education, protection, basic support and a caring community.
        </p>
    </div>


    <div class="mission-cards">

        <div class="mission-card">
            <div class="mission-icon">🎓</div>

            <h3>Education</h3>

            <p>
                Helping children access education, learning resources
                and opportunities for a better future.
            </p>
        </div>


        <div class="mission-card">
            <div class="mission-icon">🛡️</div>

            <h3>Child Protection</h3>

            <p>
                Supporting children who may be facing unsafe or difficult
                circumstances and connecting them with appropriate support.
            </p>
        </div>


        <div class="mission-card">
            <div class="mission-icon">🤝</div>

            <h3>Community Support</h3>

            <p>
                Bringing volunteers, families and communities together
                to provide meaningful support to children in need.
            </p>
        </div>

    </div>

</section>

<!-- Our Programs Section -->

<section class="programs">

    <div class="programs-heading">

        <p>OUR PROGRAMS</p>

        <h2>How We Support Children and Families</h2>

        <p class="programs-intro">
            Our programs focus on education, protection, basic needs
            and community support to help children build a safer future.
        </p>

    </div>


    <div class="program-cards">

        <div class="program-card">

            <div class="program-icon">📚</div>

            <h3>Education Support</h3>

            <p>
                We help children access school, books, learning materials
                and educational opportunities.
            </p>

            <a href="learn-more.php" class="program-link">Learn More →</a>

        </div>


        <div class="program-card">

            <div class="program-icon">🛡️</div>

            <h3>Child Protection</h3>

            <p>
                We connect vulnerable children and families with appropriate
                protection, guidance and support services.
            </p>

            <a href="learn-more.php" class="program-link">Learn More →</a>

        </div>


        <div class="program-card">

            <div class="program-icon">🍎</div>

            <h3>Basic Needs Support</h3>

            <p>
                We provide support such as food, clothing, school supplies
                and other essential items when needed.
            </p>

            <a href="learn-more.php" class="program-link">Learn More →</a>

        </div>


        <div class="program-card">

            <div class="program-icon">🤝</div>

            <h3>Family & Community</h3>

            <p>
                We work with families, volunteers and communities to create
                lasting support for children.
            </p>

            <a href="learn-more.php" class="program-link">Learn More →</a>

        </div>

    </div>

</section>
<!-- How We Help Section -->

<section class="how-help">

    <div class="help-heading">

        <p>HOW WE HELP</p>

        <h2>From a Request to Real Support</h2>

        <p class="help-intro">
            We listen, understand the situation and connect children
            and families with appropriate support and resources.
        </p>

    </div>


    <div class="help-steps">

        <div class="help-step">

            <div class="step-number">01</div>

            <h3>Request Help</h3>

            <p>
                A parent, guardian, teacher or community member
                can contact us and share their concern.
            </p>

        </div>


        <div class="help-step">

            <div class="step-number">02</div>

            <h3>Understand the Need</h3>

            <p>
                We carefully understand the situation and identify
                what kind of support may be appropriate.
            </p>

        </div>


        <div class="help-step">

            <div class="step-number">03</div>

            <h3>Provide Support</h3>

            <p>
                Depending on the situation, we connect families
                with education, basic needs or other suitable support.
            </p>

        </div>


        <div class="help-step">

            <div class="step-number">04</div>

            <h3>Follow Up</h3>

            <p>
                We follow up to understand whether the support
                has helped and whether further assistance is needed.
            </p>

        </div>

    </div>

</section>
<!-- Statistics Section -->

<section class="statistics">

    <div class="statistics-heading">
        <p>OUR IMPACT</p>

        <h2>Making a Difference Together</h2>
    </div>


    <div class="statistics-container">

        <div class="stat-box">
            <h3>250+</h3>
            <p>Children Supported</p>
        </div>

        <div class="stat-box">
            <h3>120+</h3>
            <p>Education Cases</p>
        </div>

        <div class="stat-box">
            <h3>80+</h3>
            <p>Family Visits</p>
        </div>

        <div class="stat-box">
            <h3>50+</h3>
            <p>Community Volunteers</p>
        </div>

    </div>

</section>
<!-- Get Help Section -->

<section class="get-help-section">

    <div class="get-help-content">

        <p class="section-label">NEED SUPPORT?</p>

        <h2>We're Here to Help</h2>

        <p>
            If a child or family needs support, you can contact
            Umeed Foundation. Share your concern with us and our
            team will guide you toward appropriate help.
        </p>

        <div class="get-help-buttons">

            <a href="get-help.php" class="help-main-btn">
                Request Help
            </a>

            <div class="help-outline-btn">

            <a href="contact.php" class="help-outline-btn">
                Contact Us
            </a>

        </div>

    </div>

</section>
<!-- Volunteer / Support Section -->

<section class="volunteer-section">

    <div class="volunteer-content">

        <p class="volunteer-label">VOLUNTEER & SUPPORT</p>

        <h2>Be a Part of the Change</h2>

        <p>
            Your time, skills and support can help create better
            opportunities for children and families in need.
            Join our community and make a positive difference.
        </p>

        <div class="volunteer-options">

            <div class="volunteer-option">
                <div class="volunteer-icon">🤝</div>

                <h3>Volunteer</h3>

                <p>
                    Share your time and skills to support our
                     community activities.
                </p>

                <a href="volunteer.php" class="volunteer-btn">
                    Become a Volunteer
                </a>
            </div>


            <div class="volunteer-option">
                <div class="volunteer-icon">💙</div>

                <h3>Support Our Work</h3>

                <p>
                    Support our programs and help us provide
                    useful resources to children and families.
                </p>

                <a href="volunteer.php" class="volunteer-btn">
                    Support Us
                </a>
            </div>

        </div>

    </div>

</section>
<!-- Footer -->

<footer class="footer">

    <div class="footer-container">

        <div class="footer-about">
            <h3>Umeed Foundation</h3>

            <p>
                Working together to support children and families
                through education, protection and community support.
            </p>
        </div>


        <div class="footer-links">

            <h4>Quick Links</h4>

            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="programs.php">Programs</a>
            <a href="gallery.php">Gallery</a>
            <a href="get-help.php">Get Help</a>
            <a href="volunteer.php">Volunteer</a>
            <a href="contact.php">contact</a>
            <a href="login.php">Login</a>

        </div>


        <div class="footer-links">

            <h4>Our Programs</h4>

            <a href="#">Education Support</a>
            <a href="#">Child Protection</a>
            <a href="#">Basic Needs</a>
            <a href="#">Community Support</a>

        </div>


        <div class="footer-contact">

            <h4>Contact Us</h4>

            <p>Email: info@umeedfoundation.org</p>
            <p>Phone: +92 300 0000000</p>
            <p>Pakistan</p>

        </div>

    </div>


    <div class="footer-bottom">

        <p>
            © 2026 Umeed Foundation. All Rights Reserved.
        </p>

        <p>
            Built with care for a better future.
        </p>

    </div>

</footer>
</body>
</html>
