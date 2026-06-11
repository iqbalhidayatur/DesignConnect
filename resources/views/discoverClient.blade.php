<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover — DesignConnect</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/discoverClient.css'])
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
                    <a href="/home"        class="nav-link">Home</a>
                    <a href="/discover"    class="nav-link active">Discover</a>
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
    <div class="page-wrapper">
        <div class="discover-hero">
            <h1>Find the right <span>designer</span><br>for your project</h1>
            <p>Browse verified design consultants across UI/UX, branding, illustration, and more.</p>
            <div class="discover-search-wrap">
                <input class="form-control" id="searchInput" placeholder="Search by skill, name, or category...">
                <button class="search-btn">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </div>

    <!-- ===================== CAROUSEL ===================== -->
    <div class="carousel-section">
        <div class="carousel-track">

            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=800&auto=format&fit=crop" alt="UI/UX Design">
                <div class="portfolio-overlay"><span>UI/UX Design</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1720329461017-d6ed9f66beb5?q=80&w=800&auto=format&fit=crop" alt="Brand Design">
                <div class="portfolio-overlay"><span>Brand Design</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1586868538513-51335a0c5337?q=80&w=800&auto=format&fit=crop" alt="3D Illustration">
                <div class="portfolio-overlay"><span>3D Illustration</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1725347740938-73127ed5d91c?q=80&w=800&auto=format&fit=crop" alt="Motion Graphic">
                <div class="portfolio-overlay"><span>Motion Graphic</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1580196969807-cc6de06c05be?q=80&w=800&auto=format&fit=crop" alt="Illustration">
                <div class="portfolio-overlay"><span>Illustration</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1588600878108-578307a3cc9d?q=80&w=800&auto=format&fit=crop" alt="Product Design">
                <div class="portfolio-overlay"><span>Product Design</span></div>
            </div>
            {{-- duplicate untuk seamless loop --}}
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=800&auto=format&fit=crop" alt="UI/UX Design">
                <div class="portfolio-overlay"><span>UI/UX Design</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1720329461017-d6ed9f66beb5?q=80&w=800&auto=format&fit=crop" alt="Brand Design">
                <div class="portfolio-overlay"><span>Brand Design</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1586868538513-51335a0c5337?q=80&w=800&auto=format&fit=crop" alt="3D Illustration">
                <div class="portfolio-overlay"><span>3D Illustration</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1725347740938-73127ed5d91c?q=80&w=800&auto=format&fit=crop" alt="Motion Graphic">
                <div class="portfolio-overlay"><span>Motion Graphic</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1580196969807-cc6de06c05be?q=80&w=800&auto=format&fit=crop" alt="Illustration">
                <div class="portfolio-overlay"><span>Illustration</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1588600878108-578307a3cc9d?q=80&w=800&auto=format&fit=crop" alt="Product Design">
                <div class="portfolio-overlay"><span>Product Design</span></div>
            </div>
            <div class="carousel-card">
                <img src="https://images.unsplash.com/photo-1580196969807-cc6de06c05be?q=80&w=800&auto=format&fit=crop" alt="Illustration">
                <div class="portfolio-overlay"><span>Illustration</span></div>
            </div>

        </div>
    </div>

    <!-- ===================== DISCOVERY GRID ===================== -->
    <div class="page-wrapper">
        <div class="discovery-section">

            <div class="section-header">
                <div>
                    <h2>Featured Designers</h2>
                    <p>Handpicked talent ready to bring your vision to life</p>
                </div>
                <a href="#" class="see-all-btn">See all</a>
            </div>

            <div class="filter-bar">
                <button class="filter-chip active">All</button>
                <button class="filter-chip">UI/UX</button>
                <button class="filter-chip">Branding</button>
                <button class="filter-chip">Illustration</button>
                <button class="filter-chip">3D</button>
                <button class="filter-chip">Motion</button>
            </div>

            <div class="discovery-grid row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=600&auto=format&fit=crop" alt="Sarah Jenkins">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Sarah Jenkins
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">Illustrator & Icon Artist</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">Vector</span>
                            <span class="tag">Iconography</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.9
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1720329461017-d6ed9f66beb5?q=80&w=600&auto=format&fit=crop" alt="Alex Tan">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Alex Tan
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">Brand & Identity Designer</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">Branding</span>
                            <span class="tag">Identity</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.8
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1580196969807-cc6de06c05be?q=80&w=600&auto=format&fit=crop" alt="Mia Reyes">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Mia Reyes
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">UI/UX Designer</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">UI Design</span>
                            <span class="tag">Prototyping</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 5.0
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1588600878108-578307a3cc9d?q=80&w=600&auto=format&fit=crop" alt="Jordan Lee">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Jordan Lee
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">3D & Motion Designer</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">3D</span>
                            <span class="tag">Motion</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.7
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1586868538513-51335a0c5337?q=80&w=600&auto=format&fit=crop" alt="Rena Park">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Rena Park
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">Product Strategy Designer</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">Strategy</span>
                            <span class="tag">Research</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.9
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1725347740938-73127ed5d91c?q=80&w=600&auto=format&fit=crop" alt="Kai Nguyen">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Kai Nguyen
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">Motion Graphic Designer</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">Motion</span>
                            <span class="tag">After Effects</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.6
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=600&auto=format&fit=crop" alt="Dani Mora">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Dani Mora
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">Web & App Designer</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">Web</span>
                            <span class="tag">Mobile</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.8
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="discovery-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1580196969807-cc6de06c05be?q=80&w=600&auto=format&fit=crop" alt="Hana Kim">
                        </div>
                        <div class="discovery-header">
                            <p class="discovery-name">
                                Hana Kim
                                <i class="bi bi-patch-check-fill verified-badge"></i>
                            </p>
                            <p class="discovery-role">Editorial Illustrator</p>
                        </div>
                        <div class="tag-row">
                            <span class="tag">Editorial</span>
                            <span class="tag">Digital Art</span>
                        </div>
                        <div class="card-footer-row">
                            <span class="card-rating">
                                <i class="bi bi-star-fill"></i> 4.9
                            </span>
                            <button class="view-btn">View Profile</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ===================== FOOTER ===================== -->
    <footer class="site-footer">
        <div class="footer-inner">
            <span class="footer-brand">
                DesignConnect<span class="brand-dot"></span>
            </span>
            <span class="footer-copy">© 2024 DesignConnect. All rights reserved.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>