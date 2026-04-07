<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Central Switch - Sri Lanka's #1 Data Integration Platform</title>
  <meta name="description" content="Central Switch is Sri Lanka's first centralized data integration platform connecting multiple systems into one unified real-time ecosystem.">
  <meta name="keywords" content="Central Switch, data integration, Sri Lanka, API, middleware, real-time data, system integration, pharmacy, ERP, POS">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    /* ── Custom Central Switch overrides ── */
    :root {
      --cs-orange: #ff4a17;
      --cs-orange-dark: #d93d10;
      --cs-dark: #0d1117;
      --cs-dark2: #161b22;
    }

    /* Stats bar */
    .stats-bar {
      background: var(--cs-dark2);
      padding: 18px 0;
      border-bottom: 1px solid rgba(255,74,23,0.2);
    }
    .stats-bar .stat-item {
      text-align: center;
      color: #fff;
    }
    .stats-bar .stat-num {
      font-size: 28px;
      font-weight: 700;
      color: var(--cs-orange);
      line-height: 1;
    }
    .stats-bar .stat-label {
      font-size: 12px;
      color: rgba(255,255,255,0.6);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-top: 4px;
    }

    /* How it works flow */
    .flow-steps {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 0;
      margin: 40px 0;
    }
    .flow-step {
      background: #fff;
      border: 1.5px solid #e9ecef;
      border-radius: 12px;
      padding: 20px 18px;
      text-align: center;
      width: 140px;
      position: relative;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .flow-step:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(255,74,23,0.12); }
    .flow-step .step-num {
      width: 32px; height: 32px;
      background: var(--cs-orange);
      color: #fff; font-weight: 700; font-size: 14px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 10px;
    }
    .flow-step .step-title { font-size: 13px; font-weight: 600; color: #222; line-height: 1.3; }
    .flow-step .step-desc { font-size: 11px; color: #666; margin-top: 5px; line-height: 1.4; }
    .flow-arrow { font-size: 20px; color: var(--cs-orange); padding: 0 8px; flex-shrink: 0; }

    /* Architecture diagram */
    .arch-diagram {
      background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
      border-radius: 16px;
      padding: 30px;
      border: 1px solid #e9ecef;
      position: relative;
      overflow: hidden;
    }
    .arch-diagram::before {
      content: '';
      position: absolute;
      top: -40px; right: -40px;
      width: 200px; height: 200px;
      background: radial-gradient(circle, rgba(255,74,23,0.06) 0%, transparent 70%);
      border-radius: 50%;
    }
    .arch-center {
      background: linear-gradient(135deg, var(--cs-orange), var(--cs-orange-dark));
      color: #fff;
      border-radius: 12px;
      padding: 16px 24px;
      text-align: center;
      font-weight: 700;
      font-size: 16px;
      box-shadow: 0 4px 20px rgba(255,74,23,0.3);
    }
    .arch-center small { display: block; font-weight: 400; font-size: 11px; opacity: 0.85; margin-top: 3px; }
    .arch-node {
      background: #fff;
      border: 1.5px solid #dee2e6;
      border-radius: 10px;
      padding: 10px 14px;
      text-align: center;
      font-size: 12px;
      font-weight: 600;
      color: #333;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      transition: border-color 0.2s;
    }
    .arch-node:hover { border-color: var(--cs-orange); }
    .arch-node i { display: block; font-size: 20px; color: var(--cs-orange); margin-bottom: 6px; }
    .arch-connector {
      display: flex; align-items: center; justify-content: center;
      color: var(--cs-orange); font-size: 14px; font-weight: 600;
    }

    /* Comparison table */
    .comparison-table { border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .comparison-table thead th { font-size: 15px; font-weight: 700; }
    .comparison-table .col-bad { background: #fff5f5; color: #c0392b; }
    .comparison-table .col-good { background: #f0fff4; color: #1a7a3f; }
    .comparison-table tbody td { padding: 10px 16px; font-size: 14px; vertical-align: middle; }
    .comparison-table tbody tr:nth-child(even) td { background: rgba(0,0,0,0.02); }

    /* Stock table */
    .stock-table { border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
    .stock-table thead { background: var(--cs-dark); color: #fff; }
    .stock-table thead th { padding: 12px 16px; font-size: 13px; font-weight: 600; }
    .stock-table tbody td { padding: 11px 16px; font-size: 13px; vertical-align: middle; border-bottom: 1px solid #f0f0f0; }
    .badge-ok { background: #d4edda; color: #1a7a3f; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-low { background: #fff3cd; color: #856404; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-crit { background: #f8d7da; color: #842029; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }

    /* Code block */
    .cs-code {
      background: var(--cs-dark);
      color: #e6edf3;
      border-radius: 12px;
      padding: 20px 24px;
      font-family: 'Courier New', monospace;
      font-size: 13px;
      line-height: 1.7;
      overflow-x: auto;
      border: 1px solid rgba(255,255,255,0.08);
    }
    .cs-code .c-key { color: #79c0ff; }
    .cs-code .c-str { color: #a5d6ff; }
    .cs-code .c-val { color: #ffa657; }
    .cs-code .c-comment { color: #8b949e; }
    .cs-code .c-arrow { color: var(--cs-orange); font-weight: 700; }

    /* Industry cards */
    .industry-card {
      background: #fff;
      border: 1px solid #e9ecef;
      border-radius: 12px;
      padding: 20px;
      height: 100%;
      transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
    }
    .industry-card:hover {
      border-color: var(--cs-orange);
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(255,74,23,0.10);
    }
    .industry-card i { font-size: 28px; color: var(--cs-orange); margin-bottom: 12px; display: block; }
    .industry-card h5 { font-size: 15px; font-weight: 700; margin-bottom: 6px; }
    .industry-card p { font-size: 13px; color: #666; margin: 0; line-height: 1.5; }

    /* Advantage cards */
    .advantage-card {
      border-left: 3px solid var(--cs-orange);
      padding: 16px 20px;
      background: #fff;
      border-radius: 0 10px 10px 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      height: 100%;
    }
    .advantage-card i { font-size: 22px; color: var(--cs-orange); margin-bottom: 10px; display: block; }
    .advantage-card h5 { font-size: 14px; font-weight: 700; margin-bottom: 6px; }
    .advantage-card p { font-size: 13px; color: #666; margin: 0; line-height: 1.5; }

    /* Future cards */
    .future-card {
      background: linear-gradient(135deg, var(--cs-dark2), #1c2333);
      color: #fff;
      border-radius: 12px;
      padding: 24px;
      height: 100%;
      border: 1px solid rgba(255,74,23,0.2);
    }
    .future-card i { font-size: 28px; color: var(--cs-orange); margin-bottom: 12px; display: block; }
    .future-card h5 { font-size: 15px; font-weight: 700; margin-bottom: 8px; }
    .future-card p { font-size: 13px; color: rgba(255,255,255,0.65); margin: 0; line-height: 1.6; }

    /* Audience cards */
    .audience-card {
      border-radius: 14px;
      padding: 28px 24px;
      height: 100%;
    }
    .audience-card.biz { background: linear-gradient(135deg, #fff8f6, #fff); border: 1.5px solid rgba(255,74,23,0.2); }
    .audience-card.dev { background: linear-gradient(135deg, var(--cs-dark), #1c2333); color: #fff; }
    .audience-card.gov { background: linear-gradient(135deg, #f0f4ff, #fff); border: 1.5px solid rgba(37,99,235,0.2); }
    .audience-card h4 { font-size: 18px; font-weight: 700; margin-bottom: 16px; }
    .audience-card.dev h4 { color: var(--cs-orange); }
    .audience-card ul { list-style: none; padding: 0; margin: 0; }
    .audience-card ul li { padding: 6px 0; font-size: 14px; display: flex; align-items: flex-start; gap: 8px; }
    .audience-card.dev ul li { color: rgba(255,255,255,0.85); }
    .audience-card ul li i { color: var(--cs-orange); font-size: 14px; margin-top: 2px; flex-shrink: 0; }

    /* CTA banner */
    .cta-banner {
      background: linear-gradient(135deg, var(--cs-dark), #1a0a05);
      border-radius: 16px;
      padding: 48px 40px;
      text-align: center;
      border: 1px solid rgba(255,74,23,0.25);
      position: relative;
      overflow: hidden;
    }
    .cta-banner::before {
      content: '';
      position: absolute;
      top: -60px; left: 50%;
      transform: translateX(-50%);
      width: 400px; height: 200px;
      background: radial-gradient(ellipse, rgba(255,74,23,0.18) 0%, transparent 70%);
    }
    .cta-banner h3 { color: #fff; font-size: 28px; font-weight: 700; margin-bottom: 12px; position: relative; }
    .cta-banner p { color: rgba(255,255,255,0.7); font-size: 16px; margin-bottom: 28px; position: relative; }
    .cta-banner .btn-primary-cs {
      background: var(--cs-orange);
      color: #fff;
      border: none;
      padding: 14px 36px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: background 0.2s, transform 0.2s;
      position: relative;
    }
    .cta-banner .btn-primary-cs:hover { background: var(--cs-orange-dark); transform: translateY(-2px); }

    /* Section label badge */
    .section-badge {
      display: inline-block;
      background: rgba(255,74,23,0.1);
      color: var(--cs-orange);
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 20px;
      margin-bottom: 12px;
    }

    /* Mission block */
    .mission-block {
      background: linear-gradient(135deg, #fff8f6, #fff);
      border-left: 4px solid var(--cs-orange);
      border-radius: 0 12px 12px 0;
      padding: 20px 24px;
      margin: 24px 0;
    }
    .mission-block p { margin: 0; font-size: 15px; color: #444; line-height: 1.7; }

    /* Dev integration steps */
    .dev-step {
      display: flex;
      gap: 16px;
      align-items: flex-start;
      margin-bottom: 20px;
    }
    .dev-step .step-badge {
      background: var(--cs-orange);
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      width: 32px; height: 32px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .dev-step .step-body h6 { font-size: 14px; font-weight: 700; margin: 0 0 4px; }
    .dev-step .step-body p { font-size: 13px; color: #666; margin: 0; }

    /* Responsive fixes */
    @media (max-width: 768px) {
      .flow-steps { gap: 8px; }
      .flow-arrow { display: none; }
      .flow-step { width: 120px; }
      .cta-banner { padding: 32px 20px; }
      .cta-banner h3 { font-size: 22px; }
    }
  </style>

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename"><span style="color: #ff4a17;">C</span>entral<span style="color: #ff4a17;">S</span>witch</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#how-it-works">How It Works</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#use-cases">Use Cases</a></li>
          <li class="dropdown"><a href="#"><span>Solutions</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#use-cases">Pharmacy &amp; Healthcare</a></li>
              <li><a href="#use-cases">Retail &amp; Multi-Branch</a></li>
              <li><a href="#use-cases">Banking &amp; Finance</a></li>
              <li><a href="#use-cases">Logistics &amp; Supply Chain</a></li>
              <li><a href="#use-cases">Government &amp; Public Sector</a></li>
            </ul>
          </li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="cta-btn" href="#contact">Get Started</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/hero-bg.jpg" alt="Central Switch Data Integration" data-aos="fade-in">

      <div class="container d-flex flex-column align-items-center">
        <h2 data-aos="fade-up" data-aos-delay="100">CONNECT. INTEGRATE. TRANSFORM.</h2>
        <p data-aos="fade-up" data-aos-delay="200">Sri Lanka's first centralized data integration platform — connecting all your systems into one real-time, unified ecosystem</p>
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
          <a href="#about" class="btn-get-started">Get Started</a>
          <a href="#how-it-works" class="btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>See How It Works</span></a>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- Stats Bar -->
    <div class="stats-bar" data-aos="fade-up">
      <div class="container">
        <div class="row g-3">
          <div class="col-6 col-md-3">
            <div class="stat-item">
              <div class="stat-num">1×</div>
              <div class="stat-label">Integration Needed</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-item">
              <div class="stat-num">∞</div>
              <div class="stat-label">Systems Connectable</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-item">
              <div class="stat-num">Real-Time</div>
              <div class="stat-label">Data Synchronization</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-item">
              <div class="stat-num">#1</div>
              <div class="stat-label">First in Sri Lanka</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- About Section -->
    <section id="about" class="about section">
      <div class="container">
        <div class="row gy-4">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <span class="section-badge">About Central Switch</span>
            <h3>Sri Lanka's First Centralized Data Integration Platform</h3>
            <img src="assets/img/about.jpg" class="img-fluid rounded-4 mb-4" alt="Central Switch Data Integration Platform">
            <p>Central Switch is a next-generation middleware platform that connects multiple independent systems into one unified ecosystem. It enables real-time communication, automation, and seamless data exchange between all your internal and external systems — with a single integration point.</p>
            <p>Before Central Switch, businesses in Sri Lanka faced a major challenge: every system had to be connected to every other system separately. That meant expensive custom integrations, manual data re-entry, errors, and delays. Central Switch solves all of this. Connect once — reach everything.</p>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
            <div class="content ps-0 ps-lg-5">

              <div class="mission-block">
                <p><strong>Our Mission:</strong> To simplify system integrations, enable digital transformation, reduce operational complexity, and empower every Sri Lankan business with the power of real-time data.</p>
              </div>

              <ul>
                <li><i class="bi bi-check-circle-fill"></i> <span><strong>Centralized hub:</strong> Acts as a single communication point between all your systems — POS, ERP, mobile apps, supplier portals, payment gateways, and more.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span><strong>Real-time data sharing:</strong> Every connected system stays synchronized instantly. No delays, no manual syncing, no data gaps.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span><strong>One modification rule:</strong> Adding a new system requires just one integration change. All existing systems remain untouched — Central Switch handles the routing automatically.</span></li>
              </ul>

              <p>Whether you run a pharmacy, a retail chain, a logistics company, or a government department — Central Switch is the backbone that makes all your digital systems work together as one.</p>

              <div class="position-relative mt-4">
                <img src="assets/img/about-2.jpg" class="img-fluid rounded-4" alt="Central Switch in action">
              </div>
            </div>
          </div>

        </div>
      </div>
    </section><!-- /About Section -->

    <!-- How It Works Section -->
    <section id="how-it-works" class="section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>How It Works</h2>
        <p>DATA FLOWS IN 5 SIMPLE STEPS</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Architecture diagram -->
        <div class="arch-diagram mb-5">
          <div class="row align-items-center g-3">

            <!-- Left systems -->
            <div class="col-lg-3">
              <div class="row g-2">
                <div class="col-6 col-lg-12">
                  <div class="arch-node"><i class="bi bi-shop"></i>POS System</div>
                </div>
                <div class="col-6 col-lg-12">
                  <div class="arch-node"><i class="bi bi-diagram-3"></i>ERP System</div>
                </div>
                <div class="col-6 col-lg-12">
                  <div class="arch-node"><i class="bi bi-phone"></i>Mobile App</div>
                </div>
              </div>
            </div>

            <!-- Arrows in -->
            <div class="col-lg-1 d-none d-lg-flex flex-column gap-3 justify-content-center">
              <div class="arch-connector">→</div>
              <div class="arch-connector">→</div>
              <div class="arch-connector">→</div>
            </div>

            <!-- Central Switch -->
            <div class="col-lg-4 text-center">
              <div class="arch-center py-4">
                <i class="bi bi-arrow-left-right" style="font-size:28px; display:block; margin-bottom:8px;"></i>
                Central Switch
                <small>Receive · Validate · Transform · Route</small>
              </div>
            </div>

            <!-- Arrows out -->
            <div class="col-lg-1 d-none d-lg-flex flex-column gap-3 justify-content-center">
              <div class="arch-connector">→</div>
              <div class="arch-connector">→</div>
              <div class="arch-connector">→</div>
            </div>

            <!-- Right systems -->
            <div class="col-lg-3">
              <div class="row g-2">
                <div class="col-6 col-lg-12">
                  <div class="arch-node"><i class="bi bi-truck"></i>Supplier Portal</div>
                </div>
                <div class="col-6 col-lg-12">
                  <div class="arch-node"><i class="bi bi-credit-card"></i>Payment Gateway</div>
                </div>
                <div class="col-6 col-lg-12">
                  <div class="arch-node"><i class="bi bi-building"></i>Govt. Database</div>
                </div>
              </div>
            </div>

          </div>
          <p class="text-center mt-3 mb-0" style="font-size:13px; color:#888;">All systems connect through Central Switch — one integration point, unlimited connectivity</p>
        </div>

        <!-- 5 steps -->
        <div class="flow-steps">
          <div class="flow-step">
            <div class="step-num">1</div>
            <div class="step-title">System Sends Event</div>
            <div class="step-desc">POS, ERP, or mobile app triggers a data event via API</div>
          </div>
          <div class="flow-arrow">→</div>
          <div class="flow-step">
            <div class="step-num">2</div>
            <div class="step-title">Receive &amp; Validate</div>
            <div class="step-desc">Central Switch receives and validates the data schema</div>
          </div>
          <div class="flow-arrow">→</div>
          <div class="flow-step">
            <div class="step-num">3</div>
            <div class="step-title">Transform Data</div>
            <div class="step-desc">Converts JSON, XML, CSV to each system's native format</div>
          </div>
          <div class="flow-arrow">→</div>
          <div class="flow-step">
            <div class="step-num">4</div>
            <div class="step-title">Route to Destinations</div>
            <div class="step-desc">Data fanned out simultaneously to all subscribed systems</div>
          </div>
          <div class="flow-arrow">→</div>
          <div class="flow-step">
            <div class="step-num">5</div>
            <div class="step-title">All Systems Synced</div>
            <div class="step-desc">Every system updated in real time — zero manual work</div>
          </div>
        </div>

      </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features section">
      <div class="container">

        <ul class="nav nav-tabs row d-flex" data-aos="fade-up" data-aos-delay="100">
          <li class="nav-item col-3">
            <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#features-tab-1">
              <i class="bi bi-arrow-left-right"></i>
              <h4 class="d-none d-lg-block">Multi-System Integration</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-2">
              <i class="bi bi-lightning-charge"></i>
              <h4 class="d-none d-lg-block">Real-Time Data Sync</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-3">
              <i class="bi bi-shield-check"></i>
              <h4 class="d-none d-lg-block">Security &amp; Monitoring</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-4">
              <i class="bi bi-code-slash"></i>
              <h4 class="d-none d-lg-block">Developer-Friendly API</h4>
            </a>
          </li>
        </ul>

        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">

          <div class="tab-pane fade active show" id="features-tab-1">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Connect any system — no matter the technology</h3>
                <p class="fst-italic">
                  Central Switch works across different technologies, platforms, and vendors. Whether you use SAP, a local POS system, a custom mobile app, or a government portal — they all connect through one unified hub.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i><span>Connect ERP, POS, mobile apps, supplier systems, and payment gateways from a single integration point.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Works across different technologies — REST, SOAP, message queues, file-based exchange, and webhooks all supported.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Adding a new system requires just one modification — no changes to any existing connected systems. Central Switch handles all routing automatically.</span></li>
                </ul>
                <p>Central Switch eliminates the need for point-to-point integrations. Instead of building N×(N-1) connections between systems, every system connects once to Central Switch and instantly communicates with all others.</p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-1.jpg" alt="Multi-system integration" class="img-fluid">
              </div>
            </div>
          </div>

          <div class="tab-pane fade" id="features-tab-2">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Instant data synchronization across every connected system</h3>
                <p>When something happens in one system — a sale, a stock update, a payment — every other system that needs to know is updated in milliseconds. No polling. No delays. No manual syncing. No stale data.</p>
                <p class="fst-italic">
                  A pharmacy sale triggers stock deduction, supplier notification, and government health reporting — all simultaneously, all in real time, with zero human intervention.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i><span>Event-driven architecture ensures every action propagates instantly to all subscribed systems.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Automatic data format transformation — JSON, XML, CSV — so every system receives data in its native format.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Retry and error handling built in — if a destination system is temporarily unavailable, data is queued and delivered when it comes back online.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Scalable to handle thousands of events per second as your business grows.</span></li>
                </ul>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-2.jpg" alt="Real-time data sync" class="img-fluid">
              </div>
            </div>
          </div>

          <div class="tab-pane fade" id="features-tab-3">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Centralized monitoring, full visibility, enterprise-grade security</h3>
                <p>Every data exchange passes through Central Switch — giving you a single pane of glass for monitoring, auditing, and controlling all system integrations. No more blind spots across your business.</p>
                <ul>
                  <li><i class="bi bi-check2-all"></i><span>Encrypted data transmission — all data in transit is secured with TLS/SSL encryption.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Role-based access control — define exactly which systems and users can send, receive, or view specific data types.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Full audit logs — every transaction is logged with timestamps, source, destination, and payload for compliance and debugging.</span></li>
                </ul>
                <p class="fst-italic">
                  Track all integrations from one dashboard. View real-time analytics, detect errors instantly, and resolve issues before they impact your business operations.
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-3.jpg" alt="Security and monitoring" class="img-fluid">
              </div>
            </div>
          </div>

          <div class="tab-pane fade" id="features-tab-4">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Built for developers — simple, standardized, and fast to integrate</h3>
                <p>Central Switch is designed with developers in mind. A clean REST API, comprehensive documentation, webhook support, and standardized data schemas make integration fast and straightforward — regardless of your tech stack.</p>
                <p class="fst-italic">
                  A developer can connect a new system to Central Switch in hours, not weeks. One API endpoint. One authentication token. One schema definition. Done.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i><span>REST API with full OpenAPI / Swagger documentation — works with any programming language.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Webhook support — Central Switch pushes events to your endpoint automatically when data arrives.</span></li>
                  <li><i class="bi bi-check2-all"></i><span>Modular architecture — subscribe only to the event types your system needs. No unnecessary data overhead.</span></li>
                </ul>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-4.jpg" alt="Developer API" class="img-fluid">
              </div>
            </div>
          </div>

        </div>
      </div>
    </section><!-- /Features Section -->

    <!-- Services Section -->
    <section id="services" class="services-2 section light-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>Our Services</h2>
        <p>WHAT CENTRAL SWITCH DELIVERS</p>
      </div>

      <div class="container">
        <div class="row gy-4">

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-arrow-left-right icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#features" class="stretched-link">Multi-System Integration</a></h4>
                <p class="description">Connect ERP, POS, mobile apps, supplier portals, payment gateways, and external APIs through a single unified hub — regardless of technology or vendor.</p>
              </div>
            </div>
          </div>

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-lightning-charge icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#features" class="stretched-link">Real-Time Data Synchronization</a></h4>
                <p class="description">Instant updates across all connected systems. Events trigger automatic data propagation in milliseconds — no delays, no manual re-entry, no stale data.</p>
              </div>
            </div>
          </div>

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-shuffle icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#features" class="stretched-link">Data Transformation Engine</a></h4>
                <p class="description">Automatically convert data between formats — JSON, XML, CSV, and custom schemas. Every system receives data in the exact format it expects, with no manual conversion.</p>
              </div>
            </div>
          </div>

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-globe icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#features" class="stretched-link">External System Connectivity</a></h4>
                <p class="description">Integrate with third-party services — banks, government portals, suppliers, logistics providers — through standardized APIs and secure data exchange protocols.</p>
              </div>
            </div>
          </div>

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-bar-chart-line icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#features" class="stretched-link">Centralized Monitoring &amp; Analytics</a></h4>
                <p class="description">Track all integrations from a single dashboard. View transaction logs, real-time analytics, error reports, and system health — full visibility across your entire data ecosystem.</p>
              </div>
            </div>
          </div>

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-shield-lock icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#features" class="stretched-link">Enterprise Security &amp; Compliance</a></h4>
                <p class="description">Encrypted data transmission, role-based access control, full audit trails, and compliance-ready logging — keeping your data safe and your integrations accountable.</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Use Cases Section -->
    <section id="use-cases" class="section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Use Cases</h2>
        <p>CENTRAL SWITCH IN THE REAL WORLD</p>
      </div>

      <div class="container">

        <!-- Pharmacy Use Case -->
        <div class="row gy-4 mb-5" data-aos="fade-up">
          <div class="col-12">
            <span class="section-badge">Use Case 1 — Healthcare &amp; Pharmacy</span>
            <h4 class="mb-3">How a pharmacy manages stock levels with Central Switch</h4>
          </div>

          <div class="col-lg-6">
            <div class="comparison-table table-responsive">
              <table class="table table-bordered comparison-table">
                <thead>
                  <tr>
                    <th class="col-bad"><i class="bi bi-x-circle me-2"></i>Without Central Switch</th>
                    <th class="col-good"><i class="bi bi-check-circle me-2"></i>With Central Switch</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Manual communication with suppliers</td>
                    <td>Automatic supplier notifications triggered instantly</td>
                  </tr>
                  <tr>
                    <td>Delays in stock level updates</td>
                    <td>Real-time stock deduction on every sale</td>
                  </tr>
                  <tr>
                    <td>Risk of stock shortages going unnoticed</td>
                    <td>Threshold alerts trigger reorders automatically</td>
                  </tr>
                  <tr>
                    <td>Manual health reporting to government</td>
                    <td>Government portal updated automatically</td>
                  </tr>
                  <tr>
                    <td>Data entry errors and inconsistencies</td>
                    <td>Accurate, consistent data across all systems</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="col-lg-6">
            <h6 class="mb-3 fw-bold">Live stock level monitoring</h6>
            <div class="table-responsive">
              <table class="table stock-table">
                <thead>
                  <tr>
                    <th>Medicine</th>
                    <th>Stock</th>
                    <th>Threshold</th>
                    <th>Status</th>
                    <th>Action Triggered</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Paracetamol 500mg</td>
                    <td>45 units</td>
                    <td>50</td>
                    <td><span class="badge-low">Low</span></td>
                    <td>Reorder sent to supplier</td>
                  </tr>
                  <tr>
                    <td>Amoxicillin 250mg</td>
                    <td>200 units</td>
                    <td>30</td>
                    <td><span class="badge-ok">OK</span></td>
                    <td>No action needed</td>
                  </tr>
                  <tr>
                    <td>Metformin 500mg</td>
                    <td>12 units</td>
                    <td>25</td>
                    <td><span class="badge-crit">Critical</span></td>
                    <td>Urgent reorder + alert</td>
                  </tr>
                  <tr>
                    <td>Vitamin C 1000mg</td>
                    <td>300 units</td>
                    <td>100</td>
                    <td><span class="badge-ok">OK</span></td>
                    <td>No action needed</td>
                  </tr>
                  <tr>
                    <td>Ibuprofen 400mg</td>
                    <td>28 units</td>
                    <td>40</td>
                    <td><span class="badge-low">Low</span></td>
                    <td>Reorder sent to supplier</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p class="mt-2" style="font-size:12px; color:#888;">Central Switch monitors all stock levels in real time and triggers the correct action automatically — no pharmacist intervention required.</p>
          </div>
        </div>

        <!-- Data flow example -->
        <div class="row mb-5" data-aos="fade-up">
          <div class="col-12">
            <span class="section-badge">Technical Flow — Pharmacy Sale</span>
            <h6 class="mb-3 mt-2 fw-bold">What happens when a pharmacist completes a sale:</h6>
            <div class="cs-code">
<span class="c-comment">// Step 1: Billing system sends event to Central Switch</span>
POST /central-switch/api/v1/event
{
  <span class="c-key">"source_system"</span>: <span class="c-str">"pharmacy_billing"</span>,
  <span class="c-key">"event_type"</span>: <span class="c-str">"stock_consumed"</span>,
  <span class="c-key">"timestamp"</span>: <span class="c-str">"2026-04-06T14:38:00+05:30"</span>,
  <span class="c-key">"payload"</span>: {
    <span class="c-key">"medicine_id"</span>: <span class="c-str">"MED-00234"</span>,
    <span class="c-key">"medicine_name"</span>: <span class="c-str">"Paracetamol 500mg"</span>,
    <span class="c-key">"quantity_sold"</span>: <span class="c-val">10</span>,
    <span class="c-key">"branch_id"</span>: <span class="c-str">"COL-BRANCH-01"</span>
  }
}

<span class="c-comment">// Step 2: Central Switch automatically fans out to all subscribed systems</span>
<span class="c-arrow">→</span> Stock Management API    <span class="c-comment">// Reduce Paracetamol stock by 10 units</span>
<span class="c-arrow">→</span> Supplier Portal API      <span class="c-comment">// Check threshold, trigger reorder if needed</span>
<span class="c-arrow">→</span> Govt. Health Portal API  <span class="c-comment">// Record dispensing in national database</span>
<span class="c-arrow">→</span> Analytics Dashboard      <span class="c-comment">// Update sales reports in real time</span>
            </div>
          </div>
        </div>

        <!-- Multi-branch use case -->
        <div class="row gy-4 mb-5" data-aos="fade-up">
          <div class="col-12">
            <span class="section-badge">Use Case 2 — Multi-Branch Retail</span>
            <h4 class="mb-3">Connecting all branches into one unified business view</h4>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-shop"></i>
              <h5>Branch A — Colombo</h5>
              <p>POS sends every sale to Central Switch. Head office sees live sales data instantly, without waiting for end-of-day reports.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-shop"></i>
              <h5>Branch B — Kandy</h5>
              <p>Same single API connection. No separate integration setup per branch. Inventory changes sync to the central warehouse in real time.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-shop"></i>
              <h5>Branch C — Galle</h5>
              <p>Low stock triggers automatic replenishment requests to the supplier — without anyone making a phone call or sending an email.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-graph-up-arrow"></i>
              <h5>Head Office</h5>
              <p>Unified dashboard shows real-time revenue, stock levels, and performance metrics across all branches. Better decisions, faster.</p>
            </div>
          </div>
        </div>

        <!-- Industries -->
        <div class="row gy-4" data-aos="fade-up">
          <div class="col-12">
            <span class="section-badge">Industries We Serve in Sri Lanka</span>
            <h4 class="mb-3 mt-1">Central Switch works across every sector</h4>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-hospital"></i>
              <h5>Healthcare &amp; Pharmacy</h5>
              <p>Stock management, prescription tracking, patient records sync, Ministry of Health reporting.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-cart3"></i>
              <h5>Retail &amp; Supermarkets</h5>
              <p>POS to inventory sync, branch reporting, supplier auto-ordering, tax portal integration.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-bank"></i>
              <h5>Banking &amp; Finance</h5>
              <p>Transaction sync across branches, fraud detection alerts, Central Bank reporting, SWIFT connectivity.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-truck"></i>
              <h5>Logistics &amp; Supply Chain</h5>
              <p>Shipment tracking across partners, delivery confirmation, customs integration, client notifications.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-building-fill"></i>
              <h5>Government &amp; Public Sector</h5>
              <p>Inter-department data sharing, smart city infrastructure, e-government service digitization.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-gear"></i>
              <h5>Manufacturing</h5>
              <p>Production data to ERP sync, supply chain automation, quality control data exchange.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-shield"></i>
              <h5>Insurance</h5>
              <p>Claims data from hospitals, policy updates, fraud detection, government registry connections.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="industry-card">
              <i class="bi bi-mortarboard"></i>
              <h5>Education</h5>
              <p>Student records across campuses, exam results sync, Ministry of Education reporting.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Key Advantages Section -->
    <section class="section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Key Advantages</h2>
        <p>WHY BUSINESSES CHOOSE CENTRAL SWITCH</p>
      </div>
      <div class="container">
        <div class="row gy-4" data-aos="fade-up">
          <div class="col-md-6 col-lg-4">
            <div class="advantage-card">
              <i class="bi bi-diagram-2"></i>
              <h5>Reduced Complexity</h5>
              <p>No more point-to-point connections between every system. One integration point replaces dozens of custom connections.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="advantage-card">
              <i class="bi bi-piggy-bank"></i>
              <h5>Cost Efficient</h5>
              <p>Lower development costs. Reduced maintenance overhead. One platform to manage instead of many custom integrations.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="advantage-card">
              <i class="bi bi-clock-history"></i>
              <h5>Real-Time Operations</h5>
              <p>Instant data updates enable faster decision-making, better customer service, and proactive business management.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="advantage-card">
              <i class="bi bi-arrow-up-right-circle"></i>
              <h5>Scalable Growth</h5>
              <p>Add new systems with one modification. No rebuilding existing integrations. Central Switch grows with your business.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="advantage-card">
              <i class="bi bi-robot"></i>
              <h5>Full Automation</h5>
              <p>Eliminate manual data entry and human error. Events trigger actions automatically — no human intervention required.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="advantage-card">
              <i class="bi bi-eye"></i>
              <h5>Complete Visibility</h5>
              <p>Monitor all system integrations, track every transaction, and view performance analytics from one unified dashboard.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Who We Help Section -->
    <section class="section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Who We Help</h2>
        <p>BUILT FOR BUSINESSES, DEVELOPERS, AND GOVERNMENTS</p>
      </div>
      <div class="container">
        <div class="row gy-4" data-aos="fade-up">
          <div class="col-lg-4">
            <div class="audience-card biz">
              <h4><i class="bi bi-building me-2" style="color:var(--cs-orange);"></i>Business Owners</h4>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i>No more manual data entry between systems</li>
                <li><i class="bi bi-check-circle-fill"></i>Real-time stock, sales, and reporting visibility</li>
                <li><i class="bi bi-check-circle-fill"></i>Lower IT and maintenance costs</li>
                <li><i class="bi bi-check-circle-fill"></i>Faster decision making with live data</li>
                <li><i class="bi bi-check-circle-fill"></i>Fewer errors — data is always accurate</li>
                <li><i class="bi bi-check-circle-fill"></i>Easily add new systems as you grow</li>
                <li><i class="bi bi-check-circle-fill"></i>Better customer experience through automation</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="audience-card dev">
              <h4>System Developers</h4>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i>REST API with full OpenAPI documentation</li>
                <li><i class="bi bi-check-circle-fill"></i>Webhook support for event-driven integration</li>
                <li><i class="bi bi-check-circle-fill"></i>Standardized data exchange schemas</li>
                <li><i class="bi bi-check-circle-fill"></i>Easy debugging and transaction monitoring</li>
                <li><i class="bi bi-check-circle-fill"></i>Modular, subscribe-to-what-you-need architecture</li>
                <li><i class="bi bi-check-circle-fill"></i>Faster development cycles — integrate in hours</li>
                <li><i class="bi bi-check-circle-fill"></i>Supports JSON, XML, CSV, and custom formats</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="audience-card gov">
              <h4><i class="bi bi-bank me-2" style="color:#2563eb;"></i>Government &amp; Large Orgs</h4>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i>National-level system integrations</li>
                <li><i class="bi bi-check-circle-fill"></i>Smart city infrastructure connectivity</li>
                <li><i class="bi bi-check-circle-fill"></i>Public service digitization and automation</li>
                <li><i class="bi bi-check-circle-fill"></i>Secure cross-department data sharing</li>
                <li><i class="bi bi-check-circle-fill"></i>Full audit trails for compliance</li>
                <li><i class="bi bi-check-circle-fill"></i>Centralized oversight of all data flows</li>
                <li><i class="bi bi-check-circle-fill"></i>Future-ready digital infrastructure</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Developer Integration Guide -->
    <section class="section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Developer Guide</h2>
        <p>INTEGRATE IN 4 SIMPLE STEPS</p>
      </div>
      <div class="container">
        <div class="row gy-4 align-items-start">
          <div class="col-lg-5" data-aos="fade-up">
            <div class="dev-step">
              <div class="step-badge">1</div>
              <div class="step-body">
                <h6>Register your system</h6>
                <p>Add your system on the Central Switch admin panel. Provide a system name, description, and environment (staging or production).</p>
              </div>
            </div>
            <div class="dev-step">
              <div class="step-badge">2</div>
              <div class="step-body">
                <h6>Define your event subscriptions</h6>
                <p>Choose which event types your system will send or receive — e.g. stock_consumed, order_placed, payment_confirmed.</p>
              </div>
            </div>
            <div class="dev-step">
              <div class="step-badge">3</div>
              <div class="step-body">
                <h6>Configure your endpoint or queue</h6>
                <p>Provide your webhook URL or message queue details. Central Switch will push relevant events to you automatically.</p>
              </div>
            </div>
            <div class="dev-step">
              <div class="step-badge">4</div>
              <div class="step-body">
                <h6>You're connected</h6>
                <p>Data flows to and from your system automatically. No changes needed to any other connected systems — ever.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
            <h6 class="fw-bold mb-3">Supported integration methods</h6>
            <div class="row gy-3 mb-4">
              <div class="col-6">
                <div class="industry-card">
                  <i class="bi bi-code-slash"></i>
                  <h5>REST API</h5>
                  <p>Standard HTTP/HTTPS. Works with any language — PHP, Python, Java, Node.js, .NET.</p>
                </div>
              </div>
              <div class="col-6">
                <div class="industry-card">
                  <i class="bi bi-bell"></i>
                  <h5>Webhooks</h5>
                  <p>Subscribe to event types. Central Switch pushes data to your URL automatically.</p>
                </div>
              </div>
              <div class="col-6">
                <div class="industry-card">
                  <i class="bi bi-envelope-at"></i>
                  <h5>Message Queues</h5>
                  <p>Kafka / RabbitMQ style async messaging. Reliable delivery with automatic retry.</p>
                </div>
              </div>
              <div class="col-6">
                <div class="industry-card">
                  <i class="bi bi-file-earmark-text"></i>
                  <h5>File Exchange</h5>
                  <p>CSV, JSON, XML batch transfers for legacy systems without API support.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Future Capabilities Section -->
    <section class="section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Future Capabilities</h2>
        <p>WHERE CENTRAL SWITCH IS HEADING</p>
      </div>
      <div class="container">
        <div class="row gy-4" data-aos="fade-up">
          <div class="col-md-6 col-lg-3">
            <div class="future-card">
              <i class="bi bi-cpu"></i>
              <h5>AI-Based Analytics</h5>
              <p>Predictive insights from integration data — forecast demand, detect anomalies, and get intelligent recommendations automatically.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="future-card">
              <i class="bi bi-hdd-network"></i>
              <h5>IoT Integration</h5>
              <p>Connect physical devices — smart shelves, sensors, barcode scanners — directly into the Central Switch data ecosystem.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="future-card">
              <i class="bi bi-diagram-3"></i>
              <h5>Cross-Industry Connectivity</h5>
              <p>Link healthcare, banking, logistics, and government into a unified national digital infrastructure for Sri Lanka.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="future-card">
              <i class="bi bi-graph-up"></i>
              <h5>Predictive Supply Chain</h5>
              <p>Auto-forecast stock needs and trigger supplier orders before shortages occur, based on real-time consumption patterns.</p>
            </div>
          </div>
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner mt-5" data-aos="fade-up">
          <h3>Ready to connect your systems?</h3>
          <p>Central Switch is the backbone of Sri Lanka's digital future. One integration point. Unlimited connectivity. Real-time data everywhere.</p>
          <a href="#contact" class="btn-primary-cs">Get Started Today</a>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Contact Us</h2>
        <p>CONNECT WITH THE CENTRAL SWITCH TEAM</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-6">
            <div class="row gy-4">

              <div class="col-lg-12">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="200">
                  <i class="bi bi-geo-alt"></i>
                  <h3>Address</h3>
                  <p>Ekala,Ja-ela Sri Lanka</p>
                </div>
              </div>

              <div class="col-md-6">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-telephone"></i>
                  <h3>Call Us</h3>
                  <p>+94 76 688 3894</p>
                </div>
              </div>

              <div class="col-md-6">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="400">
                  <i class="bi bi-envelope"></i>
                  <h3>Email Us</h3>
                  <p>info@centralswitch.lk</p>
                </div>
              </div>

            </div>
          </div>

          <div class="col-lg-6">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="500">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subject — e.g. Integration inquiry, Demo request" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="4" placeholder="Tell us about your systems and what you'd like to integrate..." required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you! Our team will be in touch within 24 hours.</div>
                  <button type="submit">Send Message</button>
                </div>

              </div>
            </form>
          </div>

        </div>
      </div>

    </section>

  </main>

  <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">

        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename"><span style="color:#ff4a17;">C</span>entral<span style="color:#ff4a17;">S</span>witch</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Ekala, Ja-ela, Sri Lanka</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+94 76 688 3894</span></p>
            <p><strong>Email:</strong> <span>info@centralswitch.lk</span></p>
            <p style="color:rgba(255,255,255,0.55); font-size:13px; margin-top:10px;">Sri Lanka's first centralized data integration platform — connecting multiple systems into one real-time, unified ecosystem.</p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Quick Links</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#hero">Home</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#about">About Us</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Services</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#use-cases">Use Cases</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#contact">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Multi-System Integration</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Real-Time Data Sync</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Data Transformation</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">API Connectivity</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">System Monitoring</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Stay Updated</h4>
          <p>Subscribe to receive the latest news about Central Switch features, new integrations, and product updates.</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form">
              <input type="email" name="email" placeholder="Your email address">
              <input type="submit" value="Subscribe">
            </div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Subscription confirmed. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">CentralSwitch</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Sri Lanka's First Data Integration Platform &nbsp;|&nbsp;
       Powered by <a href="https://scmboscom/">SCMBOS.COM</a>
      </div>
    </div>

  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>
</html>