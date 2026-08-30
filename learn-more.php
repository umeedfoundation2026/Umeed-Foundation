
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn More - Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">
    <style>

    ```css
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5fbff;
    color: #17324d;
    line-height: 1.7;
}


/* Navigation */

.learn-navbar {
    background: #0d3150;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

.learn-logo {
    color: #f4c95d;
    font-size: 24px;
    font-weight: bold;
}

.learn-nav-links {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.learn-nav-links a {
    color: white;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s;
}

.learn-nav-links a:hover {
    color: #f4c95d;
}


/* Hero */

.learn-hero {
    min-height: 430px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 70px 20px;
    background: linear-gradient(135deg, #dff5ff, #ffffff);
}

.learn-hero-content {
    max-width: 800px;
}

.learn-small-title {
    color: #d39b18;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.learn-hero h1 {
    color: #0d3150;
    font-size: 48px;
    margin: 12px 0 18px;
}

.learn-hero p {
    font-size: 18px;
    color: #50677b;
    margin-bottom: 30px;
}

.back-btn {
    display: inline-block;
    padding: 12px 28px;
    background: #0d3150;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.3s;
}

.back-btn:hover {
    background: #d39b18;
    transform: translateY(-2px);
}


/* Introduction */

.learn-intro {
    max-width: 900px;
    margin: auto;
    padding: 70px 25px 30px;
    text-align: center;
}

.learn-intro h2,
.learn-programs h2,
.learn-approach h2 {
    color: #0d3150;
    font-size: 34px;
    margin-bottom: 15px;
}

.learn-intro p {
    color: #5c7182;
    font-size: 17px;
}


/* Program Cards */

.learn-programs {
    padding: 55px 7% 75px;
    text-align: center;
}

.learn-cards {
    margin-top: 35px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}

.learn-card {
    background: white;
    padding: 30px 24px;
    border-radius: 18px;
    border: 1px solid #d9eaf2;
    box-shadow: 0 8px 25px rgba(13, 49, 80, 0.08);
    text-align: left;
    transition: 0.3s;
}

.learn-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 14px 30px rgba(13, 49, 80, 0.14);
}

.card-icon {
    font-size: 38px;
    margin-bottom: 12px;
}

.learn-card h3 {
    color: #0d3150;
    font-size: 22px;
    margin-bottom: 10px;
}

.learn-card p {
    color: #607485;
    font-size: 15px;
}

.learn-card ul {
    margin-top: 15px;
    padding-left: 20px;
    color: #3f5a6d;
}

.learn-card li {
    margin-bottom: 5px;
}


/* Approach */

.learn-approach {
    padding: 70px 7%;
    background: #e9f7fc;
    text-align: center;
}

.approach-boxes {
    margin-top: 35px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.approach-box {
    background: white;
    padding: 28px 20px;
    border-radius: 15px;
    border-top: 4px solid #d39b18;
}

.approach-box span {
    color: #d39b18;
    font-size: 28px;
    font-weight: bold;
}

.approach-box h3 {
    color: #0d3150;
    margin: 8px 0;
}

.approach-box p {
    color: #627789;
    font-size: 14px;
}


/* CTA */

.learn-cta {
    text-align: center;
    padding: 75px 20px;
    background: #0d3150;
    color: white;
}

.learn-cta h2 {
    font-size: 36px;
    margin-bottom: 12px;
}

.learn-cta p {
    max-width: 700px;
    margin: auto;
    color: #dce9f0;
}

.cta-buttons {
    margin-top: 28px;
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.cta-help,
.cta-volunteer {
    padding: 12px 25px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
}

.cta-help {
    background: #f4c95d;
    color: #0d3150;
}

.cta-volunteer {
    border: 2px solid white;
    color: white;
}

.cta-help:hover,
.cta-volunteer:hover {
    opacity: 0.85;
}


/* Footer */

.learn-footer {
    background: #08253d;
    color: #dce9f0;
    text-align: center;
    padding: 20px;
    font-size: 14px;
}


/* Responsive */

@media (max-width: 1000px) {

    .learn-cards,
    .approach-boxes {
        grid-template-columns: repeat(2, 1fr);
    }

    .learn-hero h1 {
        font-size: 40px;
    }
}


@media (max-width: 600px) {

    .learn-navbar {
        justify-content: center;
        text-align: center;
    }

    .learn-nav-links {
        justify-content: center;
    }

    .learn-cards,
    .approach-boxes {
        grid-template-columns: 1fr;
    }

    .learn-hero h1 {
        font-size: 32px;
    }

    .learn-hero p {
        font-size: 16px;
    }


.learn-navbar {
    background: red !important;
    padding: 30px !important;
}

.learn-hero {
    background: yellow !important;
}

}


</style>
</head>

<body>

    <!-- Navigation -->
    <nav class="learn-navbar">
        <div class="learn-logo">Umeed Foundation</div>

        <div class="learn-nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="program.php">Programs</a>
            <a href="gallery.php">Gallery</a>
            <a href="get-help.php">Get Help</a>
            <a href="volunteer.php">Volunteer</a>
            <a href="contact.php">Contact</a>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="learn-hero">
        <div class="learn-hero-content">
            <span class="learn-small-title">Umeed Foundation</span>

            <h1>Learn More About Our Mission</h1>

            <p>
                Discover how Umeed Foundation works to support children,
                families, education, protection, and communities.
            </p>

            <a href="index.php" class="back-btn">Back to Home</a>
        </div>
    </section>


    <!-- Introduction -->
    <section class="learn-intro">
        <h2>How We Make a Difference</h2>

        <p>
            Umeed Foundation is committed to creating better opportunities
            for children and families. We listen to their needs, understand
            their situations, connect them with support, and follow up
            whenever help is needed.
        </p>
    </section>


    <!-- Programs -->
    <section class="learn-programs">

        <h2>Our Areas of Support</h2>

        <div class="learn-cards">

            <!-- Education -->
            <div class="learn-card">
                <div class="card-icon">📚</div>

                <h3>Education</h3>

                <p>
                    We believe education can create better opportunities
                    for children. Our support focuses on helping children
                    continue learning and develop useful skills for their future.
                </p>

                <ul>
                    <li>Learning support</li>
                    <li>Educational opportunities</li>
                    <li>Skill development</li>
                </ul>
            </div>


            <!-- Child Protection -->
            <div class="learn-card">
                <div class="card-icon">🛡️</div>

                <h3>Child Protection</h3>

                <p>
                    We work to promote a safe and supportive environment
                    for children. We listen to concerns and help connect
                    children and families with appropriate support.
                </p>

                <ul>
                    <li>Child safety awareness</li>
                    <li>Family support</li>
                    <li>Protection and guidance</li>
                </ul>
            </div>


            <!-- Basic Needs -->
            <div class="learn-card">
                <div class="card-icon">🤝</div>

                <h3>Basic Needs</h3>

                <p>
                    We support families by understanding their needs and
                    connecting them with available assistance and community
                    resources.
                </p>

                <ul>
                    <li>Family assistance</li>
                    <li>Community resources</li>
                    <li>Support connections</li>
                </ul>
            </div>


            <!-- Community Support -->
            <div class="learn-card">
                <div class="card-icon">🌍</div>

                <h3>Community Support</h3>

                <p>
                    Strong communities can create positive change. We
                    encourage people to participate, volunteer, and work
                    together to support children and families.
                </p>

                <ul>
                    <li>Community participation</li>
                    <li>Volunteer support</li>
                    <li>Positive community action</li>
                </ul>
            </div>

        </div>
    </section>


    <!-- Our Approach -->
    <section class="learn-approach">

        <h2>Our Approach</h2>

        <div class="approach-boxes">

            <div class="approach-box">
                <span>01</span>
                <h3>Listen</h3>
                <p>We listen carefully to understand people's concerns.</p>
            </div>

            <div class="approach-box">
                <span>02</span>
                <h3>Understand</h3>
                <p>We try to understand each situation and its needs.</p>
            </div>

            <div class="approach-box">
                <span>03</span>
                <h3>Connect</h3>
                <p>We connect people with suitable support and resources.</p>
            </div>

            <div class="approach-box">
                <span>04</span>
                <h3>Follow Up</h3>
                <p>We follow up to understand whether further support is needed.</p>
            </div>

        </div>

    </section>


    <!-- Call to Action -->
    <section class="learn-cta">

        <h2>Be Part of Our Mission</h2>

        <p>
            Together, we can support children, strengthen families,
            and create positive change in our communities.
        </p>

        <div class="cta-buttons">
            <a href="get-help.php" class="cta-help">Get Help</a>
            <a href="volunteer.php" class="cta-volunteer">Become a Volunteer</a>
        </div>

    </section>


    <!-- Footer -->
    <footer class="learn-footer">
        <p>&copy; 2026 Umeed Foundation. All Rights Reserved.</p>
    </footer>

</body>
</html>
```
