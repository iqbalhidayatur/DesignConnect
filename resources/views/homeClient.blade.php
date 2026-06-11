<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DesignConnect</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/home.css'])
</head>
<body>


    <!-- ===================== NAVBAR ===================== -->
    <nav class="navbar custom-navbar">
        <div class="container">

            <a class="navbar-brand" href="#">
                DesignConnect<span class="brand-dot"></span>
            </a>

            {{-- Desktop nav: hanya muncul di lg ke atas --}}
            <div class="navbar-center">
                <div class="nav-pills-wrap">
                    <a href="/home"        class="nav-link active">Home</a>
                    <a href="/discover"    class="nav-link">Discover</a>
                    <a href="#consultants" class="nav-link">Consultants</a>
                    <a href="#portfolio"   class="nav-link">Portfolio</a>
                    <a href="#faq"         class="nav-link">FAQ</a>
                </div>
            </div>

            <div class="navbar-right">
                <a href="/login" class="navbar-cta-btn">Sign in</a>
            </div>

            {{-- Burger: hanya muncul di bawah lg --}}
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNav"
                    aria-controls="offcanvasNav">
                <span class="navbar-toggler-icon"></span>
            </button>

        </div>
    </nav>

    <!-- Offcanvas Panel -->
    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="offcanvasNav">
        <div class="offcanvas-header">
            <span class="offcanvas-brand">
                DesignConnect<span class="brand-dot"></span>
            </span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="offcanvas-nav">
                <a href="/home"         class="offcanvas-link">Home</a>
                <a href="/discover"     class="offcanvas-link">Discover</a>
                <a href="#consultants"  class="offcanvas-link">Consultants</a>
                <a href="#portfolio"    class="offcanvas-link">Portfolio</a>
                <a href="#faq"          class="offcanvas-link">FAQ</a>
            </nav>
            <a href="/login" class="offcanvas-cta">Sign in</a>
        </div>
    </div>


    <!-- ===================== HERO ===================== -->

    <section class="hero-section" id="hero">
        <div class="container">
            <div class="hero-grid">

                <div class="hero-content">
                    <div class="hero-badge">PREMIUM TALENT NETWORK</div>
                    <h1>
                        Find the Right Designer.
                        <span>Book Expert Consultation Instantly.</span>
                    </h1>
                    <p>
                        Connect with world-class product designers, illustrators, and branding experts.
                        Skip agency fees and talk directly to the talent that moves your business forward.
                    </p>
                    <div class="hero-buttons">
                        <a href="#consultants" class="btn btn-primary hero-primary-btn">
                            Find Consultants <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="hero-image-wrapper d-none d-lg-block">
                    <div class="hero-glow hero-glow-1"></div>
                    <div class="hero-glow hero-glow-2"></div>
                    <div class="hero-card">
                        <img src="{{ asset('assets/heroHome.png') }}" alt="Hero Image">
                        <div class="hero-image-badge">
                            <i class="bi bi-star-fill"></i>
                            Top 5% of Creative Talent
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ===================== SPECIALITY ===================== -->

    <section class="speciality-section" id="speciality">
        <div class="container">

            <div class="section-header">
                <h2>Explore Specialized Expertise</h2>
                <p>Browse our diverse network of industry-leading specialists.</p>
            </div>

            <div class="speciality-grid">

                <div class="speciality-card speciality-large blue-card">
                    <i class="bi bi-palette2"></i>
                    <h3>UX/UI & Product Design</h3>
                    <span>1,200+ Experts</span>
                </div>

                <div class="speciality-card">
                    <i class="bi bi-brush"></i>
                    <h3>Branding & Identity</h3>
                </div>

                <div class="speciality-card">
                    <i class="bi bi-compass"></i>
                    <h3>Illustration</h3>
                </div>

                <div class="speciality-card">
                    <i class="bi bi-record-circle"></i>
                    <h3>Motion Graphics</h3>
                </div>

                <div class="speciality-card">
                    <i class="bi bi-box"></i>
                    <h3>3D Design</h3>
                </div>

                <div class="speciality-card speciality-large purple-card">
                    <i class="bi bi-lightbulb"></i>
                    <h3>Strategy & Consulting</h3>
                    <span>800+ Experts</span>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================== TOP RATED CONSULTANTS ===================== -->

    <section class="consultants-section" id="consultants">
        <div class="container">

            <div class="section-top">
                <div>
                    <h2>Top Rated Consultants</h2>
                    <p>Available now for high-impact consultations.</p>
                </div>
                <a href="#" class="view-all-link">View All <i class="bi bi-chevron-right"></i></a>
            </div>

            <div class="consultant-grid">

                <!-- Card 1 -->
                <div class="consultant-card">
                    <div class="consultant-header">
                        <div class="consultant-avatar-initials"
                             style="background:#e0d7f8;color:#5B5CE6;">EV</div>
                        <div>
                            <p class="consultant-name">
                                Elena Valetine
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="consultant-role">Lead UI/UX at Streamline</p>
                        </div>
                    </div>
                    <div class="tag-row">
                        <span class="tag">SAAS</span>
                        <span class="tag">DESIGN SYSTEMS</span>
                    </div>
                    <div class="rate-row">
                        <div>
                            <span class="rate-label">HOURLY RATE</span>
                            <span class="rate-value">$150</span>
                        </div>
                        <button class="book-btn">Book Now</button>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="consultant-card">
                    <div class="consultant-header">
                        <div class="consultant-avatar-initials"
                             style="background:#d1f0e4;color:#059669;">MC</div>
                        <div>
                            <p class="consultant-name">
                                Marcus Chen
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="consultant-role">Branding Specialist</p>
                        </div>
                    </div>
                    <div class="tag-row">
                        <span class="tag">LOGO</span>
                        <span class="tag">STRATEGY</span>
                    </div>
                    <div class="rate-row">
                        <div>
                            <span class="rate-label">HOURLY RATE</span>
                            <span class="rate-value">$125</span>
                        </div>
                        <button class="book-btn">Book Now</button>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="consultant-card">
                    <div class="consultant-header">
                        <div class="consultant-avatar-initials"
                             style="background:#fde8d8;color:#ea580c;">SJ</div>
                        <div>
                            <p class="consultant-name">
                                Sarah Jenkins
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="consultant-role">Illustrator & Icon Artist</p>
                        </div>
                    </div>
                    <div class="tag-row">
                        <span class="tag">VECTOR</span>
                        <span class="tag">ICONOGRAPHY</span>
                    </div>
                    <div class="rate-row">
                        <div>
                            <span class="rate-label">HOURLY RATE</span>
                            <span class="rate-value">$110</span>
                        </div>
                        <button class="book-btn">Book Now</button>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ===================== HOW IT WORKS ===================== -->

    <section class="how-section">
        <div class="container">

            <div class="section-header">
                <h2>How DesignConnect Works</h2>
                <p>Your shortcut to professional creative solutions.</p>
            </div>

            <div class="how-grid">

                <div class="how-card">
                    <div class="how-icon-wrap how-icon-blue">
                        <i class="bi bi-search"></i>
                    </div>
                    <h3>Find Your Expert</h3>
                    <p>Browse through hundreds of vetted portfolios and find the exact style and expertise you need.</p>
                </div>

                <div class="how-card">
                    <div class="how-icon-wrap how-icon-purple">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h3>Book a Consultation</h3>
                    <p>Select a time that works for you. No lengthy negotiations or complicated contracts required.</p>
                </div>

                <div class="how-card">
                    <div class="how-icon-wrap how-icon-orange">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3>Collaborate & Build</h3>
                    <p>Get expert feedback, strategy advice, or project execution directly from the source.</p>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================== PORTFOLIO ===================== -->

    <section class="portfolio-section" id="portfolio">
        <div class="container">

            <div class="section-top">
                <div>
                    <h2>Popular Portfolio Inspiration</h2>
                    <p>Featured work from our consultant network.</p>
                </div>
                <a href="#" class="view-all-link">View All <i class="bi bi-chevron-right"></i></a>
            </div>

            <div class="portfolio-grid">

                <div class="portfolio-item">
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&q=80"
                         alt="Mobile App Design">
                    <div class="portfolio-overlay"><span>Mobile App Design</span></div>
                </div>

                <div class="portfolio-item">
                    <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?w=600&q=80"
                         alt="Brand Identity">
                    <div class="portfolio-overlay"><span>Brand Identity</span></div>
                </div>

                <div class="portfolio-item">
                    <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&q=80"
                         alt="3D Illustration">
                    <div class="portfolio-overlay"><span>3D Illustration</span></div>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================== FAQ ===================== -->

    <section class="faq-section" id="faq">
        <div class="container">

            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about getting started.</p>
            </div>

            <div class="faq-list">

                <div class="faq-item open">
                    <div class="faq-question">
                        How do I know a designer is right for me?
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Each consultant has a verified portfolio, client reviews, and a detailed profile
                        outlining their skills and specialties. You can browse their past work and even
                        book a short introductory call before committing to a full session.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        What payment methods do you accept?
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        We accept all major credit cards, PayPal, and bank transfers. All payments are
                        secured through Stripe. You'll only be charged after a session is confirmed by
                        both parties.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Can I book a consultant for a long-term project?
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Absolutely. Many of our consultants are open to ongoing retainer agreements
                        or multi-week project engagements. You can discuss scope and pricing directly
                        with the consultant before starting.
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================== FOOTER ===================== -->

    <footer class="footer-section">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-4">
                    <p class="footer-brand">DesignConnect</p>
                    <p class="footer-desc">
                        The premium marketplace for design talent. Connect, collaborate,
                        and create with the world's best designers.
                    </p>
                </div>

                <div class="col-lg-2 col-6">
                    <p class="footer-title">Platform</p>
                    <ul class="footer-links">
                        <li><a href="#">Browse Talent</a></li>
                        <li><a href="#">How It Works</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Enterprise</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6">
                    <p class="footer-title">Consultants</p>
                    <ul class="footer-links">
                        <li><a href="#">Join Network</a></li>
                        <li><a href="#">Resources</a></li>
                        <li><a href="#">Community</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6">
                    <p class="footer-title">Company</p>
                    <ul class="footer-links">
                        <li><a href="#">About</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Press</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6">
                    <p class="footer-title">Legal</p>
                    <ul class="footer-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookies</a></li>
                    </ul>
                </div>

            </div>
            <div class="footer-bottom">
                <p>© {{ date('Y') }} DesignConnect. All rights reserved.</p>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/home.js'])

</body>
</html>