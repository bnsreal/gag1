<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Sheckles Shop</title>
  <style>
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      background: 
        repeating-conic-gradient(
          #4a2410 0% 25%,
          #3d1d0c 25% 50%
        ) 50% / 60px 60px;
    }

    .nav-buttons {
      display: flex;
      gap: 10px;
      padding: 15px;
      background: #67b93e;
      width: 100%;
      box-sizing: border-box;
      justify-content: center;
      position: fixed;
      top: 0;
      z-index: 1000;
      background-image: 
        repeating-conic-gradient(
          #67b93e 0% 25%,
          #4a8c2b 25% 50%
        );
      background-size: 40px 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .nav-button {
      padding: 10px 30px;
      font-size: 24px;
      font-weight: bold;
      font-family: 'Arial Black', sans-serif;
      text-transform: uppercase;
      border: 3px solid #000;
      border-radius: 8px;
      cursor: pointer;
      text-shadow: 2px 2px 0 #000;
      box-shadow: 0 6px 0 #000;
      transition: all 0.2s ease;
      position: relative;
      top: 0;
      text-decoration: none;
      display: inline-block;
    }

    .nav-button:hover {
      transform: translateY(-2px);
      filter: brightness(1.1);
    }

    .nav-button:active {
      transform: translateY(4px);
      box-shadow: 0 2px 0 #000;
      filter: brightness(0.95);
    }

    .nav-button.sheckles {
      background: #3498db;
      color: white;
    }

    .nav-button.garden {
      background: #8b4513;
      color: white;
    }

    .nav-button.sell {
      background: #e74c3c;
      color: white;
    }

    .nav-button.home {
      background: #9b59b6;
      color: white;
    }

    .content {
      margin-top: 100px;
      padding: 20px;
      display: grid;
      grid-template-columns: 300px 1fr 300px;
      gap: 20px;
      max-width: 1400px;
      margin-left: auto;
      margin-right: auto;
      min-height: calc(100vh - 140px);
    }

    .sheckle-main {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 20px;
    }

    .sheckle-lore {
      background: rgba(0, 0, 0, 0.8);
      border: 2px solid #4d0099;
      border-radius: 15px;
      padding: 20px;
      color: #fff;
      height: fit-content;
      box-shadow: 0 0 20px rgba(77, 0, 153, 0.3);
      animation: lorePulse 3s infinite alternate;
    }

    @keyframes lorePulse {
      from { box-shadow: 0 0 20px rgba(77, 0, 153, 0.3); }
      to { box-shadow: 0 0 30px rgba(77, 0, 153, 0.6); }
    }

    .sheckle-lore h2 {
      color: #9932CC;
      font-size: 24px;
      margin-bottom: 15px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .sheckle-lore p {
      font-style: italic;
      line-height: 1.6;
      color: #ddd;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
      margin-bottom: 15px;
    }

    .sheckle-stats {
      margin-top: 20px;
      border-top: 1px solid rgba(153, 50, 204, 0.3);
      padding-top: 15px;
    }

    .stat-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      color: #9932CC;
    }

    .recommended-items {
      background: rgba(0, 0, 0, 0.8);
      border: 2px solid #ffd700;
      border-radius: 15px;
      padding: 20px;
      height: fit-content;
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
      animation: recPulse 3s infinite alternate;
    }

    @keyframes recPulse {
      from { box-shadow: 0 0 20px rgba(255, 215, 0, 0.3); }
      to { box-shadow: 0 0 30px rgba(255, 215, 0, 0.6); }
    }

    .recommended-items h2 {
      color: #ffd700;
      font-size: 24px;
      margin-bottom: 15px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .rec-item {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(0, 0, 0, 0.5);
      padding: 10px;
      border-radius: 10px;
      margin-bottom: 10px;
      transition: all 0.3s ease;
      cursor: pointer;
      border: 1px solid rgba(255, 215, 0, 0.2);
    }

    .rec-item:hover {
      transform: translateX(5px);
      background: rgba(255, 215, 0, 0.1);
      border-color: rgba(255, 215, 0, 0.4);
    }

    .rec-item img {
      width: 50px;
      height: 50px;
      object-fit: contain;
    }

    .rec-info {
      flex: 1;
    }

    .rec-name {
      color: #ffd700;
      font-weight: bold;
      margin-bottom: 4px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .rec-price {
      color: #00ff00;
      font-size: 12px;
    }

    .you-might-like {
      grid-column: 1 / -1;
      background: rgba(0, 0, 0, 0.8);
      border: 2px solid #4d0099;
      border-radius: 15px;
      padding: 20px;
      margin-top: 20px;
      box-shadow: 0 0 20px rgba(77, 0, 153, 0.3);
    }

    .you-might-like h2 {
      color: #9932CC;
      font-size: 24px;
      text-align: center;
      margin-bottom: 20px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .carousel {
      position: relative;
      padding: 0 40px;
    }

    .carousel-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 40px;
      height: 40px;
      background: #4d0099;
      border: none;
      border-radius: 50%;
      color: white;
      font-size: 24px;
      cursor: pointer;
      z-index: 1;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .carousel-btn:hover {
      background: #3a0075;
      transform: translateY(-50%) scale(1.1);
    }

    .carousel-btn.prev { left: 0; }
    .carousel-btn.next { right: 0; }

    .carousel-items {
      display: flex;
      gap: 20px;
      overflow-x: auto;
      scroll-behavior: smooth;
      padding: 10px 0;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }

    .carousel-items::-webkit-scrollbar {
      display: none;
    }

    .carousel-item {
      flex: 0 0 200px;
      background: rgba(0, 0, 0, 0.5);
      border: 1px solid rgba(77, 0, 153, 0.3);
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .carousel-item:hover {
      transform: translateY(-5px);
      background: rgba(77, 0, 153, 0.2);
      border-color: rgba(77, 0, 153, 0.6);
    }

    .carousel-item img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .carousel-item .item-name {
      color: #9932CC;
      font-weight: bold;
      margin-bottom: 5px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .carousel-item .item-price {
      color: #00ff00;
      font-size: 14px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .sheckle-card {
      background: rgba(0, 0, 0, 0.8);
      border: 3px solid #ffd700;
      border-radius: 15px;
      padding: 20px;
      width: 300px;
      text-align: center;
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
      animation: glow 2s infinite alternate;
    }

    @keyframes glow {
      from {
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
      }
      to {
        box-shadow: 0 0 30px rgba(255, 215, 0, 0.6);
      }
    }

    .sheckle-image {
      width: 200px;
      height: 200px;
      object-fit: contain;
      margin: 20px auto;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .sheckle-name {
      font-size: 24px;
      color: #ffd700;
      font-weight: bold;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      margin-bottom: 10px;
    }

    .sheckle-value {
      font-size: 18px;
      color: #00ff00;
      margin: 10px 0;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
    }

    .sheckle-price {
      font-size: 28px;
      color: #ff6b6b;
      font-weight: bold;
      margin: 15px 0;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .price-icon {
      width: 24px;
      height: 24px;
      background: #ff6b6b;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      box-shadow: 0 0 10px rgba(255, 107, 107, 0.3);
    }

    .original-price {
      color: #888;
      text-decoration: line-through;
      font-size: 20px;
      margin-right: 10px;
    }

    .sale-price {
      color: #00ff00;
      animation: pulseSale 2s infinite;
    }

    @keyframes pulseSale {
      0% { text-shadow: 2px 2px 4px rgba(0, 255, 0, 0.3); }
      50% { text-shadow: 2px 2px 15px rgba(0, 255, 0, 0.6); }
      100% { text-shadow: 2px 2px 4px rgba(0, 255, 0, 0.3); }
    }

    .buy-now-btn {
      background: #4d0099;
      color: white;
      border: none;
      padding: 12px 30px;
      font-size: 20px;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      margin-top: 15px;
      transition: all 0.3s ease;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
      box-shadow: 0 0 20px rgba(77, 0, 153, 0.3);
      border: 2px solid #3a0075;
      width: 80%;
      display: inline-block;
    }

    .buy-now-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 30px rgba(77, 0, 153, 0.6);
      background: #5b00b3;
    }

    .buy-now-btn:active {
      transform: translateY(1px);
      box-shadow: 0 0 15px rgba(77, 0, 153, 0.4);
    }

    .rarity-badge {
      background: #4d0099;
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 16px;
      font-weight: bold;
      display: inline-block;
      margin: 10px 0;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
      box-shadow: 0 0 10px rgba(77, 0, 153, 0.5);
      border: 2px solid #3a0075;
    }

    .stock-warning {
      color: #ff6b6b;
      font-weight: bold;
      font-size: 16px;
      margin: 10px 0;
      padding: 5px 10px;
      background: rgba(255, 107, 107, 0.1);
      border-radius: 5px;
      border: 1px solid rgba(255, 107, 107, 0.3);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { opacity: 1; }
      50% { opacity: 0.6; }
      100% { opacity: 1; }
    }

    .rating-container {
      margin: 15px 0;
      padding: 10px;
      background: rgba(0, 0, 0, 0.3);
      border-radius: 8px;
    }

    .stars {
      display: flex;
      justify-content: center;
      gap: 2px;
      margin-bottom: 5px;
    }

    .star {
      color: #ffd700;
      font-size: 20px;
      text-shadow: 0 0 5px rgba(255, 215, 0, 0.5);
    }

    .rating-info {
      color: #aaa;
      font-size: 14px;
      text-align: center;
    }

    .drop-info {
      margin: 15px 0;
      padding: 10px;
      background: rgba(0, 0, 0, 0.3);
      border-radius: 8px;
    }

    .drop-label {
      color: #9932CC;
      font-size: 14px;
      margin-bottom: 5px;
    }

    .drop-bar {
      height: 8px;
      background: rgba(153, 50, 204, 0.2);
      border-radius: 4px;
      overflow: hidden;
      margin: 5px 0;
    }

    .drop-fill {
      height: 100%;
      background: linear-gradient(90deg, #9932CC, #4d0099);
      border-radius: 4px;
      box-shadow: 0 0 10px rgba(153, 50, 204, 0.5);
      width: 0.01%;
    }

    .drop-text {
      color: #9932CC;
      font-size: 12px;
      text-align: right;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 1200px) {
      .content {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .sheckle-lore,
      .recommended-items {
        max-width: 600px;
        margin: 0 auto;
        width: 100%;
      }

      .you-might-like {
        margin-top: 15px;
      }
    }

    @media (max-width: 768px) {
      .nav-buttons {
        flex-wrap: wrap;
        gap: 5px;
        padding: 10px;
      }

      .nav-button {
        padding: 8px 20px;
        font-size: 18px;
        flex: 1;
        min-width: 120px;
        text-align: center;
      }

      .content {
        margin-top: 140px;
        padding: 10px;
      }

      .sheckle-card {
        width: 100%;
        max-width: 320px;
        margin: 0 auto;
      }

      .sheckle-image {
        width: 160px;
        height: 160px;
      }

      .carousel {
        padding: 0 30px;
      }

      .carousel-items {
        gap: 10px;
      }

      .carousel-item {
        flex: 0 0 160px;
      }

      .carousel-btn {
        width: 30px;
        height: 30px;
        font-size: 20px;
      }
    }

    @media (max-width: 480px) {
      html {
        -webkit-text-size-adjust: 100%;
      }

      body {
        overflow-x: hidden;
      }

      .content {
        margin-top: 160px;
      }

      .sheckle-lore h2,
      .recommended-items h2,
      .you-might-like h2 {
        font-size: 20px;
      }

      .sheckle-card {
        padding: 15px;
      }

      .sheckle-name {
        font-size: 20px;
      }

      .sheckle-price {
        font-size: 24px;
      }

      .buy-now-btn {
        width: 100%;
        padding: 10px 20px;
        font-size: 18px;
      }

      .rec-item {
        padding: 8px;
      }

      .rec-item img {
        width: 40px;
        height: 40px;
      }

      .carousel-item {
        flex: 0 0 140px;
        padding: 10px;
      }

      .carousel-item img {
        width: 80px;
        height: 80px;
      }
    }

    /* Touch device optimizations */
    @media (hover: none) {
      .buy-now-btn:hover {
        transform: none;
      }

      .carousel-item:hover {
        transform: none;
      }

      .rec-item:hover {
        transform: none;
      }
    }

    /* Prevent horizontal scroll */
    html, body {
      max-width: 100%;
      overflow-x: hidden;
    }
  </style>
</head>
<body>
  <div class="nav-buttons">
    <a href="shop.php" class="nav-button home">Home</a>
    <a href="page.php" class="nav-button sheckles">Sheckles</a>
    <a href="garden.php" class="nav-button garden">Garden</a>
    <div class="nav-button sell">Sell</div>
  </div>

  <div class="content">
    <!-- Left Panel: Lore & Description -->
    <div class="sheckle-lore">
      <h2>Creature Lore</h2>
      <p>The Bone Blossom is a mystical and rare creature, known for its ethereal appearance and immense magical power. Its transcendent nature makes it one of the most sought-after beings in the magical realm.</p>
      <div class="sheckle-stats">
        <div class="stat-row">
          <span>Rarity</span>
          <span>Transcendent</span>
        </div>
        <div class="stat-row">
          <span>Habitat</span>
          <span>Ancient Ruins</span>
        </div>
        <div class="stat-row">
          <span>Value</span>
          <span>1.8 Quadrillion</span>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="sheckle-main">
      <div class="sheckle-card">
        <img src="images/bb.png" alt="Bone Blossom" class="sheckle-image">
        <div class="sheckle-name">Bone Blossom</div>
        <div class="rarity-badge">Transcendent</div>
        <div class="sheckle-value">Value: 1.8 Quadrillion</div>
        <div class="sheckle-price">
          <div class="price-icon">₱</div>
          <span class="original-price">15</span>
          <span class="sale-price">10</span>
        </div>
        <div class="stock-warning">Only 30 left in stock!</div>
        <button class="buy-now-btn">Buy Now</button>
        
        <div class="rating-container">
          <div class="stars">
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
          </div>
          <div class="rating-info">4.9/5 (328 ratings)</div>
        </div>

        <div class="drop-info">
          <div class="drop-label">Drop Rate:</div>
          <div class="drop-bar">
            <div class="drop-fill"></div>
          </div>
          <div class="drop-text">0.01% from Mystical Spinner</div>
        </div>
      </div>
    </div>

    <!-- Right Panel: Recommended Items -->
    <div class="recommended-items">
      <h2>You Might Also Like</h2>
      <div class="rec-item">
        <img src="images/trexx.png" alt="T-Rex">
        <div class="rec-info">
          <div class="rec-name">T-Rex</div>
          <div class="rec-price">5000 coins</div>
        </div>
      </div>
      <div class="rec-item">
        <img src="images/spinoo.png" alt="Spino">
        <div class="rec-info">
          <div class="rec-name">Spino</div>
          <div class="rec-price">2500 coins</div>
        </div>
      </div>
      <div class="rec-item">
        <img src="images/raptor.png" alt="Raptor">
        <div class="rec-info">
          <div class="rec-name">Raptor</div>
          <div class="rec-price">3000 coins</div>
        </div>
      </div>
    </div>

    <!-- Bottom Carousel -->
    <div class="you-might-like">
      <h2>More Magical Creatures</h2>
      <div class="carousel">
        <button class="carousel-btn prev">‹</button>
        <div class="carousel-items">
          <div class="carousel-item">
            <img src="images/owl.png" alt="Mystic Owl">
            <div class="item-name">Mystic Owl</div>
            <div class="item-price">1500 coins</div>
          </div>
          <div class="carousel-item">
            <img src="images/ferret.png" alt="Ferret">
            <div class="item-name">Ferret</div>
            <div class="item-price">2000 coins</div>
          </div>
          <div class="carousel-item">
            <img src="images/cat.png" alt="Cat">
            <div class="item-name">Cat</div>
            <div class="item-price">1000 coins</div>
          </div>
          <div class="carousel-item">
            <img src="images/rabbit.png" alt="Rabbit">
            <div class="item-name">Rabbit</div>
            <div class="item-price">800 coins</div>
          </div>
          <div class="carousel-item">
            <img src="images/toucan.png" alt="Toucan">
            <div class="item-name">Toucan</div>
            <div class="item-price">2000 coins</div>
          </div>
          <div class="carousel-item">
            <img src="images/mimic.png" alt="Mimic">
            <div class="item-name">Mimic</div>
            <div class="item-price">4000 coins</div>
          </div>
        </div>
        <button class="carousel-btn next">›</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const carousel = document.querySelector('.carousel-items');
      const prevBtn = document.querySelector('.carousel-btn.prev');
      const nextBtn = document.querySelector('.carousel-btn.next');
      const itemWidth = 220; // width + gap

      prevBtn.addEventListener('click', () => {
        carousel.scrollLeft -= itemWidth;
      });

      nextBtn.addEventListener('click', () => {
        carousel.scrollLeft += itemWidth;
      });
    });
  </script>
</body>
</html>
