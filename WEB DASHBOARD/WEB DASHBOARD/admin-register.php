<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BreatheWise - Admin Registration</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    /* Light mode styles - Eye-friendly */
    body.light-mode {
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 50%, #d1d5db 100%);
    }

    body.light-mode .register-container {
      background: rgba(248, 250, 252, 0.95);
      border: 1px solid rgba(0, 255, 136, 0.2);
      box-shadow:
        0 0 30px rgba(0, 255, 136, 0.15),
        inset 0 1px 0 rgba(0, 0, 0, 0.05);
    }

    body.light-mode .form-input {
      background: rgba(241, 245, 249, 0.9);
      border: 1px solid rgba(0, 255, 136, 0.2);
      color: #475569;
    }

    body.light-mode .form-input:focus {
      background: rgba(248, 250, 252, 0.95);
      border-color: #00ff88;
      box-shadow: 0 0 15px rgba(0, 255, 136, 0.2);
    }

    body.light-mode .form-input::placeholder {
      color: #94a3b8;
    }

    body.light-mode .form-label {
      color: #475569;
    }

    body.light-mode .register-subtitle {
      color: #64748b;
    }

    body.light-mode .info-text {
      color: #64748b;
    }

    /* Animated background particles */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        radial-gradient(circle at 20% 80%, rgba(0, 255, 0, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(0, 255, 0, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(0, 255, 0, 0.08) 0%, transparent 50%);
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* Glowing orbs */
    .glow-orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(40px);
      opacity: 0.3;
      animation: pulse 4s ease-in-out infinite;
    }

    .glow-orb:nth-child(1) {
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, #00ff88 0%, transparent 70%);
      top: -150px;
      left: -150px;
      animation-delay: 0s;
    }

    .glow-orb:nth-child(2) {
      width: 200px;
      height: 200px;
      background: radial-gradient(circle, #00ffaa 0%, transparent 70%);
      bottom: -100px;
      right: -100px;
      animation-delay: 2s;
    }

    .glow-orb:nth-child(3) {
      width: 150px;
      height: 150px;
      background: radial-gradient(circle, #00ffcc 0%, transparent 70%);
      top: 50%;
      right: 10%;
      animation-delay: 1s;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.3; }
      50% { transform: scale(1.1); opacity: 0.5; }
    }

    .register-container {
      background: rgba(15, 15, 25, 0.9);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(0, 255, 136, 0.3);
      border-radius: 24px;
      padding: 48px;
      width: 100%;
      max-width: 480px;
      position: relative;
      z-index: 10;
      box-shadow:
        0 0 40px rgba(0, 255, 136, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .register-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }

    .logo-text {
      font-size: 32px;
      font-weight: 700;
      background: linear-gradient(135deg, #00ff88 0%, #00ffaa 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
    }

    .register-subtitle {
      color: #a0a0a0;
      font-size: 16px;
      font-weight: 400;
    }

    .register-info {
      text-align: center;
      margin-bottom: 24px;
    }

    .info-text {
      color: #a0a0a0;
      font-size: 14px;
      line-height: 1.5;
    }

    .form-row {
      display: flex;
      gap: 16px;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 20px;
      flex: 1;
    }

    .form-group.full-width {
      flex: none;
    }

    .form-label {
      display: block;
      color: #e0e0e0;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 8px;
    }

    .form-input {
      width: 100%;
      background: rgba(25, 25, 35, 0.8);
      border: 1px solid rgba(0, 255, 136, 0.2);
      border-radius: 12px;
      padding: 16px;
      color: #ffffff;
      font-size: 16px;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .form-input:focus {
      outline: none;
      border-color: #00ff88;
      box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
      background: rgba(25, 25, 35, 0.9);
    }

    .form-input::placeholder {
      color: #606060;
    }

    .register-btn {
      width: 100%;
      background: linear-gradient(135deg, #00ff88 0%, #00ffaa 100%);
      border: none;
      border-radius: 12px;
      padding: 16px;
      color: #000000;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 16px;
      position: relative;
      overflow: hidden;
    }

    .register-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .register-btn:hover::before {
      left: 100%;
    }

    .register-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(0, 255, 136, 0.4);
    }

    .login-section {
      text-align: center;
      margin-top: 16px;
    }

    .login-text {
      color: #a0a0a0;
      font-size: 14px;
    }

    .login-text a {
      color: #00ff88;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .login-text a:hover {
      color: #00ffaa;
      text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
    }

    /* Theme toggle button */
    .theme-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
      background: rgba(15, 15, 25, 0.8);
      border: 1px solid rgba(0, 255, 136, 0.3);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      z-index: 100;
    }

    .theme-toggle:hover {
      border-color: #00ff88;
      box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
      transform: scale(1.1);
    }

    .theme-toggle svg {
      width: 24px;
      height: 24px;
      stroke: #00ff88;
      transition: all 0.3s ease;
    }

    .theme-toggle:hover svg {
      stroke: #00ffaa;
    }

    body.light-mode .theme-toggle {
      background: rgba(241, 245, 249, 0.9);
      border: 1px solid rgba(0, 255, 136, 0.2);
    }

    body.light-mode .theme-toggle svg {
      stroke: #059669;
    }

    body.light-mode .theme-toggle:hover {
      border-color: #059669;
      box-shadow: 0 0 15px rgba(5, 150, 105, 0.2);
    }

    /* Responsive design */
    @media (max-width: 480px) {
      .register-container {
        margin: 20px;
        padding: 32px 24px;
      }

      .logo-text {
        font-size: 28px;
      }

      .form-row {
        flex-direction: column;
        gap: 0;
      }
    }

    /* Loading animation */
    .loading {
      position: relative;
      pointer-events: none;
    }

    .loading::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 20px;
      height: 20px;
      border: 2px solid transparent;
      border-top: 2px solid #000000;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: translate(-50%, -50%) rotate(0deg); }
      100% { transform: translate(-50%, -50%) rotate(360deg); }
    }
  </style>
</head>
<body>
  <!-- Background glow orbs -->
  <div class="glow-orb"></div>
  <div class="glow-orb"></div>
  <div class="glow-orb"></div>

  <!-- Theme toggle button -->
  <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="12" cy="12" r="5"/>
      <line x1="12" y1="1" x2="12" y2="3"/>
      <line x1="12" y1="21" x2="12" y2="23"/>
      <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
      <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
      <line x1="1" y1="12" x2="3" y2="12"/>
      <line x1="21" y1="12" x2="23" y2="12"/>
      <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
      <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
    </svg>
    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
    </svg>
  </button>

  <div class="register-container">
    <div class="register-header">
      <div class="logo-container">
        <h1 class="logo-text">BreatheWise</h1>
      </div>
      <p class="register-subtitle">Register as Administrator</p>
      <p class="info-text" style="margin-top: 8px; font-size: 12px;">Create an administrator account for full system access</p>
    </div>

    <div class="register-info">
      <p class="info-text">Fill in your details to create a new administrator account</p>
    </div>

    <form id="adminRegisterForm">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="first_name">First Name</label>
          <input 
            type="text" 
            id="first_name" 
            class="form-input" 
            placeholder="Enter your first name"
            required
          >
        </div>
        <div class="form-group">
          <label class="form-label" for="last_name">Last Name</label>
          <input 
            type="text" 
            id="last_name" 
            class="form-input" 
            placeholder="Enter your last name"
            required
          >
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input 
          type="text" 
          id="username" 
          class="form-input" 
          placeholder="Choose a username"
          required
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input 
          type="email" 
          id="email" 
          class="form-input" 
          placeholder="Enter your email address"
          required
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input 
          type="password" 
          id="password" 
          class="form-input" 
          placeholder="Create a password (min. 8 characters)"
          required
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="confirm_password">Confirm Password</label>
        <input 
          type="password" 
          id="confirm_password" 
          class="form-input" 
          placeholder="Confirm your password"
          required
        >
      </div>

      <button type="submit" class="register-btn" id="registerBtn">
        Register as Admin
      </button>
    </form>

    <div class="login-section">
      <p class="login-text">Already have an account? <a href="login.html">Sign in here</a></p>
      <p class="login-text" id="backToDashboard" style="margin-top: 8px; display: none;">
        <a href="index.html">← Back to Dashboard</a>
      </p>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const adminRegisterForm = document.getElementById('adminRegisterForm');
      const registerBtn = document.getElementById('registerBtn');
      const themeToggle = document.getElementById('themeToggle');
      const iconSun = document.querySelector('.icon-sun');
      const iconMoon = document.querySelector('.icon-moon');
      let isDarkMode = true;

      // Theme toggle functionality
      function toggleTheme() {
        isDarkMode = !isDarkMode;
        if (isDarkMode) {
          document.body.classList.remove('light-mode');
          iconSun.style.display = 'block';
          iconMoon.style.display = 'none';
          localStorage.setItem('theme', 'dark');
        } else {
          document.body.classList.add('light-mode');
          iconSun.style.display = 'none';
          iconMoon.style.display = 'block';
          localStorage.setItem('theme', 'light');
        }
      }

      // Load saved theme preference
      const savedTheme = localStorage.getItem('theme');
      if (savedTheme === 'light') {
        toggleTheme();
      }

      // Theme toggle event listener
      themeToggle.addEventListener('click', toggleTheme);

      // Form submission
      adminRegisterForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const first_name = document.getElementById('first_name').value.trim();
        const last_name = document.getElementById('last_name').value.trim();
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirm_password = document.getElementById('confirm_password').value;

        // Basic validation
        if (password !== confirm_password) {
          alert('Passwords do not match!');
          return;
        }

        if (password.length < 8) {
          alert('Password must be at least 8 characters long!');
          return;
        }

        // Add loading state
        registerBtn.classList.add('loading');
        registerBtn.textContent = 'Registering...';

        // Register with backend
        fetch('api/register.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            first_name: first_name,
            last_name: last_name,
            username: username,
            email: email,
            password: password,
            role: 'admin'
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message);
            window.location.href = 'index.html';
          } else {
            registerBtn.classList.remove('loading');
            registerBtn.textContent = 'Register as Admin';
            alert(data.message);
          }
        })
        .catch(error => {
          console.error('Registration error:', error);
          registerBtn.classList.remove('loading');
          registerBtn.textContent = 'Register as Admin';
          alert('An error occurred during registration. Please try again.');
        });
      });

      // Add some interactive effects
      const inputs = document.querySelectorAll('.form-input');
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.parentElement.style.transform = 'scale(1.02)';
        });

        input.addEventListener('blur', function() {
          this.parentElement.style.transform = 'scale(1)';
        });
      });

      // Add floating animation to the container
      const container = document.querySelector('.register-container');
      let mouseX = 0;
      let mouseY = 0;

      document.addEventListener('mousemove', function(e) {
        mouseX = (e.clientX / window.innerWidth - 0.5) * 20;
        mouseY = (e.clientY / window.innerHeight - 0.5) * 20;

        container.style.transform = `translateY(0) rotateX(${mouseY}deg) rotateY(${mouseX}deg)`;
      });
    });
  </script>
</body>
</html>
