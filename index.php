<?php
/**
 * Nexora Tech - Homepage
 * Full-stack tech company website focused on lean, high-impact customer goals.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Nexora Tech builds laser-focused web apps, automations, and cloud systems engineered specifically to achieve customer desires without bloated complexity.">
  <title>Nexora Tech | High-Impact, Lean Tech Solutions</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ================= Navigation ================= -->
  <header class="navbar">
    <div class="container">
      <a href="index.php" class="brand-logo">
        <div class="logo-icon">N</div>
        <span>Nexora<span style="color: var(--primary);">Tech</span></span>
      </a>

      <nav>
        <ul class="nav-links">
          <li><a href="#solutions">Solutions</a></li>
          <li><a href="#philosophy">Our Approach</a></li>
          <li><a href="#estimator">Scope Estimator</a></li>
          <li><a href="#process">How We Work</a></li>
          <li><a href="admin.php">Lead Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="#contact" class="btn btn-primary">Start a Project</a>
        <button class="mobile-menu-btn" aria-label="Toggle Navigation">☰</button>
      </div>
    </div>
  </header>

  <main>
    <!-- ================= Hero Section ================= -->
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-content">
          <div class="badge badge-primary">🎯 Targeted Execution, Zero Bloat</div>
          <h1>
            Laser-Focused Tech Solutions That Achieve Your <span class="gradient-text">Exact Customer Desires</span>
          </h1>
          <p>
            Most tech projects fail because they build 50 features nobody asked for. We build the exact, high-performance web applications, automations, and cloud systems your customers actually crave.
          </p>

          <div class="hero-cta-group">
            <a href="#estimator" class="btn btn-primary">Calculate Your Scope & Price</a>
            <a href="#contact" class="btn btn-secondary">Book a 15-Min Strategy Call</a>
          </div>

          <div class="hero-stats">
            <div class="stat-item">
              <h4>14 Days</h4>
              <p>Average time to core MVP</p>
            </div>
            <div class="stat-item">
              <h4>100%</h4>
              <p>Delivery on agreed goals</p>
            </div>
            <div class="stat-item">
              <h4>0%</h4>
              <p>Unnecessary bloated code</p>
            </div>
          </div>
        </div>

        <div class="hero-card">
          <div class="hero-card-header">
            <span class="badge" style="background:#e0e7ff; color:#3730a3;">Execution Snapshot</span>
            <div class="status-indicator">
              <span class="status-dot"></span> Available for Q4 Sprints
            </div>
          </div>

          <div class="focus-box">
            <h5>1. Pinpoint The Primary Desire</h5>
            <p>We eliminate feature creep by isolating the single metric that drives 80% of your business revenue.</p>
          </div>

          <div class="focus-box">
            <h5>2. Rapid Architectural Build</h5>
            <p>Clean PHP & JS micro-services architecture with modern security and lightning-fast page speeds.</p>
          </div>

          <div class="focus-box">
            <h5>3. Measurable Customer Outcome</h5>
            <p>We test against actual conversion rates and customer satisfaction scores before final handoff.</p>
          </div>

          <a href="#estimator" class="btn btn-secondary btn-block" style="margin-top: 1rem;">
            Try Interactive Scope Estimator ↓
          </a>
        </div>
      </div>
    </section>

    <!-- ================= Focused Goals Philosophy ================= -->
    <section id="philosophy" class="section section-alt">
      <div class="container">
        <div class="section-header">
          <div class="badge badge-primary">Why Limited Goals Win</div>
          <h2>Stop Paying for 6 Months of Unneeded Complexity</h2>
          <p>Traditional agencies sell hours and billable bloat. We prioritize high-speed, targeted execution that solves your customer's immediate friction.</p>
        </div>

        <div class="philosophy-grid">
          <div class="philosophy-card traditional">
            <span class="badge" style="background: #ffe4e6; color: #be123c;">Traditional Agencies</span>
            <h3>The Bloated Approach</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem;">6-12 month timelines full of endless steering committees, generic codebases, and features your customers will never touch.</p>

            <ul class="feature-check-list">
              <li><span class="icon-bad">✕</span> 60-page scope specifications with feature bloat</li>
              <li><span class="icon-bad">✕</span> Slow monolithic frameworks with high maintenance</li>
              <li><span class="icon-bad">✕</span> Budget overruns and shifting deadlines</li>
              <li><span class="icon-bad">✕</span> Customers confused by excessive UI noise</li>
            </ul>
          </div>

          <div class="philosophy-card nexora">
            <span class="badge badge-primary">Nexora Philosophy</span>
            <h3>The Focused Desire Approach</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Laser-focused sprints that build only what creates undeniable customer value and immediate ROI.</p>

            <ul class="feature-check-list">
              <li><span class="icon-good">✓</span> Targeted MVPs delivered in 2 to 4 weeks</li>
              <li><span class="icon-good">✓</span> Modern, lightweight, fast PHP & JavaScript stack</li>
              <li><span class="icon-good">✓</span> Clear, fixed milestone pricing with zero surprises</li>
              <li><span class="icon-good">✓</span> Frictionless, clean customer user experience</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= Solutions Section ================= -->
    <section id="solutions" class="section">
      <div class="container">
        <div class="section-header">
          <div class="badge badge-primary">Core Capabilities</div>
          <h2>Three Disciplines. Precise Results.</h2>
          <p>We don't try to do 100 things moderately well. We specialize in three core technical disciplines designed for rapid impact.</p>
        </div>

        <div class="services-grid">
          <div class="service-card">
            <div>
              <div class="service-icon">💻</div>
              <h3>Custom Web Applications</h3>
              <p>Scalable, responsive web portals, customer dashboards, and interactive SaaS tools engineered for sub-second load times.</p>
            </div>
            <div class="service-deliverable">
              <strong>Deliverable:</strong> Full-stack app with secure user sessions, clean database schemas, and modern responsive UI.
            </div>
          </div>

          <div class="service-card">
            <div>
              <div class="service-icon">⚡</div>
              <h3>Workflow & API Automation</h3>
              <p>Eliminate hours of manual data entry by uniting your CRM, payment processors, and ERP tools through resilient background pipelines.</p>
            </div>
            <div class="service-deliverable">
              <strong>Deliverable:</strong> Custom RESTful APIs, webhook listeners, automated data synchronization, and error alerting.
            </div>
          </div>

          <div class="service-card">
            <div>
              <div class="service-icon">🛡️</div>
              <h3>Cloud Deployments & Security</h3>
              <p>Robust server architectures with SSL/TLS encryption, automated backups, and 99.9% uptime monitoring so you never lose customer trust.</p>
            </div>
            <div class="service-deliverable">
              <strong>Deliverable:</strong> Zero-downtime server setups, automated failover, hardened firewall configurations, and compliance checks.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= Interactive Scope & Cost Estimator ================= -->
    <section id="estimator" class="section section-dark">
      <div class="container">
        <div class="section-header">
          <div class="badge badge-dark">Interactive Scope Planner</div>
          <h2>Estimate Your Project Scope in 30 Seconds</h2>
          <p>Choose your primary customer goal and target speed to calculate a transparent budget and delivery window.</p>
        </div>

        <div id="projectEstimator" class="estimator-wrapper">
          <div class="estimator-controls">
            <!-- Step 1: Solution Type -->
            <div class="estimator-step">
              <label>1. Select Primary Objective:</label>
              <div class="estimator-options">
                <button type="button" class="option-btn active" data-type="webapp">Web Application</button>
                <button type="button" class="option-btn" data-type="automation">API & Automation</button>
                <button type="button" class="option-btn" data-type="cloud">Cloud & Security</button>
              </div>
            </div>

            <!-- Step 2: Delivery Speed -->
            <div class="estimator-step">
              <label>2. Desired Timeline:</label>
              <div class="estimator-options">
                <button type="button" class="option-btn active" data-speed="standard">Standard Sprint</button>
                <button type="button" class="option-btn" data-speed="express">Fast-Track Delivery (+25%)</button>
              </div>
            </div>

            <!-- Step 3: Add-on Capabilities -->
            <div class="estimator-step">
              <label>3. Essential Capabilities (Check what applies):</label>
              <div class="checkbox-group">
                <div class="checkbox-card">
                  <input type="checkbox" value="auth" style="display:none;">
                  <span>🔐 User Auth & Roles (+$800)</span>
                </div>
                <div class="checkbox-card">
                  <input type="checkbox" value="payments" style="display:none;">
                  <span>💳 Stripe / Payment Checkout (+$1,200)</span>
                </div>
                <div class="checkbox-card">
                  <input type="checkbox" value="ai" style="display:none;">
                  <span>🤖 AI / Smart Automation (+$1,500)</span>
                </div>
                <div class="checkbox-card">
                  <input type="checkbox" value="analytics" style="display:none;">
                  <span>📊 Real-Time Analytics (+$600)</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Live Summary Card -->
          <div class="estimator-summary">
            <div>
              <div class="summary-heading">Estimated Investment</div>
              <div class="estimate-price-box">
                <div class="price-title">Estimated Cost</div>
                <div id="estimatePrice" class="price-display">$4,500</div>
                <div id="estimateTimeline" class="timeline-display">4 - 5 Weeks</div>
              </div>

              <ul id="estimateBreakdown" class="summary-breakdown">
                <!-- Injected via JavaScript -->
              </ul>
            </div>

            <div>
              <button type="button" id="applyEstimateToForm" class="btn btn-primary btn-block">
                Lock In Estimate & Inquire →
              </button>
              <p style="font-size: 0.75rem; color: var(--text-light); text-align: center; margin-top: 0.75rem;">
                No obligation. Final proposals are locked at fixed price.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 3-Step Process ================= -->
    <section id="process" class="section section-alt">
      <div class="container">
        <div class="section-header">
          <div class="badge badge-primary">Frictionless Path</div>
          <h2>Our 3-Step Customer Desires Framework</h2>
          <p>How we take your idea from abstract vision to a high-converting digital product.</p>
        </div>

        <div class="process-grid">
          <div class="process-step">
            <div class="step-number">01</div>
            <h3>Desire Discovery</h3>
            <p>We interview your team to pinpoint the 1 or 2 critical problems your customers are desperate to have solved. Anything else is discarded from initial scope.</p>
          </div>

          <div class="process-step">
            <div class="step-number">02</div>
            <h3>Lean Agile Sprint</h3>
            <p>Our senior engineers build the functional prototype using robust, production-tested PHP, clean vanilla JavaScript, and modern CSS without slow bloat.</p>
          </div>

          <div class="process-step">
            <div class="step-number">03</div>
            <h3>Deploy & Measure</h3>
            <p>We deploy directly to secure cloud infrastructure, run rigorous load tests, and configure automated error logs to verify customer satisfaction.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= Contact & Inquiry Section ================= -->
    <section id="contact" class="section">
      <div class="container">
        <div class="contact-grid">
          <div class="contact-info">
            <div class="badge badge-primary">Direct Access</div>
            <h3>Ready to Build What Customers Actually Want?</h3>
            <p>
              Fill out this quick scope form. Within 24 hours, our lead architect will review your requirements and provide a direct technical roadmap with fixed milestones.
            </p>

            <ul class="contact-perks">
              <li class="contact-perk">
                <div class="contact-perk-icon">⚡</div>
                <div>24-hour response SLA from senior engineers</div>
              </li>
              <li class="contact-perk">
                <div class="contact-perk-icon">🔒</div>
                <div>Full IP ownership and zero vendor lock-in</div>
              </li>
              <li class="contact-perk">
                <div class="contact-perk-icon">🎯</div>
                <div>Guaranteed fixed-price sprint proposals</div>
              </li>
            </ul>
          </div>

          <div class="form-card">
            <form id="inquiryForm" novalidate>
              <div class="form-row">
                <div class="form-group">
                  <label for="formName">Full Name *</label>
                  <input type="text" id="formName" class="form-control" placeholder="Jane Doe" required>
                </div>
                <div class="form-group">
                  <label for="formEmail">Work Email *</label>
                  <input type="email" id="formEmail" class="form-control" placeholder="jane@company.com" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="formCompany">Company / Project Name</label>
                  <input type="text" id="formCompany" class="form-control" placeholder="Acme Inc.">
                </div>
                <div class="form-group">
                  <label for="formService">Target Solution</label>
                  <select id="formService" class="form-control">
                    <option value="Custom Web Application">Custom Web Application</option>
                    <option value="Workflow & API Automation">Workflow & API Automation</option>
                    <option value="Cloud Infrastructure & Security">Cloud Infrastructure & Security</option>
                    <option value="General Consultation">General Technical Consultation</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="formBudget">Target Budget Scope</label>
                <select id="formBudget" class="form-control">
                  <option value="$3,000 - $6,000">$3,000 - $6,000 (Lean MVP)</option>
                  <option value="$6,000 - $12,000" selected>$6,000 - $12,000 (Full Feature Sprint)</option>
                  <option value="$12,000 - $25,000">$12,000 - $25,000 (Enterprise Solution)</option>
                </select>
              </div>

              <div class="form-group">
                <label for="formMessage">What is the primary customer desire you need to achieve? *</label>
                <textarea id="formMessage" class="form-control" placeholder="Describe the core problem your customer needs solved (e.g. 'We want users to generate instant PDF quotes in under 10 seconds')." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-block">
                Submit Project Inquiry →
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ================= Footer ================= -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="brand-logo" style="color: #fff;">
            <div class="logo-icon">N</div>
            <span>Nexora<span style="color: var(--primary);">Tech</span></span>
          </div>
          <p>
            Engineering lean, high-velocity digital solutions that achieve customer desire without architectural waste.
          </p>
        </div>

        <div class="footer-col">
          <h4>Capabilities</h4>
          <ul class="footer-links">
            <li><a href="#solutions">Web Applications</a></li>
            <li><a href="#solutions">API & Automations</a></li>
            <li><a href="#solutions">Cloud Deployments</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Company</h4>
          <ul class="footer-links">
            <li><a href="#philosophy">Our Philosophy</a></li>
            <li><a href="#estimator">Scope Estimator</a></li>
            <li><a href="#process">The 3-Step Process</a></li>
            <li><a href="admin.php">Lead Portal</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Contact</h4>
          <ul class="footer-links">
            <li><span>contact@nexoratech.io</span></li>
            <li><span>Mon - Fri: 9am - 6pm EST</span></li>
            <li><a href="#contact" style="color: var(--accent);">Request Consultation →</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>© <?php echo date('Y'); ?> Nexora Tech Labs. All rights reserved.</div>
        <div>Built with semantic HTML5, CSS3, Vanilla JavaScript, and PHP.</div>
      </div>
    </div>
  </footer>

  <!-- ================= Scripts ================= -->
  <script src="js/main.js"></script>
</body>
</html>
