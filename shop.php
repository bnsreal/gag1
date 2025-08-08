<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Real Shop</title>
  <style>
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
      padding: 12px 30px;
      font-size: 24px;
      font-weight: bold;
      font-family: 'Arial Black', sans-serif;
      text-transform: uppercase;
      border: 3px solid #2a1810;
      border-radius: 12px;
      cursor: pointer;
      text-shadow: 2px 2px 0 rgba(0,0,0,0.5);
      box-shadow: 0 6px 0 #2a1810,
                 0 8px 10px rgba(0,0,0,0.4);
      transition: all 0.2s ease;
      position: relative;
      top: 0;
      text-decoration: none;
      display: inline-block;
      backdrop-filter: brightness(1.1);
    }

    .nav-button:hover {
      transform: translateY(-2px);
      filter: brightness(1.1);
      box-shadow: 0 8px 0 #2a1810,
                 0 12px 15px rgba(0,0,0,0.3);
    }

    .nav-button:active {
      transform: translateY(4px);
      box-shadow: 0 2px 0 #2a1810,
                 0 4px 8px rgba(0,0,0,0.4);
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

    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      overflow: hidden;
      background: 
        repeating-conic-gradient(
          #4a2410 0% 25%,
          #3d1d0c 25% 50%
        ) 50% / 60px 60px;
    }

    .page-content {
      padding: 20px;
      display: flex;
      width: 100%;
      box-sizing: border-box;
      margin-top: 70px;
      gap: 20px;
      min-height: calc(100vh - 70px);
      overflow-x: hidden;
      background: rgba(0, 0, 0, 0.8);
    }

    .shop-container {
      display: grid;
      grid-template-columns: auto 1fr;
      gap: 20px;
      width: 100%;
    }

    .container {
      flex: 1;
      background: rgba(120, 68, 33, 0.95);
      background-image: 
        linear-gradient(45deg, rgba(102, 51, 17, 0.8) 25%, transparent 25%),
        linear-gradient(-45deg, rgba(102, 51, 17, 0.8) 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, rgba(102, 51, 17, 0.8) 75%),
        linear-gradient(-45deg, transparent 75%, rgba(102, 51, 17, 0.8) 75%);
      background-size: 40px 40px;
      background-position: 0 0, 0 20px, 20px -20px, -20px 0px;
      border: 2px solid #623018;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
      position: relative;
      display: flex;
      flex-direction: column;
      overflow-y: auto;
      height: calc(100vh - 110px);
    }

    .items-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, 120px);
      gap: 25px;
      width: 100%;
      height: calc(82vh - 2vh);
      overflow-y: auto;
      padding: 20px;
      justify-content: start;
      align-content: start;
    }

    .items-grid::-webkit-scrollbar {
      width: 8px;
    }

    .items-grid::-webkit-scrollbar-track {
      background: rgba(0,0,0,0.1);
      border-radius: 4px;
    }

    .items-grid::-webkit-scrollbar-thumb {
      background: #67b93e;
      border-radius: 4px;
    }

    .shop-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 6px 10px;
      margin-bottom: 8px;
      font-size: 32px;
      font-weight: bold;
      color: white;
      text-shadow: 2px 2px 0 #000;
      font-family: 'Comic Sans MS', cursive, sans-serif;
      letter-spacing: 1px;
      position: sticky;
      top: 0;
      background: rgba(74, 36, 16, 0.95);
      z-index: 10;
    }
    
    .shop-title {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .gcash-logo {
      width: 32px;
      height: 32px;
      object-fit: contain;
    }

    .avatar {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 3px solid #ffd700;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
      margin-right: 10px;
      object-fit: cover;
      transition: all 0.3s ease;
      cursor: pointer;
      animation: pulse 2s infinite;
    }

    .avatar:hover {
      transform: scale(1.1);
      border-color: #fff;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
    }

    @keyframes pulse {
      0% {
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
      }
      50% {
        box-shadow: 0 0 25px rgba(255, 215, 0, 0.8);
      }
      100% {
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
      }
    }

    .rewards-carousel {
      width: 400px;
      height: 50px;
      overflow: hidden;
      margin: 10px auto;
      position: relative;
      border-radius: 8px;
      background: linear-gradient(45deg, #ffd700, #ffcc00);
      border: 2px solid #cc8800;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
    }

    .rewards-slide {
      position: absolute;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      font-weight: bold;
      color: #000;
      text-shadow: 1px 1px 0 #fff;
      animation: slideAnimation 12s infinite;
    }

    @keyframes slideAnimation {
      0%, 20% {
        opacity: 0;
        transform: translateY(100%);
      }
      25%, 45% {
        opacity: 1;
        transform: translateY(0);
      }
      50% {
        opacity: 0;
        transform: translateY(-100%);
      }
      100% {
        opacity: 0;
        transform: translateY(-100%);
      }
    }

    @keyframes flyAcross {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(450px); }
    }

    .rewards-slide.active {
      transform: translateY(0);
    }

    .rewards-slide:not(.active) {
      transform: translateY(100%);
    }

    .rewards-carousel::after {
      content: '↓';
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #ffffff;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
      animation: bounce 1s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(-50%); }
      50% { transform: translateY(-30%); }
    }

    .item-card {
      background-color: rgba(0, 0, 0, 0.7);
      border: 2px solid #3d1d0c;
      padding: 8px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: white;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
      position: relative;
      transition: all 0.3s ease;
      cursor: pointer;
      width: 120px;
      height: 120px;
      text-align: center;
      overflow: hidden;
    }

    /* Rarity-based backgrounds */
    .item-card[data-rarity="prismatic"] {
      background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(255,0,102,0.1));
    }
    .item-card[data-rarity="prismatic"]::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background-image: 
        radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px),
        radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
      background-size: 16px 16px;
      background-position: 0 0, 8px 8px;
      animation: sparkle 4s linear infinite;
      pointer-events: none;
    }

    .item-card[data-rarity="mythical"] {
      background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(153,50,204,0.1));
    }
    .item-card[data-rarity="mythical"]::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: 
        repeating-linear-gradient(45deg, 
          transparent 0, 
          transparent 2px, 
          rgba(153,50,204,0.1) 2px, 
          rgba(153,50,204,0.1) 4px
        );
      animation: runesGlow 3s ease-in-out infinite;
      pointer-events: none;
    }

    .item-card[data-rarity="divine"] {
      background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(255,102,0,0.1));
    }
    .item-card[data-rarity="divine"]::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 50% 50%, 
        rgba(255,102,0,0.2) 0%, 
        transparent 60%
      );
      animation: divineLight 4s ease-in-out infinite;
      pointer-events: none;
    }

    .item-card[data-rarity="rare"] {
      background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(0,102,255,0.1));
    }
    .item-card[data-rarity="rare"]::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: linear-gradient(
        135deg,
        transparent 0%,
        rgba(0,102,255,0.1) 50%,
        transparent 100%
      );
      animation: shimmer 2s infinite;
      pointer-events: none;
    }

    .item-card[data-rarity="legendary"] {
      background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(255,255,0,0.1));
    }
    .item-card[data-rarity="legendary"]::before {
      content: '';
      position: absolute;
      inset: 0;
      background: 
        radial-gradient(circle at 30% 30%, rgba(255,255,0,0.2) 0%, transparent 50%),
        radial-gradient(circle at 70% 70%, rgba(255,215,0,0.2) 0%, transparent 50%);
      animation: legendaryGlow 5s ease-in-out infinite;
      pointer-events: none;
    }

    @keyframes sparkle {
      0% { transform: translateY(0) rotate(0deg); opacity: 0.5; }
      100% { transform: translateY(-50%) rotate(180deg); opacity: 0.8; }
    }

    @keyframes runesGlow {
      0%, 100% { opacity: 0.3; }
      50% { opacity: 0.6; }
    }

    @keyframes divineLight {
      0%, 100% { transform: scale(1); opacity: 0.3; }
      50% { transform: scale(1.2); opacity: 0.6; }
    }

    @keyframes shimmer {
      0% { transform: translateX(-100%) rotate(-45deg); }
      100% { transform: translateX(100%) rotate(-45deg); }
    }

    @keyframes legendaryGlow {
      0%, 100% { opacity: 0.3; transform: scale(1); }
      50% { opacity: 0.6; transform: scale(1.1); }
    }

    .item-card:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      border-color: #8B4513;
    }

    .special-item {
      grid-column: 1 / -1;
      width: 100%;
      max-width: 800px;
      margin: 10px auto;
      padding: 15px;
    }

    .special-item .item-img {
      width: 160px;
      height: 160px;
      transform: perspective(1000px) rotateX(15deg);
    }

    .special-item .item-name {
      font-size: 24px;
    }

    .item-left {
      display: flex;
      align-items: center;
      gap: 10px;
      flex: 1;
      min-width: 0;
    }

    .item-img {
      width: 70px;
      height: 70px;
      flex-shrink: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      background: transparent;
      overflow: hidden;
      margin-bottom: 5px;
      margin-top: 15px;
    }
    
    .item-img img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      transform: scale(1.2);
      animation: floatItem 3s ease-in-out infinite;
      filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));
    }

    @keyframes floatItem {
      0%, 100% {
        transform: scale(1.2) translateY(0) rotate(0deg);
      }
      50% {
        transform: scale(1.2) translateY(-5px) rotate(2deg);
      }
    }

    .item-details {
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex-grow: 1;
      min-width: 0;
    }

    .item-left {
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex-grow: 1;
    }

    .item-name {
      font-size: 11px;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
      font-family: 'Arial Black', sans-serif;
      line-height: 1.2;
      word-wrap: break-word;
      position: absolute;
      bottom: 5px;
      left: 5px;
      right: 5px;
      text-align: center;
    }

    .stock {
      display: none;
    }

    .stock.red {
      color: #ff0000;
      font-weight: bold;
    }

    .price {
      font-size: 13px;
      color: #ffd700;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
      font-family: 'Arial Black', sans-serif;
      position: absolute;
      bottom: 25px;
      left: 0;
      right: 0;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
    }

    .price::before {
      content: '⭐';
      font-size: 14px;
      display: inline-block;
      filter: brightness(1);
      animation: twinkle 1.5s infinite;
      text-shadow: 0 0 5px #ffd700;
    }
    
    .prismatic .price::before {
      filter: drop-shadow(0 0 2px #ff0066);
    }
    
    .divine .price::before {
      filter: drop-shadow(0 0 2px #ff6600);
    }
    
    .mythical .price::before {
      filter: drop-shadow(0 0 2px #9932CC);
    }
    
    .rare .price::before {
      filter: drop-shadow(0 0 2px #0066ff);
    }
    
    .legendary .price::before {
      filter: drop-shadow(0 0 2px #ffff00);
    }

    @keyframes twinkle {
      0%, 100% { 
        transform: scale(1) rotate(0deg); 
        filter: brightness(1);
        text-shadow: 0 0 5px #ffd700;
      }
      25% { 
        transform: scale(1.2) rotate(20deg);
        filter: brightness(1.5);
        text-shadow: 0 0 15px #ffd700, 0 0 30px #ffd700;
      }
      50% { 
        transform: scale(0.9) rotate(-10deg);
        filter: brightness(0.8);
        text-shadow: 0 0 2px #ffd700;
      }
      75% { 
        transform: scale(1.1) rotate(5deg);
        filter: brightness(1.3);
        text-shadow: 0 0 20px #ffd700, 0 0 40px #ffd700;
      }
    }

    .rarity {
      padding: 3px 8px;
      font-weight: bold;
      font-size: 10px;
      text-shadow: 1px 1px 0 #000;
      border-radius: 4px;
      position: absolute;
      top: 5px;
      right: 5px;
      background-size: 200% auto;
      animation: shimmerRarity 2s linear infinite;
      box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    @keyframes shimmerRarity {
      to {
        background-position: 200% center;
      }
    }

    .transcendent {
      background-image: linear-gradient(45deg, #4d0099, #6600cc, #4d0099);
      color: white;
      border: 2px solid #3a0075;
      box-shadow: 0 0 10px rgba(77, 0, 153, 0.5);
    }

    .divine {
      background-image: linear-gradient(45deg, #ff6600, #ff8533, #ff6600);
      color: white;
      border: 2px solid #cc5200;
      box-shadow: 0 0 10px rgba(255, 102, 0, 0.5);
    }

    .prismatic {
      background-image: linear-gradient(45deg, #ff0066, #ff3385, #ff0066);
      color: white;
      border: 2px solid #cc0052;
      box-shadow: 0 0 10px rgba(255, 0, 102, 0.5);
    }

    .rare {
      background-image: linear-gradient(45deg, #0066ff, #3385ff, #0066ff);
      color: white;
      border: 2px solid #003399;
      box-shadow: 0 0 10px rgba(0, 102, 255, 0.5);
    }

    .legendary {
      background-image: linear-gradient(45deg, #ffff00, #ffff66, #ffff00);
      color: black;
      border: 2px solid #999900;
      box-shadow: 0 0 10px rgba(255, 255, 0, 0.5);
      text-shadow: 0 0 2px rgba(255, 255, 255, 0.5);
    }

    .mythical {
      background-image: linear-gradient(45deg, #9932CC, #b366d9, #9932CC);
      color: white;
      border: 2px solid #800080;
      box-shadow: 0 0 10px rgba(153, 50, 204, 0.5);
    }

    .close-button {
      width: 26px;
      height: 26px;
      background-color: #ff0000;
      color: white;
      border: 2px solid #cc0000;
      border-radius: 4px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      text-shadow: 1px 1px 0 #000;
      font-family: Arial, sans-serif;
    }

    .filter-buttons {
      display: flex;
      flex-direction: column;
      gap: 8px;
      padding: 12px;
      background: rgba(0, 0, 0, 0.2);
      border-radius: 8px;
      margin-bottom: 10px;
      width: 180px;
    }

    .feature-divider {
      height: 2px;
      background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.5), transparent);
      margin: 12px 0;
    }

    .limited-time-deal {
      background: linear-gradient(45deg, #000000, #2e1f00);
      border: 2px solid #ffd700;
      border-radius: 8px;
      padding: 10px;
      margin-top: 8px;
      position: relative;
      overflow: hidden;
      width: 100%;
      box-sizing: border-box;
      animation: dealGlow 2s infinite;
    }

    @keyframes dealGlow {
      0% {
        box-shadow: 0 0 10px #ffd700, 0 0 20px #ffd700, inset 0 0 5px #ffd700;
        border-color: #ffd700;
      }
      50% {
        box-shadow: 0 0 20px #ff8c00, 0 0 40px #ff8c00, inset 0 0 10px #ff8c00;
        border-color: #ff8c00;
      }
      100% {
        box-shadow: 0 0 10px #ffd700, 0 0 20px #ffd700, inset 0 0 5px #ffd700;
        border-color: #ffd700;
      }
    }

    .daily-text {
      color: #ffd700;
      font-size: 16px;
      font-weight: bold;
      text-shadow: 0 0 10px #ffd700;
      text-align: center;
      margin-bottom: 5px;
      animation: textGlow 2s infinite;
    }

    @keyframes textGlow {
      0% { text-shadow: 0 0 10px #ffd700, 0 0 20px #ffd700; }
      50% { text-shadow: 0 0 20px #ff8c00, 0 0 40px #ff8c00; }
      100% { text-shadow: 0 0 10px #ffd700, 0 0 20px #ffd700; }
    }

    .countdown {
      font-size: 24px;
      color: #ff0000;
      font-weight: bold;
      text-shadow: 0 0 10px #ff0000;
      text-align: center;
      margin: 5px 0;
      animation: numberGlow 1s infinite;
    }

    @keyframes numberGlow {
      0% { text-shadow: 0 0 10px #ff0000, 0 0 20px #ff0000; }
      50% { text-shadow: 0 0 20px #ff0000, 0 0 40px #ff0000; }
      100% { text-shadow: 0 0 10px #ff0000, 0 0 20px #ff0000; }
    }

    .featured-pet {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .featured-img {
      width: 60px;
      height: 60px;
      object-fit: contain;
      margin: 6px 0;
      animation: float 2s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-3px); }
    }

    .featured-name {
      color: #ffd700;
      font-size: 14px;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
      text-align: center;
      margin: 4px 0;
    }

    .featured-price {
      margin: 8px 0;
      display: flex;
      gap: 10px;
      justify-content: center;
      align-items: center;
    }

    .original-price {
      color: #999;
      text-decoration: line-through;
      font-size: 16px;
      position: relative;
    }

    .sale-price {
      color: #00ff00;
      font-size: 20px;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
    }

    .featured-discount {
      color: #ff0000;
      font-size: 18px;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
      animation: pulse 1s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    .limited-badge {
      position: absolute;
      top: 5px;
      left: 5px;
      background: linear-gradient(45deg, #ff0000, #ff4400);
      color: white;
      padding: 3px 8px;
      border-radius: 3px;
      font-size: 12px;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
      border: 1px solid #ff6666;
      animation: badgeGlow 1.5s infinite;
    }

    @keyframes badgeGlow {
      0% {
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        transform: scale(1);
      }
      50% {
        box-shadow: 0 0 20px rgba(255, 0, 0, 0.8);
        transform: scale(1.05);
      }
      100% {
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        transform: scale(1);
      }
    }

    .rarity-spinner {
      background: linear-gradient(45deg, #1a0033, #4d0099);
      border: 3px solid #9932cc;
      border-radius: 8px;
      padding: 15px;
      text-align: center;
      margin-top: 12px;
      width: 100%;
      box-sizing: border-box;
      box-shadow: 0 0 15px rgba(153, 50, 204, 0.5);
      animation: spinnerGlow 2s infinite;
    }

    @keyframes spinnerGlow {
      0% { box-shadow: 0 0 15px rgba(153, 50, 204, 0.5); }
      50% { box-shadow: 0 0 25px rgba(153, 50, 204, 0.8); }
      100% { box-shadow: 0 0 15px rgba(153, 50, 204, 0.5); }
    }

    .spinner-header {
      color: #9932cc;
      font-size: 14px;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
      margin-bottom: 6px;
    }

    .spin-button {
      background: #9932cc;
      color: white;
      border: 2px solid #7b2599;
      padding: 5px 25px;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.2s ease;
      font-size: 14px;
    }

    .spin-button:hover {
      background: #8b2be2;
      transform: translateY(-1px);
    }

    .spin-result {
      margin-top: 6px;
      font-size: 14px;
      font-weight: bold;
      min-height: 20px;
      color: #9932cc;
      text-shadow: 1px 1px 0 #000;
    }

    .countdown {
      font-size: 24px;
      color: #ff0000;
      font-weight: bold;
      text-shadow: 1px 1px 0 #000;
      text-align: center;
      margin: 4px 0;
      font-family: 'Arial', sans-serif;
    }

    .filter-btn {
      padding: 8px 15px;
      font-size: 14px;
      font-weight: bold;
      border: 2px solid rgba(0, 0, 0, 0.5);
      border-radius: 4px;
      cursor: pointer;
      color: white;
      text-shadow: 1px 1px 0 #000;
      transition: all 0.2s ease;
      font-family: 'Arial', sans-serif;
      width: 100%;
      text-align: center;
    }

    .filter-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .filter-btn.active {
      background: #67b93e;
      border-color: #4a8c2b;
      box-shadow: 0 0 10px rgba(103, 185, 62, 0.5);
    }

    .filter-btn[data-rarity="transcendent"] { background: #4d0099; }
    .filter-btn[data-rarity="divine"] { background: #ff6600; }
    .filter-btn[data-rarity="prismatic"] { background: #ff0066; }
    .filter-btn[data-rarity="rare"] { background: #0066ff; }
    .filter-btn[data-rarity="legendary"] { background: #ffff00; color: black; text-shadow: none; }
    .filter-btn[data-rarity="mythical"] { background: #9932CC; }

    .item-card {
      display: flex;
      opacity: 1;
      transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .item-card.hidden {
      display: none;
      opacity: 0;
      transform: scale(0.8);
    }

    .sold-tag {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(20deg);
      background-color: #ff0000;
      color: white;
      padding: 4px 12px;
      font-weight: bold;
      font-size: 16px;
      text-shadow: 1px 1px 0 #000;
      border: 2px solid #cc0000;
      box-shadow: 0 0 0 2px #ff0000;
      border-radius: 4px;
      z-index: 1;
    }

    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.9);
      z-index: 2000;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(5px);
    }

    .modal.show {
      display: flex;
    }

    @keyframes modalGrow {
      0% {
        transform: scale(0.7) rotate(-5deg);
        opacity: 0;
      }
      50% {
        transform: scale(1.05) rotate(2deg);
      }
      100% {
        transform: scale(1) rotate(0);
        opacity: 1;
      }
    }

    /* Spinner Result Modal Styles */
    .spinner-result-content {
      background: radial-gradient(circle at center, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0.8) 100%);
      border: 4px solid;
      border-image: linear-gradient(45deg, #4d0099, #9932cc, #ff0066, #ff6600) 1;
      animation: borderGlow 2s infinite linear;
    }

    @keyframes borderGlow {
      0% { box-shadow: 0 0 20px #4d0099; }
      25% { box-shadow: 0 0 20px #9932cc; }
      50% { box-shadow: 0 0 20px #ff0066; }
      75% { box-shadow: 0 0 20px #ff6600; }
      100% { box-shadow: 0 0 20px #4d0099; }
    }

    .spinner-result-header {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 20px;
      text-transform: uppercase;
      background: linear-gradient(45deg, #4d0099, #9932cc, #ff0066, #ff6600);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: headerGlow 2s infinite;
    }

    .spinner-result-animation {
      position: relative;
      width: 200px;
      height: 200px;
      margin: 0 auto;
    }

    .spinner-result-img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      animation: petReveal 0.5s ease-out;
    }

    @keyframes petReveal {
      0% {
        transform: scale(0) rotate(-180deg);
        opacity: 0;
      }
      60% {
        transform: scale(1.2) rotate(10deg);
      }
      80% {
        transform: scale(0.9) rotate(-5deg);
      }
      100% {
        transform: scale(1) rotate(0);
        opacity: 1;
      }
    }

    .spinner-result-name {
      font-size: 24px;
      font-weight: bold;
      margin-top: 20px;
      text-shadow: 0 0 10px currentColor;
    }

    .modal-content {
      background: rgba(0, 0, 0, 0.95);
      padding: 15px;
      border-radius: 10px;
      border: 2px solid #3d1d0c;
      text-align: center;
      position: relative;
      width: 200px;
      max-width: 200px;
      max-height: 250px;
      opacity: 0;
      transition: opacity 0.5s ease;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .modal.show .modal-content {
      opacity: 1;
    }

    .modal-img {
      width: 80px; /* reduced from default size */
      height: 80px; /* reduced from default size */
      object-fit: contain;
      margin: 0 auto;
      display: block;
      border-radius: 0;
      background: rgba(0, 0, 0, 0.2);
      animation: floatAnimation 3s ease-in-out infinite;
      transition: all 0.3s ease;
    }

    .modal-img img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .modal-name {
      font-size: 24px;
      color: white;
      margin-bottom: 10px;
      text-shadow: 2px 2px 0 #000;
    }

    .modal-price {
      font-size: 24px;
      color: #ffd700;
      margin: 15px 0;
      text-shadow: 2px 2px 0 #000;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .modal-price::before {
      content: '🪙';
      font-size: 28px;
      animation: coinSpin 2s infinite;
      display: inline-block;
    }

    .modal-stock {
      font-size: 16px;
      color: #aaa;
      margin-bottom: 15px;
    }

    .modal-close {
      position: absolute;
      top: -15px;
      right: -15px;
      width: 30px;
      height: 30px;
      background: #ff3b3b;
      color: white;
      border: none;
      border-radius: 50%;
      cursor: pointer;
      font-size: 20px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
      border: 2px solid #fff;
      transition: all 0.2s ease;
    }

    .modal-close:hover {
      background: #ff1a1a;
      transform: scale(1.1);
    }

    /* Main Layout Styles */
    .filter-buttons {
      display: flex;
      flex-direction: column;
      gap: 8px;
      padding: 12px;
      background: rgba(0, 0, 0, 0.4);
      border-radius: 8px;
      width: 200px;
      height: fit-content;
      position: sticky;
      top: 70px;
    }

    .items-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 20px;
      width: 100%;
      padding: 15px;
      justify-content: center;
      align-content: start;
    }

    .rewards-carousel {
      position: relative;
      width: 300px;
      height: 40px;
      margin: 0;
      overflow: hidden;
    }

    .shop-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 15px;
      margin-bottom: 15px;
      background: rgba(74, 36, 16, 0.95);
      border-radius: 8px;
    }

    /* Responsive design */
    /* Tablets and small laptops */
    @media screen and (max-width: 1024px) {
      .page-content {
        flex-direction: column;
        gap: 15px;
      }

      .filter-buttons {
        width: 100%;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
      }

      .filter-btn {
        width: auto;
        min-width: 120px;
      }

      .limited-time-deal,
      .rarity-spinner {
        width: 300px;
        margin: 10px auto;
      }

      .items-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        padding: 15px;
      }

      .rewards-carousel {
        width: 300px;
      }
    }

    /* Tablets */
    @media screen and (max-width: 768px) {
      .nav-buttons {
        gap: 10px;
        padding: 10px;
      }

      .nav-button {
        padding: 8px 15px;
        font-size: 16px;
      }

      .shop-header {
        font-size: 20px;
        padding: 10px;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
      }

      .avatar {
        width: 40px;
        height: 40px;
      }

      .gcash-logo {
        width: 24px;
        height: 24px;
      }

      .items-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 12px;
      }

      .item-card {
        width: 100%;
        height: auto;
        aspect-ratio: 1;
      }

      .item-img {
        width: 80px;
        height: 80px;
        margin-top: 10px;
      }

      .item-name {
        font-size: 12px;
      }

      .price {
        font-size: 14px;
      }

      .rarity {
        font-size: 10px;
        padding: 2px 6px;
      }

      /* Modal adjustments for tablets */
      .modal-content {
        width: 90%;
        padding: 15px;
      }

      .modal-img {
        width: 300px;
        height: 300px;
      }
    }

    /* Mobile phones */
    @media screen and (max-width: 480px) {
      .page-content {
        padding: 10px;
        margin-top: 60px;
      }

      .nav-buttons {
        gap: 5px;
        padding: 5px;
      }

      .nav-button {
        padding: 5px 10px;
        font-size: 14px;
        border-width: 2px;
      }

      .shop-header {
        font-size: 18px;
        padding: 8px;
      }

      .rewards-carousel {
        width: 200px;
        height: 40px;
        font-size: 12px;
      }

      .items-grid {
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
        padding: 10px;
      }

      .item-card {
        padding: 5px;
      }

      .item-img {
        width: 60px;
        height: 60px;
        margin-top: 8px;
      }

      .item-name {
        font-size: 10px;
        bottom: 3px;
      }

      .price {
        font-size: 12px;
        bottom: 20px;
      }

      .price::before {
        font-size: 12px;
      }

      .rarity {
        font-size: 8px;
        padding: 2px 4px;
        top: 3px;
        right: 3px;
      }

      .filter-buttons {
        padding: 8px;
      }

      .filter-btn {
        padding: 6px 12px;
        font-size: 12px;
        min-width: 90px;
      }

      .limited-time-deal,
      .rarity-spinner {
        width: 100%;
        padding: 8px;
      }

      .featured-img {
        width: 50px;
        height: 50px;
      }

      .featured-name {
        font-size: 12px;
      }

      .featured-discount {
        font-size: 14px;
      }

      /* Modal adjustments for mobile */
      .modal-content {
        width: 95%;
        padding: 10px;
      }

      .modal-img {
        width: 250px;
        height: 250px;
      }

      .modal-name {
        font-size: 18px;
      }

      .modal-price {
        font-size: 16px;
      }

      .modal-close {
        width: 25px;
        height: 25px;
        font-size: 14px;
      }
    }

    /* Small mobile phones */
    @media screen and (max-width: 320px) {
      .items-grid {
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 8px;
      }

      .item-img {
        width: 50px;
        height: 50px;
      }

      .nav-button {
        padding: 4px 8px;
        font-size: 12px;
      }

      .rewards-carousel {
        width: 180px;
        height: 35px;
        font-size: 11px;
      }

      .modal-img {
        width: 200px;
        height: 200px;
      }
    }

    /* Enhanced Modal Styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.9);
      z-index: 2000;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(5px);
    }

    .modal.show {
      display: flex;
    }

    .modal-content {
      position: relative;
      padding: 20px;
      border-radius: 15px;
      animation: modalGrow 0.5s ease-out;
      background: linear-gradient(135deg, rgba(74, 36, 16, 0.9), rgba(103, 185, 62, 0.2));
      border: 3px solid #67b93e;
      box-shadow: 0 0 30px rgba(103, 185, 62, 0.3);
      max-width: 90vw;
      max-height: 90vh;
    }

    .modal-img {
      max-height: 85vh;
      max-width: 85vw;
      object-fit: contain;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
      transition: all 0.5s ease-out;
      transform: scale(0.7);
      opacity: 0;
    }

    .modal.show .modal-img {
      width: 150px;
      height: 150px;
    }

    .modal-name,
    .modal-price,
    .modal-stock {
      margin-top: 10px;
      color: white;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    @keyframes floatAnimation {
      0%, 100% { transform: translateY(0) scale(1); }
      50% { transform: translateY(-10px) scale(1.02); }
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
  <div class="page-content">
    <div class="shop-container">
      <div class="filter-buttons">
        <button class="filter-btn active" data-rarity="all">All</button>
        <button class="filter-btn" data-rarity="prismatic">Prismatic</button>
        <button class="filter-btn" data-rarity="rare">Rare</button>
        <button class="filter-btn" data-rarity="legendary">Legendary</button>
        <button class="filter-btn" data-rarity="mythical">Mythical</button>
        <button class="filter-btn" data-rarity="divine">Divine</button>
    <div class="feature-divider"></div>

    <!-- Limited Time Deal -->
    <div class="limited-time-deal">
      <div class="shine"></div>
      <div class="limited-badge">LIMITED TIME</div>
      <div class="deal-header">
        <span>⭐ Daily Deal ⭐</span>
      </div>
      <div class="countdown" id="dealCountdown">23:59:59</div>
      <div class="featured-pet">
        <img src="images/rkit.png" class="featured-img" alt="Featured Pet">
        <div class="featured-name">Kitsune</div>
        <div class="featured-price">
          <span class="original-price">₱900</span>
          <span class="sale-price">₱801</span>
        </div>
        <div class="featured-discount">11% OFF!</div>
      </div>
    </div>

    <!-- Rarity Spinner -->
    <div class="rarity-spinner">
      <div class="spinner-header">🎲 Rarity Spinner 🎲</div>
      <button class="spin-button" id="spinButton">Spin!</button>
      <div class="spin-result" id="spinResult">Try your luck!</div>
    </div>
  </div>
  
  <div class="container">
    <div class="shop-header">
      <div class="shop-title">
        <img src="images/rabbit.png" alt="Avatar" class="avatar">
        Ryl Shop
        <img src="images/gcash.png" alt="GCash" class="gcash-logo">
      </div>
      <div style="display: flex; gap: 8px; align-items: center;">
        <div class="rewards-carousel" id="rewardsCarousel">
          <div class="rewards-slide">REWARDS AVAILABLE!</div>
          <div class="rewards-slide">Order ₱1,500 = ₱100 OFF</div>
          <div class="rewards-slide">Order ₱3,000 = ₱200 OFF</div>
        </div>
        <div class="close-button">X</div>
      </div>
    </div>

    <div class="items-grid">
  <?php
$items = [
   [
    'name' => 'Corrupted Kitsune',
    'stock' => 20,
    'price' => '₱30',
    'rarity' => 'Prismatic',
    'rarity_class' => 'prismatic',
    'image' => 'images/ckit.png'
   ],
   [
    'name' => 'Dragonfly',
    'stock' => 1,
    'price' => '₱150',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/dff.png'
  ],
  [
    'name' => 'Butterfly',
    'stock' => 1,
    'price' => '₱300',
    'rarity' => 'Mythical',
    'rarity_class' => 'mythical',
    'image' => 'images/bf.png'
  ],
  [
    'name' => 'Mimic Octopus',
    'stock' => 1,
    'price' => '₱200',
    'rarity' => 'Mythical',
    'rarity_class' => 'mythical',
    'image' => 'images/mim.png'
  ],
  [
    'name' => 'T-rex',
    'stock' => 1,
    'price' => '₱100',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/trexx.png'
  ],
  [
    'name' => 'Dilophosaurus',
    'stock' => 10,
    'price' => '₱25',
    'rarity' => 'Mythical',
    'rarity_class' => 'mythical',
    'image' => 'images/dilo.png'
  ],
  [
    'name' => 'French Fry Ferret',
    'stock' => 2,
    'price' => '₱250',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/ferret.png'
  ],
  [
    'name' => 'Raccoon',
    'stock' => 1,
    'price' => '₱400',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/rac.png'
  ],
  [
    'name' => 'Chicken Zombie',
    'stock' => 1,
    'price' => '₱100',
    'rarity' => 'Mythical',
    'rarity_class' => 'mythical',
    'image' => 'images/ck.png'
  ],
   [
    'name' => 'Kitsune',
    'stock' => 1,
    'price' => '₱900',
    'rarity' => 'Prismatic',
    'rarity_class' => 'prismatic',
    'image' => 'images/rkit.png'
  ],
  [
    'name' => 'Disco Bee',
    'stock' => 1,
    'price' => '₱450',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/dbee.png'
  ],
  [
    'name' => 'Queen Bee',
    'stock' => 1,
    'price' => '₱100',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/qb.png'
  ],
  [
    'name' => 'Red Fox',
    'stock' => 1,
    'price' => '₱50',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/rf.png'
  ],
  [
    'name' => 'Spinosaurus',
    'stock' => 1,
    'price' => '₱100',
    'rarity' => 'Divine',
    'rarity_class' => 'divine',
    'image' => 'images/spinoo.png'
  ],
];

foreach ($items as $item): ?>
  <div class="item-card" data-rarity="<?= strtolower($item['rarity']) ?>">
    <?php if ($item['name'] === 'Huge<br>Capybara' || $item['name'] === 'Huge Blood Owl' || $item['name'] === 'Radiant Spinosaurus' || $item['name'] === 'Huge Raptor'): ?>
      <div class="sold-tag">SOLD</div>
    <?php endif; ?>
    <div class="item-left">
      <div class="item-img"><img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>"></div>
      <div class="item-details">
        <div class="item-name"><?= $item['name'] ?></div>
        <div class="stock <?= $item['stock'] == 0 ? 'red' : '' ?>">
          <?= $item['stock'] == 0 ? 'NO STOCK' : 'X' . $item['stock'] . ' Stock' ?>
        </div>
        <?php if ($item['stock'] > 0): ?>
          <div class="price">
            <?= $item['price'] ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="rarity <?= $item['rarity_class'] ?>">
      <?= $item['rarity'] ?>
    </div>
  </div>
<?php endforeach; ?>
</div>
    </div>
  </div>
  <!-- Item Modal -->
  <div class="modal" id="itemModal">
    <div class="modal-content">
      <button class="modal-close">&times;</button>
      <img class="modal-img" src="" alt="Pet View">
      <div class="modal-name"></div>
      <div class="modal-price"></div>
      <div class="modal-stock"></div>
    </div>
  </div>

  <!-- Spinner Result Modal -->
  <div class="modal" id="spinnerModal">
    <div class="modal-content spinner-result-content">
      <button class="modal-close">&times;</button>
      <div class="spinner-result-header"></div>
      <div class="spinner-result-animation">
        <img class="spinner-result-img" src="" alt="">
      </div>
      <div class="spinner-result-name"></div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Rewards Carousel
      const carousel = document.getElementById('rewardsCarousel');
      if (carousel) {
        const slides = carousel.querySelectorAll('.rewards-slide');
        
        // Set up the animation delays for each slide
        slides.forEach((slide, index) => {
          slide.style.animationDelay = `${index * 3}s`;
        });
      }

      const filterButtons = document.querySelectorAll('.filter-btn');
      const items = document.querySelectorAll('.item-card');
      const modal = document.getElementById('itemModal');
      const modalImg = modal.querySelector('.modal-img');
      const modalName = modal.querySelector('.modal-name');
      const modalPrice = modal.querySelector('.modal-price');
      const modalStock = modal.querySelector('.modal-stock');
      const modalClose = modal.querySelector('.modal-close');

      // Modal functions
      // Handle clicking on item cards
      items.forEach(item => {
        item.addEventListener('click', () => {
          const itemImg = item.querySelector('.item-img img');
          
          // Reset modal content
          modal.classList.remove('show');
          modalImg.style.transform = 'scale(0.7)';
          modalImg.style.opacity = '0';
          
          // Get content
          modalImg.src = itemImg.src;
          modalImg.onload = () => {
            const name = item.querySelector('.item-name').textContent;
            const price = item.querySelector('.price') ? item.querySelector('.price').textContent.trim() : '';
            const stock = item.querySelector('.stock') ? item.querySelector('.stock').textContent.trim() : '';
            
            modalName.textContent = name;
            modalPrice.textContent = price;
            modalStock.textContent = stock;
            
            // Show modal and animate image
            modal.classList.add('show');
            requestAnimationFrame(() => {
              modalImg.style.transform = 'scale(1)';
              modalImg.style.opacity = '1';
            });
          };
        });
      });

      // Handle closing modal
      modalClose.addEventListener('click', () => {
        modalImg.style.transform = 'scale(0.5)';
        modalImg.style.opacity = '0';
        setTimeout(() => {
          modal.classList.remove('show');
        }, 300);
      });

      // Close modal when clicking outside the image
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          modalImg.style.transform = 'scale(0.5)';
          modalImg.style.opacity = '0';
          setTimeout(() => {
            modal.classList.remove('show');
          }, 300);
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
          modal.classList.remove('show');
        }
      });

      // ===============================================
      // CORRECTED FILTERING LOGIC
      // ===============================================
      filterButtons.forEach(button => {
        button.addEventListener('click', () => {
          // Remove active class from all buttons
          filterButtons.forEach(btn => btn.classList.remove('active'));
          // Add active class to clicked button
          button.classList.add('active');

          const selectedRarity = button.getAttribute('data-rarity').toLowerCase();

          items.forEach(item => {
            const itemRarity = (item.getAttribute('data-rarity') || '').toLowerCase();
            
            // This simplified logic now works for ALL rarities, including 'all'
            if (selectedRarity === 'all' || itemRarity === selectedRarity) {
                // Show the item
                item.style.display = '';
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'scale(1)';
                }, 10);
            } else {
                // Hide the item
                item.style.opacity = '0';
                item.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    item.style.display = 'none';
                }, 300);
            }
          });
        });
      });

      // Countdown Timer
      function updateCountdown() {
        const countdownEl = document.getElementById('dealCountdown');
        if (!countdownEl) return;
        
        const now = new Date();
        const endOfDay = new Date(now);
        endOfDay.setHours(23, 59, 59, 999);
        
        const diff = endOfDay - now;
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        countdownEl.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
      }

      setInterval(updateCountdown, 1000);
      updateCountdown();

      // Rarity Spinner
      const spinButton = document.getElementById('spinButton');
      const spinResult = document.getElementById('spinResult');
      const spinnerModal = document.getElementById('spinnerModal');
      const spinnerModalClose = spinnerModal.querySelector('.modal-close');
      
      const rarities = [
        { name: 'rare', display: 'Rare', color: '#0066ff' },
        { name: 'legendary', display: 'Legendary', color: '#ffff00' },
        { name: 'mythical', display: 'Mythical', color: '#9932CC' },
        { name: 'divine', display: 'Divine', color: '#ff6600' },
        { name: 'prismatic', display: 'Prismatic', color: '#ff0066' }
      ];

      let isSpinning = false;
      const lastShownPets = new Map();

      // Close spinner modal
      spinnerModalClose.addEventListener('click', () => {
        spinnerModal.classList.remove('show');
      });

      spinnerModal.addEventListener('click', (e) => {
        if (e.target === spinnerModal) {
          spinnerModal.classList.remove('show');
        }
      });

      function getRandomPetByRarity(rarity) {
        const pets = Array.from(document.querySelectorAll('.item-card')).filter(pet => {
          return pet.getAttribute('data-rarity').toLowerCase() === rarity.toLowerCase();
        });
        
        if (pets.length === 0) return null;
        if (pets.length === 1) return pets[0];

        const lastShown = lastShownPets.get(rarity);
        
        const availablePets = lastShown ? 
          pets.filter(pet => pet.querySelector('.item-name').textContent !== lastShown) : 
          pets;

        const petsToChooseFrom = availablePets.length > 0 ? availablePets : pets;
        const selectedPet = petsToChooseFrom[Math.floor(Math.random() * petsToChooseFrom.length)];
        
        lastShownPets.set(rarity, selectedPet.querySelector('.item-name').textContent);
        
        return selectedPet;
      }

      if (spinButton) {
        spinButton.addEventListener('click', () => {
          if (isSpinning) return;
          isSpinning = true;
          spinButton.disabled = true;
          spinResult.style.opacity = '0.5';
          
          let spins = 0;
          const maxSpins = 20;
          const interval = setInterval(() => {
            const rarity = rarities[Math.floor(Math.random() * rarities.length)];
            spinResult.textContent = rarity.display;
            spinResult.style.color = rarity.color;
            spins++;
            
            if (spins >= maxSpins) {
              clearInterval(interval);
              
              const selectedPet = getRandomPetByRarity(rarity.name);
              
              if (selectedPet) {
                const petImg = selectedPet.querySelector('.item-img img').src;
                const petName = selectedPet.querySelector('.item-name').textContent;
                
                const resultHeader = spinnerModal.querySelector('.spinner-result-header');
                const resultImg = spinnerModal.querySelector('.spinner-result-img');
                const resultName = spinnerModal.querySelector('.spinner-result-name');
                
                resultHeader.textContent = `You got a ${rarity.display} Pet!`;
                resultHeader.style.color = rarity.color;
                resultImg.src = petImg;
                resultName.textContent = petName;
                resultName.style.color = rarity.color;
                
                spinnerModal.classList.add('show');
                
                resultImg.style.animation = 'none';
                resultImg.offsetHeight;
                resultImg.style.animation = 'petReveal 0.5s ease-out';
              }
              
              isSpinning = false;
              spinButton.disabled = false;
              spinResult.style.opacity = '1';
              spinResult.style.textShadow = '1px 1px 0 #000';
            }
          }, 100);
        });
      }
    });
  </script>
</body>
</html>