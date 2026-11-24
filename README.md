# Nexora Tech - Lean Tech Company Website

A modern, responsive, high-converting tech company website built with **HTML5, CSS3, Vanilla JavaScript, and PHP**.

Engineered specifically around the philosophy of **"Limited, Focused Goals to Achieve Customer Desires"**—eliminating bloated code, feature creep, and unnecessary complexity to deliver immediate customer ROI.

---

## 📁 Project Architecture

```text
tech-company-site/
├── index.php             # Core public landing page (Semantic HTML5 + PHP dynamic year)
├── admin.php             # Internal team lead management portal (Dynamic PHP dashboard)
├── package.json          # Project metadata
├── api/
│   └── contact.php       # Server-side REST API endpoint (Validates and saves client inquiries)
├── css/
│   └── style.css         # Responsive stylesheet (Flexbox, CSS Grid, custom properties)
├── js/
│   └── main.js           # Interactive Project Estimator, AJAX submission, toast notifications
├── data/
│   └── inquiries.json    # JSON datastore for leads and client project scopes
└── README.md             # Documentation and startup guide
```

---

## 🌟 Key Features

1. **Targeted Value Proposition**:
   - Hero section with live availability indicator and fast-sprint metrics.
   - **"Why Limited Goals Win"**: Side-by-side comparison illustrating why lean sprints outperform bloated 6-month projects.

2. **Interactive 30-Second Project Scope & Cost Estimator (`js/main.js`)**:
   - Real-time calculator allowing clients to select their core objective, delivery speed, and essential add-on features.
   - Calculates estimated pricing and timeline instantly.
   - **One-Click Pre-fill**: The "Lock In Estimate & Inquire" button automatically transfers the calculated scope directly into the inquiry form.

3. **Asynchronous Inquiry Intake (`api/contact.php`)**:
   - Submits client requests without page reloads using JavaScript `fetch()`.
   - Complete server-side input validation and HTML entity sanitization (`htmlspecialchars`).
   - Assigns a unique tracking reference (e.g., `INQ-9481`) and persists inquiries to `data/inquiries.json`.

4. **Internal Leads & Client Desires Portal (`admin.php`)**:
   - A dedicated dashboard where the tech company team can filter, review, and track incoming leads and their desired project specifications.

5. **Pure, Lightweight Codebase**:
   - Zero bulky external dependencies.
   - Fast load times and accessible color contrast.

---

## 🚀 How to Run the Website

### Option 1: Using the Built-In PHP Server (Recommended)
If you have PHP installed:
1. Open PowerShell or Terminal in this folder:
   ```powershell
   cd C:\Users\STUDENT\.gemini\antigravity\scratch\tech-company-site
   ```
2. Start the built-in development server:
   ```powershell
   php -S localhost:8000
   ```
3. Open your browser and navigate to:
   - **Homepage**: `http://localhost:8000/index.php`
   - **Admin / Leads Portal**: `http://localhost:8000/admin.php`

---

### Option 2: Using Laragon or XAMPP (Windows)
1. Copy or move the `tech-company-site` folder into:
   - **Laragon**: `C:\laragon\www\tech-company-site`
   - **XAMPP**: `C:\xampp\htdocs\tech-company-site`
2. Start Apache from the Laragon/XAMPP control panel.
3. Visit `http://localhost/tech-company-site/index.php` in your browser.

---

### Option 3: Static Preview in Browser (Without PHP Server)
You can rename `index.php` to `index.html` or view the static frontend directly in any web browser to test the layout, responsiveness, and interactive JavaScript cost estimator.
