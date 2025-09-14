# BreatheWise - IoT Air Quality Monitoring Dashboard

A clean and modern web dashboard interface for monitoring IoT air quality sensors in real-time.

## Features

### 🎯 **Real-Time Sensor Monitoring**
- **CO₂**: Carbon dioxide levels in ppm with status indicators
- **VOCs**: Volatile Organic Compounds in ppb
- **PM2.5**: Fine particulate matter in µg/m³
- **PM10**: Coarse particulate matter in µg/m³
- **Temperature**: Ambient temperature in °C
- **Humidity**: Relative humidity percentage

### 📊 **Interactive Charts**
- **Trend Graphs**: Line charts showing sensor data over time
- **Analytics Chart**: Doughnut chart displaying air quality distribution
- **Tabbed Interface**: Switch between different sensor parameters

### 🎛️ **Manual Controls**
- **Fan Control**: Toggle ventilation system on/off
- **Humidifier Control**: Manage humidity levels
- **Air Purifier Control**: Control air purification system

### 🎨 **Modern UI/UX**
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Dark/Light Mode**: Toggle between themes with persistent storage
- **Clean Layout**: Minimal, flat design focused on data presentation
- **Green Color Scheme**: Professional appearance with status-based color coding

### 📱 **Navigation**
- **Dashboard**: Main monitoring view
- **Manage Devices**: Device configuration and management
- **Threshold Settings**: Customize alert thresholds
- **User Management**: User access control
- **Alert Settings**: Notification preferences
- **Data Export**: Download sensor data
- **System Logs**: View system activity

## Technical Details

### **Frontend Technologies**
- **HTML5**: Semantic markup structure with no inline styles
- **CSS3**: Complete external stylesheet with CSS Grid and Flexbox
- **JavaScript (ES6+)**: Interactive functionality and charts
- **Chart.js**: Data visualization library

### **Features**
- **Real-time Updates**: Simulated sensor data updates every 5 seconds
- **Theme Persistence**: Remembers user's theme preference
- **Responsive Grid**: Adaptive layout for different screen sizes
- **Smooth Animations**: Value changes and hover effects
- **Status Indicators**: Color-coded air quality classifications

### **Browser Support**
- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Getting Started

1. **Open the Dashboard**
   - Navigate to `index.html` in your web browser
   - The dashboard will load with default sensor values

2. **Navigate the Interface**
   - Use the left sidebar to access different sections
   - Click on trend graph tabs to view different sensor data
   - Toggle manual controls to simulate device operation

3. **Customize Your Experience**
   - Click the theme toggle button to switch between light/dark modes
   - Your preference will be saved for future visits

## File Structure

```
WEB DASHBOARD/
├── index.html              # Main dashboard HTML
├── assets/
│   ├── css/
│   │   └── styles.css      # Complete external stylesheet
│   └── js/
│       ├── app.js          # Main application logic
│       ├── config.js       # Configuration settings
│       └── mock.js         # Mock data generation
├── img/                    # Background images
└── README.md              # This file
```

## Configuration

Edit `assets/js/config.js` to customize:
- API endpoints for real sensor data
- WebSocket connections
- Polling intervals
- Device identification

## Customization

### **Adding New Sensors**
1. Add sensor card HTML in `index.html`
2. Update CSS classes in `styles.css`
3. Add sensor logic in `app.js`

### **Modifying Colors**
Update CSS custom properties in `:root` selector:
```css
:root {
  --green: #08c167;
  --green-dark: #039e53;
  --sidebar-bg: #065f46;
  /* ... other colors */
}
```

### **Changing Layout**
Modify CSS Grid definitions in `.app-layout` and related classes.

## License

This project is open source and available under the MIT License.

---

**BreatheWise Dashboard** - Making air quality monitoring simple and beautiful. 