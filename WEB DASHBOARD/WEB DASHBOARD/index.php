<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BreatheWise - IoT Air Quality Dashboard</title>
  <link rel="stylesheet" href="assets/css/styles.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
  <div class="app-layout" data-theme="light">
    <!-- Left Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <h1 class="logo">BreatheWise</h1>
      </div>
      
      <nav class="sidebar-nav">
        <a href="#" class="nav-item active" data-view="dashboard">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <polyline points="9,22 9,12 15,12 15,22"/>
          </svg>
          Dashboard
        </a>

        <a href="#" class="nav-item" data-view="alerts">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
          Alert Settings
        </a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main">
      <!-- Header -->
      <header class="main-header">
        <div class="header-left">
          <h1 class="main-title">BreatheWise</h1>
          <p class="subtitle">Real-Time Air Quality Dashboard</p>
        </div>
        <div class="header-right">
          <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">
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
            <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
          </button>
          <div class="user-menu">
            <button class="user-button" id="userMenuBtn">
              <svg class="user-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
              <span>User</span>
              <svg class="dropdown-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6,9 12,15 18,9"/>
              </svg>
            </button>
            <div class="user-dropdown" id="userDropdown">
              <div class="dropdown-section">
                <h4>Theme</h4>
                <div class="theme-options">
                  <button class="theme-option" data-theme="light">
                    <div class="theme-preview light-preview"></div>
                    <span>Light Mode</span>
                  </button>
                  <button class="theme-option" data-theme="dark">
                    <div class="theme-preview dark-preview"></div>
                    <span>Dark Mode</span>
                  </button>
                </div>
              </div>
              <div class="dropdown-section">
                <h4>Profile</h4>
                <button class="dropdown-item" id="editProfileBtn">
                  <svg class="dropdown-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                  Edit Profile
                </button>
                <button class="dropdown-item" id="changePasswordBtn">
                  <svg class="dropdown-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <circle cx="12" cy="16" r="1"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                  </svg>
                  Change Password
                </button>
                <button class="dropdown-item" id="registerAdminBtn">
                  <svg class="dropdown-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M16 11l2 2 4-4"/>
                  </svg>
                  Register as Admin
                </button>
              </div>
            </div>
          </div>
          <button class="logout-btn" data-view="logout">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
              <polyline points="16,17 21,12 16,7"/>
              <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Log Out
          </button>
        </div>
      </header>

             <!-- Sensor Readings Grid -->
       <section class="sensor-grid">
         <div class="sensor-card" id="co2-card" data-status="moderate">
           <div class="sensor-icon">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 3.41A2 2 0 1 0 14 16H2m12.59-7.41A2 2 0 1 1 16 12H2"/>
             </svg>
             <span>Carbon Dioxide</span>
           </div>
           <div class="sensor-value" id="co2-value">850</div>
           <div class="sensor-unit">ppm</div>
           <div class="sensor-status moderate">Moderate</div>
         </div>
         
         <div class="sensor-card" id="voc-card" data-status="moderate">
           <div class="sensor-icon">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <path d="M12 2c-2.5 0-4.5 2-4.5 4.5s2 4.5 4.5 4.5 4.5-2 4.5-4.5S14.5 2 12 2z"/>
               <path d="M12 6v6"/>
               <path d="M12 16h.01"/>
               <path d="M3 12a9 9 0 1 1 18 0 9 9 0 0 1-18 0z"/>
             </svg>
             <span>Air Toxins</span>
           </div>
           <div class="sensor-value" id="voc-value">305</div>
           <div class="sensor-unit">ppb</div>
           <div class="sensor-status moderate">Moderate</div>
         </div>
         
         <div class="sensor-card" id="pm25-card" data-status="good">
           <div class="sensor-icon">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <circle cx="12" cy="12" r="3"/>
               <path d="M12 1v6m0 6v6"/>
               <path d="M1 12h6m6 0h6"/>
             </svg>
             <span>Fine Particles</span>
           </div>
           <div class="sensor-value" id="pm25-value">7.0</div>
           <div class="sensor-unit">µg/m³</div>
           <div class="sensor-status good">Good</div>
         </div>
         
         <div class="sensor-card" id="temp-card" data-status="normal">
           <div class="sensor-icon">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/>
             </svg>
             <span>Temperature</span>
           </div>
           <div class="sensor-value" id="temp-value">1.9</div>
           <div class="sensor-unit">°C</div>
           <div class="sensor-status"></div>
         </div>
         
         <div class="sensor-card" id="humidity-card" data-status="normal">
           <div class="sensor-icon">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
               <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" transform="rotate(180 12 12)"/>
             </svg>
             <span>Humidity</span>
           </div>
           <div class="sensor-value" id="humidity-value">54</div>
           <div class="sensor-unit">%</div>
           <div class="sensor-status"></div>
         </div>
         
         <div class="sensor-card" id="pm10-card" data-status="good">
           <div class="sensor-icon">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <circle cx="12" cy="12" r="10"/>
               <path d="M12 6v6l4 2"/>
             </svg>
             <span>Coarse Particles</span>
           </div>
           <div class="sensor-value" id="pm10-value">4.1</div>
           <div class="sensor-unit">µg/m³</div>
           <div class="sensor-status good">Good</div>
         </div>
       </section>



      <!-- Middle Section -->
      <section class="middle-section">
        <!-- Trend Graphs -->
        <div class="trend-section">
          <h3 class="section-title">Trend Graphs</h3>
          <div class="trend-tabs">
            <button class="trend-tab active" data-parameter="co2">CO₂</button>
            <button class="trend-tab" data-parameter="voc">VOCs</button>
            <button class="trend-tab" data-parameter="pm25">PM2.5</button>
            <button class="trend-tab" data-parameter="temp">Temp</button>
            <button class="trend-tab" data-parameter="hum">Hum</button>
            <button class="trend-tab dropdown">
              <span>More</span>
              <svg class="dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6,9 12,15 18,9"/>
              </svg>
            </button>
          </div>
          <div class="trend-chart">
            <canvas id="trendChart" width="400" height="200"></canvas>
          </div>
        </div>


      </section>


    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/mock.js"></script>
</body>
</html> 