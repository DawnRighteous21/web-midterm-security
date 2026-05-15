# AI-Powered Web Application Firewall (WAF) & Security Demo

**Course:** Web Programming & Applications - 503073  
**Semester:** Semester 2 - Academic Year 2025-2026  
**Instructor:** Dr. Le Van Vang

## Team Members

- Ly Tin Hoa – 524H0015
- Tran Quang Duy – 524H0012

---

## Project Overview

This project is an advanced web security demonstration built upon a strict Model-View-Controller (MVC) architecture. It utilizes a **dual-branch strategy** to demonstrate active exploitation and mitigation of OWASP Top 10 vulnerabilities.

The application features two toggleable states:

1. **VULNERABLE:** A traditional CRUD application lacking input sanitization and security headers. It serves as a live target for payload exploitation.
2. **HARDENED:** A fortified environment implementing defense-in-depth strategies, including Parameterized Queries, Anti-CSRF Synchronizer Tokens, strict Content Security Policies (CSP), and a cutting-edge **AI-Powered Web Application Firewall (WAF)** acting as asynchronous middleware.

---

## Key Functionalities & Mitigations

### 1. The AI-Powered WAF (Zero-Day Anomaly Detection)

- **Functionality:** Intercepts all state-changing `POST` requests before they reach the backend Controllers.
- **Mechanism:** Packages the HTTP payload and transmits it to the Google Gemini API. The AI evaluates the semantic intent of the payload, returning a "Malicious Confidence Score". If malicious, the request is instantly dropped (HTTP 403) and a detailed AI explanation is displayed.

### 2. SQL Injection (SQLi) & Authentication

- **Vulnerable:** Uses direct string concatenation, allowing authentication bypass.
- **Hardened:** Utilizes strict `PDO` Parameterized Queries via the `User` Model to neutralize injected SQL syntax.

### 3. Cross-Site Scripting (XSS) & Content Security Policy (CSP)

- **Vulnerable:** Renders raw, unencoded user input directly to the DOM.
- **Hardened:** Defends via output sanitization (`htmlspecialchars`). Furthermore, a **Legacy Search Sandbox** (using a `GET` request to bypass the POST-WAF) is included to demonstrate the application's strict `Content-Security-Policy` HTTP headers stopping inline `<script>` execution natively in the browser.

### 4. Cross-Site Request Forgery (CSRF)

- **Hardened:** Every session generates a cryptographically secure token. State-changing requests without a valid, matching `csrf_token` hidden input field are immediately blocked.

### 5. Information Disclosure (Security Misconfiguration)

- **Vulnerable:** Database crashes output raw, unhandled `PDOException` stack traces to the browser, revealing system topography.
- **Hardened:** The `Database` singleton catches exceptions, logs them securely to the internal server, and gracefully renders a generic `HTTP 500 Internal Server Error` page.

---

## Tech Stack & External Integrations

- **Backend:** PHP 8.0+ (Strict MVC Architecture)
- **Database:** MariaDB / MySQL
- **Frontend:** HTML5, vanilla JavaScript, CSS3
- **UI Library:** Bootstrap 5.3.2 (Loaded securely via CDN)
- **External API:** Google Gemini API (`gemini-3-flash-preview` model) used for the WAF inference engine.
- **Dependencies:** ZERO external Composer dependencies. The architecture is entirely self-contained.

---

## Step-by-Step XAMPP Setup Instructions

Follow these exact steps to deploy the application locally using XAMPP.

### Step 1: Clone the Repository

1. Open your terminal or command prompt.
2. Navigate to your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs` on Windows or `/Applications/XAMPP/htdocs` on macOS).
3. Clone the repository into a folder named `web-midterm-project`:
   ```bash
   git clone https://github.com/DawnRighteous21/web-midterm-project.git
   cd web-midterm-project
   ```

### Step 2: Database Initialization

1. Open the XAMPP Control Panel.
2. Start both the Apache and MySQL modules.
3. Open your browser and navigate to [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
4. Click Import on the top navigation bar. Select the `database/schema.sql` file provided in our submission and execute. (This script automatically creates the midterm_db database and imports all tables and pre-loaded data).

### Step 3: Environment Variables & Gemini API Key

The AI-WAF and Database connection rely on secure environment variables. If you do not currently have a Google Gemini API key, follow the steps below.

**How to obtain a free Google Gemini API Key:**

1. Navigate to [Google AI Studio](https://aistudio.google.com/) in your browser.
2. Sign in with your Google account.
3. On the left-hand navigation panel, click `Get API key`.
4. Click the `Create API key` button.
5. Choose to create the key in a new project (or select an existing project if you already have one).
6. Copy the generated alphanumeric API key.

**Applying the Key to the Project:**

1. In the root directory of the web-midterm-project, create a new file and name it exactly .env.
2. Paste the following template into the .env file:

   ```env
   DB_HOST=localhost
   DB_NAME=midterm_db
   DB_USER=root
   DB_PASS=
   GEMINI_API_KEY=your_actual_gemini_api_key_here
   ```

3. Replace `your_actual_gemini_api_key_here` with the API key you copied from Google AI Studio. (Note: Leave `DB_PASS` blank if you are using the default XAMPP MySQL configuration).
4. Save the file.

### Step 4: Access the Application

Open your web browser and navigate to: [http://localhost/web-midterm-project/index.php](http://localhost/web-midterm-project/index.php)

## Testing Credentials & Demonstration Vectors

Note: By default in Hardened mode, the AI-WAF will intercept and block SQLi and XSS payloads first. You can use the "AI-WAF" toggle in the top right corner to temporarily disable the AI intervention if you wish to test the application's native fallback defenses (PDO and Output Sanitization).

1. Administrative Login (SQLi Testing)

Navigate to the Login page (?route=login).

- **Legitimate Admin:**
  - **Username:** admin
  - **Password:** admin123
- **Legitimate User:**
  - **Username:** victim
  - **Password:** password
- **SQLi Bypass Payload:** admin' OR '1'='1
  - **Demo:** Bypasses login in _Vulnerable_ mode. Blocked by AI-WAF and PDO in _Hardened_ mode.

---

2. Comment Board (XSS Testing)

Navigate to the Home page (?route=home).

- **Stored XSS Payload:** `<script>alert('XSS Execution');</script>`
  - **Demo:** Executes locally in _Vulnerable_ mode. Neutralized by AI-WAF and Output Encoding in _Hardened_ mode.

---

3. Session Integrity (CSRF Testing)

Navigate to the Home page (?route=home).

- **CSRF Token Bypass:**
  - **Demo:** Ensure the application is in Hardened mode. Right-click the "Post Comment" form and select Inspect to open the browser's developer tools. Locate the `<input type="hidden" name="csrf_token" value="...">` element. Delete this element entirely or change its value, then attempt to post a comment. The application will immediately block the request and display a "403 Forbidden - CSRF Attack Detected" intervention screen.

---

4. Legacy Search Sandbox (CSP Testing)

Navigate to the Home page and locate the yellow "Legacy Search" box.

- **Inline XSS Payload:** `<script>alert('CSP Bypassed!');</script>`
  - **Demo:** Because this uses a GET request, it intentionally bypasses the AI-WAF. In _Hardened_ mode, open your browser's Developer Console (F12) to observe the strict Content-Security-Policy natively blocking the execution of the script.

---

5. Database Crash (Information Disclosure Testing)

Navigate to the Home page.

- **Fail-Safe Trigger:** Manually append `&simulate_db_crash=true` to the end of the URL. _(Note: If your current URL does not already contain a question mark `?`, such as being on the base `index.php` route, please use `?simulate_db_crash=true` instead)._
  - **Demo:** Prints a raw database stack trace in _Vulnerable_ mode. Renders a secure, sanitized 500 Error page in _Hardened_ mode.
