window.CONFIG = {
  DISABLE_READINGS: true,        // When true, the UI stays static (no data fetching or mock updates)
  USE_MOCK_DATA: true,           // Set to false to use your backend API/WebSocket
  API_BASE_URL: 'http://localhost:8080/api', // Replace with your API
  WS_URL: 'ws://localhost:8080/ws',          // Replace with your WebSocket endpoint
  POLL_INTERVAL_MS: 3000,        // Fallback AJAX polling interval
  DEVICE_ID: 'BW-001',
  MAX_POINTS: 500                // Max points kept per sensor in chart buffers
};