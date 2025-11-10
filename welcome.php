<?php
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Travessist AI – Explore Maharashtra</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-blue: #3b82f6;
      --dark-bg: #1a1a1a;
      --dark-card: #2a2a2a;
      --dark-text: #ffffff;
      --dark-text-secondary: #a1a1aa;
      --light-bg: #ffffff;
      --light-card: #f8fafc;
      --light-text: #1f2937;
      --light-text-secondary: #6b7280;
      --border-color: #374151;
      --hover-color: #4f46e5;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      transition: all 0.3s ease;
      min-height: 100vh;
    }

    .dark {
      background-color: var(--dark-bg);
      color: var(--dark-text);
    }

    .light {
      background-color: var(--light-bg);
      color: var(--light-text);
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      border-bottom: 1px solid;
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(10px);
    }

    .dark .header {
      border-color: var(--border-color);
      background: rgba(26, 26, 26, 0.9);
    }

    .light .header {
      border-color: #e5e7eb;
      background: rgba(255, 255, 255, 0.9);
    }

    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--primary-blue);
    }

    .search-bar {
      flex: 1;
      max-width: 500px;
      margin: 0 2rem;
      position: relative;
    }

    .search-input {
      width: 100%;
      padding: 0.75rem 1rem 0.75rem 3rem;
      border-radius: 0.5rem;
      border: none;
      outline: none;
      font-size: 0.9rem;
    }

    .dark .search-input {
      background: var(--dark-card);
      color: var(--dark-text);
    }

    .light .search-input {
      background: var(--light-card);
      color: var(--light-text);
      border: 1px solid #e5e7eb;
    }

    .search-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      opacity: 0.5;
    }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .theme-toggle {
      background: none;
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      padding: 0.5rem;
      border-radius: 0.5rem;
    }

    .user-avatar {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      cursor: pointer;
    }

    .dark .user-avatar {
      background: var(--dark-card);
    }

    .light .user-avatar {
      background: var(--light-card);
    }

    .main-container {
      display: flex;
      min-height: calc(100vh - 80px);
    }

    .sidebar {
      width: 740px;
      padding: 5rem;
      border-right: 5px solid;
      overflow-y: auto;
      max-height: calc(1000vh - 800px);
    }

    .dark .sidebar {
      background: var(--dark-bg);
      border-color: var(--border-color);
    }

    .light .sidebar {
      background: var(--light-bg);
      border-color: #e5e7eb;
    }

    .sidebar.hidden {
      display: none;
    }

    .sidebar-close-btn {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      opacity: 0.6;
      display: none;
    }

    .assistant-card {
      border-radius: 1rem;
      padding: 1.5rem;
    }

    .dark .assistant-card {
      background: var(--dark-card);
    }

    .light .assistant-card {
      background: var(--light-card);
    }

    .assistant-header {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1rem;
      font-size: 1.2rem;
      font-weight: 600;
    }

    .ai-badge {
      background: var(--primary-blue);
      color: white;
      padding: 0.25rem 0.5rem;
      border-radius: 0.25rem;
      font-size: 0.75rem;
      font-weight: bold;
    }

    .chat-messages {
      max-height: 300px;
      overflow-y: auto;
      margin: 1rem 0;
    }

    .chat-message {
      margin-bottom: 1rem;
      animation: slideIn 0.3s ease-out;
    }

    .user-message {
      text-align: right;
    }

    .user-message .message-bubble {
      background: var(--primary-blue);
      color: white;
      padding: 0.75rem 1rem;
      border-radius: 1rem 1rem 0.25rem 1rem;
      display: inline-block;
      max-width: 80%;
      word-wrap: break-word;
    }

    .ai-message .message-bubble {
      padding: 0.75rem 1rem;
      border-radius: 1rem 1rem 1rem 0.25rem;
      display: inline-block;
      max-width: 80%;
      word-wrap: break-word;
    }

    .dark .ai-message .message-bubble {
      background: var(--border-color);
      color: var(--dark-text);
    }

    .light .ai-message .message-bubble {
      background: #f3f4f6;
      color: var(--light-text);
    }

    .typing-indicator {
      display: none;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1rem;
      margin-bottom: 1rem;
    }

    .typing-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--primary-blue);
      animation: typingDots 1.5s infinite;
    }

    .typing-dot:nth-child(2) {
      animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
      animation-delay: 0.4s;
    }

    @keyframes typingDots {
      0%, 60%, 100% { opacity: 0.4; }
      30% { opacity: 1; }
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .suggestions {
      margin-top: 1.5rem;
    }

    .suggestions h3 {
      margin-bottom: 1rem;
      font-size: 0.9rem;
      opacity: 0.8;
    }

    .suggestion-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
    }

    .suggestion-btn {
      padding: 0.5rem 1rem;
      border-radius: 1rem;
      border: none;
      cursor: pointer;
      font-size: 0.8rem;
      transition: all 0.3s ease;
    }

    .dark .suggestion-btn {
      background: var(--border-color);
      color: var(--dark-text);
    }

    .light .suggestion-btn {
      background: #e5e7eb;
      color: var(--light-text);
    }

    .suggestion-btn:hover {
      background: var(--primary-blue);
      color: white;
    }

    .chat-input {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-top: 1.5rem;
    }

    .chat-input input {
      flex: 1;
      padding: 0.75rem;
      border-radius: 0.5rem;
      border: none;
      outline: none;
    }

    .dark .chat-input input {
      background: var(--border-color);
      color: var(--dark-text);
    }

    .light .chat-input input {
      background: #f3f4f6;
      color: var(--light-text);
    }

    .send-btn {
      background: var(--primary-blue);
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 0.5rem;
      cursor: pointer;
    }

    .send-btn:hover {
      background: var(--hover-color);
    }

    .content {
      flex: 1;
      padding: 2rem;
      overflow-y: auto;
    }

    .welcome-section {
      text-align: center;
      margin-bottom: 3rem;
    }

    .welcome-title {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 1rem;
      background: linear-gradient(135deg, var(--primary-blue), var(--hover-color));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .welcome-subtitle {
      font-size: 1.2rem;
      opacity: 0.8;
      max-width: 600px;
      margin: 0 auto;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 3rem;
    }

    .stat-card {
      padding: 2rem;
      border-radius: 1rem;
      text-align: center;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .dark .stat-card {
      background: var(--dark-card);
    }

    .light .stat-card {
      background: var(--light-card);
    }

    .stat-card:hover {
      transform: translateY(-4px);
    }

    .stat-icon {
      font-size: 2.5rem;
      color: var(--primary-blue);
      margin-bottom: 1rem;
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 0.5rem;
    }

    .stat-label {
      opacity: 0.7;
      font-weight: 500;
    }

    .tabs {
      display: flex;
      gap: 2rem;
      margin-bottom: 2rem;
      border-bottom: 1px solid;
    }

    .dark .tabs {
      border-color: var(--border-color);
    }

    .light .tabs {
      border-color: #e5e7eb;
    }

    .tab {
      padding: 1rem 0;
      cursor: pointer;
      font-weight: 500;
      border-bottom: 2px solid transparent;
    }

    .tab.active {
      color: var(--primary-blue);
      border-bottom-color: var(--primary-blue);
    }

    .destinations-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 2rem;
    }

    .destination-card {
      border-radius: 1rem;
      overflow: hidden;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .dark .destination-card {
      background: var(--dark-card);
    }

    .light .destination-card {
      background: var(--light-card);
    }

    .destination-card:hover {
      transform: scale(1.02);
    }

    .destination-image {
      width: 100%;
      height: 250px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    .destination-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .destination-actions {
      position: absolute;
      top: 1rem;
      right: 1rem;
      display: flex;
      gap: 0.5rem;
    }

    .action-btn {
      background: rgba(255, 255, 255, 0.9);
      border: none;
      padding: 0.5rem;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .destination-info {
      padding: 1.5rem;
    }

    .destination-title {
      font-size: 1.5rem;
      font-weight: bold;
      margin-bottom: 0.5rem;
    }

    .destination-location {
      display: flex;
      align-items: center;
      gap: 0.3rem;
      opacity: 0.7;
      margin-bottom: 1rem;
    }

    .rating {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .stars {
      color: #fbbf24;
    }

    .destination-description {
      line-height: 1.6;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
    }

    .dark .destination-description {
      color: var(--dark-text-secondary);
    }

    .light .destination-description {
      color: var(--light-text-secondary);
    }

    .tags {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }

    .tag {
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.8rem;
    }

    .dark .tag {
      background: var(--border-color);
    }

    .light .tag {
      background: #e5e7eb;
    }

    .view-details-btn {
      width: 100%;
      padding: 0.75rem;
      background: var(--primary-blue);
      color: white;
      border: none;
      border-radius: 0.5rem;
      cursor: pointer;
      font-weight: 500;
    }

    .view-details-btn:hover {
      background: var(--hover-color);
    }

    .price {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--primary-blue);
      text-align: right;
      margin-bottom: 0.5rem;
    }

    .price-label {
      font-size: 0.8rem;
      opacity: 0.7;
      text-align: right;
    }

    .recommendations-section {
      text-align: center;
      padding: 4rem 2rem;
    }

    .recommendations-title {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 1rem;
    }

    .recommendations-subtitle {
      opacity: 0.7;
      margin-bottom: 2rem;
    }

    .get-recommendations-btn {
      padding: 1rem 2rem;
      background: var(--primary-blue);
      color: white;
      border: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
    }

    .get-recommendations-btn:hover {
      background: var(--hover-color);
    }

    .floating-chat-btn {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: var(--primary-blue);
      color: white;
      border: none;
      cursor: pointer;
      font-size: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 99;
    }

    .floating-chat-btn:hover {
      background: var(--hover-color);
      transform: scale(1.1);
    }

    .floating-chat-btn.active {
      background: #ef4444;
    }

    @media (max-width: 768px) {
      .main-container { flex-direction: column; }
      .sidebar { width: 100%; border-right: none; border-bottom: 1px solid; }
      .sidebar.hidden { transform: translateX(-100%); }
      .destinations-grid { grid-template-columns: 1fr; }
      .welcome-title { font-size: 2rem; }
    }


  .chat-message {
    display: flex;
    margin: 10px 0;
  }

  /* AI messages → left */
  .ai-message {
    justify-content: flex-start;
  }

  /* User messages → right */
  .user-message {
    justify-content: flex-end;
  }

  .message-bubble {
    border-radius: 18px;
    padding: 10px 14px;
    max-width: 75%;
    word-wrap: break-word;
    white-space: pre-wrap;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
  }

  /* AI message bubble style */
  .ai-message .message-bubble {
    background-color: #cdd9db;
    color: #cdeee8;
    border-top-left-radius: 0;
  }

  /* User message bubble style */
  .user-message .message-bubble {
    background-color: #595c59;
    color: #dfe6e0;
    border-top-right-radius: 0;
  }

  /* Typing indicator */
  #typingIndicator {
    font-style: italic;
    color: gray;
    margin: 5px;
    display: none;
    justify-content: flex-start;
  }

  /* Optional dark/light themes */
  body.dark {
    background-color: #121212;
    color: #f5f5f5;
  }

  body.light {
    background-color: #ffffff;
    color: #000000;
  }



</style>
<body class="dark">
  <header class="header">
    <div class="logo">Travessist</div>
    <div class="search-bar">
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input type="text" class="search-input" placeholder="Search for destinations..." />
    </div>
    <div class="header-actions">
      <button id="theme-toggle" class="theme-toggle"><i id="theme-icon" class="fas fa-sun"></i></button>
      <div class="user-avatar">TS</div> 

    </div>
  </header>

  <div class="main-container">
    <aside class="sidebar">
      <button class="sidebar-close-btn" onclick="toggleSidebar()"><i class="fa-solid fa-times"></i></button>
      <div class="assistant-card">
        <div class="assistant-header">Travel Assistant <span class="ai-badge">AI</span></div>
        <div id="chatMessages" class="chat-messages"></div>
        <div id="typingIndicator" class="typing-indicator">
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        </div>
        <div class="chat-input">
          <input id="chatInput" type="text" placeholder="Ask about Maharashtra" onkeydown="handleChatInput(event)" />
          <button class="send-btn" onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
        <div class="suggestions">
          <h3>Suggestions</h3>
          <div class="suggestion-buttons">
            <button class="suggestion-btn" onclick="useSuggestion('Hill stations in Maharashtra')">Hill Stations</button>
            <button class="suggestion-btn" onclick="useSuggestion('Historical places')">Historical Places</button>
            <button class="suggestion-btn" onclick="useSuggestion('Best beaches')">Beaches</button>
            <button class="suggestion-btn" onclick="useSuggestion('Pilgrimage sites')">Pilgrimage</button>
          </div>
        </div>
      </div>
    </aside>

    <div class="content">
      <section class="welcome-section">
        <h1 class="welcome-title">Welcome to Travessist</h1>
        <p class="welcome-subtitle">Explore Maharashtra's rich culture, beautiful landscapes, and unique travel experiences.</p>
      </section>

      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon"><i class="fa-solid fa-city"></i></div>
          <div class="stat-number">36</div>
          <div class="stat-label">Districts</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon"><i class="fa-solid fa-mountain"></i></div>
          <div class="stat-number">120+</div>
          <div class="stat-label">Tourist Spots</div>
        </div>

      </div>

      <div class="tabs">
        <div class="tab active" onclick="switchTab('overview')">Overview</div>
        <div class="tab" onclick="switchTab('districts')">Districts</div>
        <div class="tab" onclick="switchTab('destinations')">Popular Destinations</div>
      </div>

      <div id="overviewTab" class="tab-content">
        <div class="recommendations-section">
          <h2 class="recommendations-title">Get Personalized Recommendations</h2>
          <p class="recommendations-subtitle">Let Travessist help plan your perfect Maharashtra trip!</p>
          <button class="get-recommendations-btn" onclick="useSuggestion('Plan a 3-day Maharashtra trip')">Ask Travessist</button>
        </div>
      </div>

      <div id="districtsTab" class="tab-content" style="display: none;">
        <h2 style="font-size: 2rem; margin-bottom: 2rem;">Maharashtra Districts & Tourist Attractions</h2>
        <div class="destinations-grid" id="districtsGrid"></div>
      </div>

      <div id="destinationsTab" class="tab-content" style="display: none;">
        <h2 style="font-size: 2rem; margin-bottom: 2rem;">Popular Tourist Destinations</h2>
        <div class="destinations-grid" id="destinationsGrid"></div>
      </div>
    </div>
  </div>
  <div id="typingIndicator" style="display:none; align-items:center;">
  <span>Travessist is typing<span class="dots">.</span></span>
</div>


  <button class="floating-chat-btn" id="floatingChatBtn" onclick="toggleSidebar()">
    <i class="fa-solid fa-message"></i>
  </button>

  <script>
    const destinationImages = {
      "Lonavala-Khandala": "https://th.bing.com/th/id/OIP.kaiO_2okQNfFekmWTfVMZgHaFj?w=247&h=186&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Mahabaleshwar": "data:image/webp;base64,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",
      "Matheran": "data:image/webp;base64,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",
      "Alibaug": "https://th.bing.com/th/id/OIP.hZU9S6i6in8-7NSxPgON-gHaFj?w=256&h=192&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Ganpatipule": "https://tse2.mm.bing.net/th/id/OIP.NtrZqfTo5Y3DE3hmY1YC4wHaFS?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
      "Shirdi": "data:image/webp;base64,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",
      "Ajanta Caves": "data:image/webp;base64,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",
      "Ellora Caves": "https://th.bing.com/th/id/OIP.7S7Ie6MzLGBLFQnCr7PzOAHaFj?w=234&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Tadoba": "data:image/webp;base64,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",
      "Panchgani": "https://th.bing.com/th/id/OIP.m3uUHO3lrb0ti7pi-5FqCAHaEK?w=347&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Lavasa": "data:image/webp;base64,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",
      "Malvan": "https://th.bing.com/th/id/OIP.7CU9W8I-nyIzd3s5bWwpEQHaEO?w=320&h=182&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Chikhaldara": "https://th.bing.com/th/id/OIP.seGdLbbdbIa-DQkue2eBTgHaFj?w=227&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Toranmal": "https://th.bing.com/th/id/OIP.Qdu-tQkkNB9vznXx6wCmWAHaFj?w=207&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3",
      "Bhandardara": "data:image/webp;base64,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",
      "Amboli": "data:image/webp;base64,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"
    };

    const maharashtraDistricts = [
      { name: "Mumbai City", attractions: ["Gateway of India", "Marine Drive", "Elephanta Caves"], famous: "Financial capital, beaches" },
      { name: "Pune", attractions: ["Shaniwar Wada", "Aga Khan Palace", "Sinhagad Fort"], famous: "Cultural capital, forts" },
      { name: "Aurangabad", attractions: ["Ajanta Caves", "Ellora Caves", "Bibi Ka Maqbara"], famous: "UNESCO sites, caves" },
      { name: "Nashik", attractions: ["Trimbakeshwar Temple", "Sula Vineyards", "Pandavleni Caves"], famous: "Temples, vineyards" },
      { name: "Raigad", attractions: ["Raigad Fort", "Murud Janjira Fort", "Kashid Beach"], famous: "Forts, beaches" },
      { name: "Kolhapur", attractions: ["Mahalaxmi Temple", "Panhala Fort", "Rankala Lake"], famous: "Temples, palaces" },
      { name: "Satara", attractions: ["Kaas Plateau", "Ajinkyatara Fort", "Thoseghar Waterfalls"], famous: "Hill forts, valleys" },
      { name: "Ratnagiri", attractions: ["Ganpatipule Beach", "Jaigad Fort", "Thibaw Palace"], famous: "Beaches, mangoes" },
      { name: "Sindhudurg", attractions: ["Sindhudurg Fort", "Tarkarli Beach", "Malvan"], famous: "Beaches, forts" },
      { name: "Nagpur", attractions: ["Deekshabhoomi", "Sitabuldi Fort", "Maharaj Bagh Zoo"], famous: "Orange city" },
      { name: "Chandrapur", attractions: ["Tadoba National Park", "Chandrapur Fort"], famous: "Wildlife, tigers" },
      { name: "Amravati", attractions: ["Chikhaldara", "Melghat Tiger Reserve"], famous: "Hill station, wildlife" },
      { name: "Ahmednagar", attractions: ["Shirdi", "Bhandardara", "Ahmad Nagar Fort"], famous: "Pilgrimage, history" },
      { name: "Thane", attractions: ["Upvan Lake", "Yeoor Hills", "Kelva Beach"], famous: "Lakes, hills" },
      { name: "Nanded", attractions: ["Hazur Sahib Gurudwara", "Kandhar Fort"], famous: "Sikh holy city" },
      { name: "Jalgaon", attractions: ["Ajanta Caves", "Patnadevi Temple"], famous: "Gateway to Ajanta" }, 
      { name: "Wardha ", attractions: ["Bapu Koti ","Bor Tiger Reserve"], famous:"Bapu Koti"}
    ];

    const popularDestinations = [
      { name: "Lonavala-Khandala", district: "Pune", type: "Hill Station", attractions: ["Tiger's Leap", "Bhushi Dam", "Karla Caves"], price: 2500 },
      { name: "Mahabaleshwar", district: "Satara", type: "Hill Station", attractions: ["Venna Lake", "Pratapgad Fort", "Arthur's Seat"], price: 3500 },
      { name: "Matheran", district: "Raigad", type: "Hill Station", attractions: ["Panorama Point", "Echo Point", "Charlotte Lake"], price: 3000 },
      { name: "Alibaug", district: "Raigad", type: "Beach", attractions: ["Alibaug Beach", "Kolaba Fort", "Kashid Beach"], price: 4000 },
      { name: "Ganpatipule", district: "Ratnagiri", type: "Beach & Temple", attractions: ["Ganpatipule Beach", "Swayambhu Ganpati Temple"], price: 3500 },
      { name: "Shirdi", district: "Ahmednagar", type: "Pilgrimage", attractions: ["Sai Baba Temple", "Dwarkamai", "Chavadi"], price: 2000 },
      { name: "Ajanta Caves", district: "Aurangabad", type: "UNESCO Heritage", attractions: ["Buddhist Temples", "Ancient Art"], price: 1500 },
      { name: "Ellora Caves", district: "Aurangabad", type: "UNESCO Heritage", attractions: ["Kailasa Temple", "Buddhist Caves"], price: 1500 },
      { name: "Tadoba", district: "Chandrapur", type: "Wildlife", attractions: ["Tiger Safari", "Tadoba Lake"], price: 5000 },
      { name: "Panchgani", district: "Satara", type: "Hill Station", attractions: ["Table Land", "Sydney Point", "Parsi Point"], price: 3000 },
      { name: "Lavasa", district: "Pune", type: "Planned City", attractions: ["Lakeside Promenade", "Temghar Dam"], price: 4500 },
      { name: "Malvan", district: "Sindhudurg", type: "Beach", attractions: ["Tarkarli Beach", "Sindhudurg Fort"], price: 4000 },
      { name: "Chikhaldara", district: "Amravati", type: "Hill Station", attractions: ["Melghat Tiger Reserve", "Bhimkund"], price: 2800 },
      { name: "Toranmal", district: "Nandurbar", type: "Hill Station", attractions: ["Yashwant Lake", "Lotus Lake"], price: 2500 },
      { name: "Bhandardara", district: "Ahmednagar", type: "Hill Station", attractions: ["Arthur Lake", "Randha Falls"], price: 3000 },
      { name: "Amboli", district: "Sindhudurg", type: "Hill Station", attractions: ["Amboli Waterfall", "Sunset Point"], price: 2800 }
    ];

    function toggleSidebar() {
      const sidebar = document.querySelector('.sidebar');
      const btn = document.getElementById('floatingChatBtn');
      sidebar.classList.toggle('hidden');
      btn.classList.toggle('active');
    }

    function switchTab(tabName) {
      document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
      document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
      
      if (tabName === 'overview') {
        document.getElementById('overviewTab').style.display = 'block';
        document.querySelectorAll('.tab')[0].classList.add('active');
      } else if (tabName === 'districts') {
        document.getElementById('districtsTab').style.display = 'block';
        document.querySelectorAll('.tab')[1].classList.add('active');
        loadDistricts();
      } else if (tabName === 'destinations') {
        document.getElementById('destinationsTab').style.display = 'block';
        document.querySelectorAll('.tab')[2].classList.add('active');
        loadDestinations();
      }
    }

    function loadDistricts() {
      const grid = document.getElementById('districtsGrid');
      if (grid.children.length > 0) return;
      
      maharashtraDistricts.forEach(district => {
        const card = document.createElement('div');
        card.className = 'destination-card';
        card.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        
        card.innerHTML = `
          <div class="destination-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
            <i class="fa-solid fa-city" style="font-size: 4rem; color: white;"></i>
          </div>
          <div class="destination-info">
            <h3 class="destination-title" style="color: white;">${district.name}</h3>
            <div class="destination-location" style="color: rgba(255,255,255,0.8);">
              <i class="fa-solid fa-location-dot"></i> ${district.famous}
            </div>
            <p class="destination-description" style="color: rgba(255,255,255,0.9); margin: 1rem 0;">
              <strong>Key Attractions:</strong> ${district.attractions.slice(0, 3).join(', ')}${district.attractions.length > 3 ? ` +${district.attractions.length - 3} more` : ''}
            </p>
            <div class="tags">
              ${district.attractions.slice(0, 2).map(attr => `<span class="tag" style="background: rgba(255,255,255,0.2); color: white;">${attr}</span>`).join('')}
            </div>
            <button class="view-details-btn" onclick="exploreDistrict('${district.name}')">
              <i class="fa-solid fa-compass"></i> Explore ${district.name}
            </button>
          </div>
        `;
        grid.appendChild(card);
      });
    }

    function loadDestinations() {
      const grid = document.getElementById('destinationsGrid');
      if (grid.children.length > 0) return;
      
      popularDestinations.forEach(dest => {
        const card = document.createElement('div');
        card.className = 'destination-card';
        const imgUrl = destinationImages[dest.name] || destinationImages["Lonavala-Khandala"];
        
        card.innerHTML = `
          <div class="destination-image">
            <img src="${imgUrl}" alt="${dest.name}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22400%22%3E%3Crect fill=%22%234f46e5%22 width=%22600%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 font-size=%2232%22 fill=%22white%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E${dest.name}%3C/text%3E%3C/svg%3E'"/>
            <div class="destination-actions">
              <button class="action-btn" onclick="event.stopPropagation()"><i class="fa-solid fa-heart"></i></button>
              <button class="action-btn" onclick="event.stopPropagation()"><i class="fa-solid fa-share-nodes"></i></button>
            </div>
          </div>
          <div class="destination-info">
            <h3 class="destination-title">${dest.name}</h3>
            <div class="destination-location">
              <i class="fa-solid fa-location-dot"></i> ${dest.district}, Maharashtra
            </div>
            <div class="rating">
              <span class="stars">★★★★☆</span>
              <span>(4.5)</span>
            </div>
            <p class="destination-description">
              ${dest.attractions.join(' • ')}
            </p>
            <div class="tags">
              <span class="tag">${dest.type}</span>
            </div>
            <div class="price">₹${dest.price.toLocaleString()}</div>
            <div class="price-label">per person (avg.)</div>
            <button class="view-details-btn" onclick="askAbout('${dest.name}')">View Details</button>
          </div>
        `;
        grid.appendChild(card);
      });
    }

    function exploreDistrict(districtName) {
      const message = `Tell me about tourist attractions in ${districtName}, Maharashtra`;
      document.getElementById('chatInput').value = message;
      sendMessage();
    }

    function askAbout(placeName) {
      const message = `Tell me everything about ${placeName}`;
      document.getElementById('chatInput').value = message;
      sendMessage();
    }

    window.switchTab = switchTab;
    window.exploreDistrict = exploreDistrict;
    window.askAbout = askAbout;
    window.toggleSidebar = toggleSidebar;
  </script>

  <script type="module">
  import { GoogleGenerativeAI } from "https://esm.run/@google/generative-ai";

  // --- Initialize Gemini ---
  const API_KEY = "AIzaSyDUs9Q9aJdz1meJmXaaweigHnryFd7zXck";
  const genAI = new GoogleGenerativeAI(API_KEY);
  const model = genAI.getGenerativeModel({ model: "gemini-2.0-flash" });

  // --- Start chat with style instruction ---
  const chat = model.startChat({
    history: [
      {
        role: "user",
        parts: [
          {
            text:
              "You are TravelAI, a friendly and knowledgeable travel assistant. " +
              "Always reply in clear, pointwise or numbered bullet format with **bold titles** and short explanations. " +
              "Keep your answers easy to read and visually organized.",
          },
        ],
      },
    ],
  });

  const chatMessages = document.getElementById("chatMessages");
  const chatInput = document.getElementById("chatInput");
  const typingIndicator = document.getElementById("typingIndicator");

  // --- Send message function (with streaming) ---
  async function sendMessage() {
    const userMessage = chatInput.value.trim();
    if (!userMessage) return;

    appendMessage(userMessage, "user");
    chatInput.value = "";
    typingIndicator.style.display = "flex";

    try {
      // Streamed response
      const result = await chat.sendMessageStream(userMessage);

      // Create empty AI message bubble
      appendMessage("", "ai");
      const aiMessageBubble = chatMessages.lastElementChild.querySelector(".message-bubble");

      let aiReply = "";

      for await (const chunk of result.stream) {
        const chunkText = chunk.text();
        if (chunkText) {
          aiReply += chunkText;

          // Format for readability (preserve lists, bold, spacing)
          const formattedText = aiReply
            .replace(/\*\*(.*?)\*\*/g, " $1")  // optional markdown bold style
            .replace(/(\d+\.|\•|-)/g, "•")        // unify bullet styles
            .replace(/\n{2,}/g, "\n\n");          // preserve spacing

          aiMessageBubble.textContent = formattedText;
          chatMessages.scrollTop = chatMessages.scrollHeight;
        }
      }

      await result.response;
    } catch (err) {
      console.error("API Error:", err);
      appendMessage("⚠️ Sorry, TravelAI service is temporarily unavailable.", "ai");
    } finally {
      typingIndicator.style.display = "none";
    }
  }

  // --- Append message to chat ---
  function appendMessage(text, sender) {
    const msgDiv = document.createElement("div");
    msgDiv.classList.add("chat-message", sender === "ai" ? "ai-message" : "user-message");

    const bubble = document.createElement("div");
    bubble.classList.add("message-bubble");
    bubble.textContent = text || "";

    msgDiv.appendChild(bubble);
    chatMessages.appendChild(msgDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  // --- Handle Enter key ---
  function handleChatInput(event) {
    if (event.key === "Enter") {
      event.preventDefault();
      sendMessage();
    }
  }

  // --- Quick suggestions ---
  function useSuggestion(text) {
    chatInput.value = text;
    sendMessage();
  }

  // --- Theme toggle (Dark/Light mode) ---
  const themeToggle = document.getElementById("theme-toggle");
  const themeIcon = document.getElementById("theme-icon");

  themeToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    document.body.classList.toggle("light");
    themeIcon.classList.toggle("fa-sun");
    themeIcon.classList.toggle("fa-moon");
  });

  // --- Typing animation (dots) ---
  setInterval(() => {
    if (typingIndicator.style.display === "flex") {
      const dots = typingIndicator.querySelector(".dots");
      if (dots) {
        dots.textContent = dots.textContent.length >= 3 ? "" : dots.textContent + ".";
      }
    }
  }, 400);

  // --- Expose to global scope for HTML ---
  window.sendMessage = sendMessage;
  window.handleChatInput = handleChatInput;
  window.useSuggestion = useSuggestion;
</script>


</body>
</html>