<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>My Garden</title>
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
      color: white;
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
    }

    .nav-button.garden {
      background: #8b4513;
    }

    .nav-button.sell {
      background: #e74c3c;
    }

    .nav-button.home {
      background: #9b59b6;
    }

    .garden-container {
      margin-top: 100px;
      padding: 20px;
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
    }

    .garden-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 20px;
    }

    .garden-item {
      position: relative;
      aspect-ratio: 1;
      overflow: hidden;
      border-radius: 15px;
      cursor: pointer;
    }

    .garden-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 15px;
      transition: transform 0.5s ease, filter 0.5s ease;
    }

    .garden-item:hover .garden-image {
      transform: scale(1.1);
      filter: brightness(1.2) drop-shadow(0 0 10px rgba(103, 185, 62, 0.5));
    }

    .garden-item::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at center, transparent 50%, rgba(103, 185, 62, 0.2) 100%);
      border-radius: 15px;
      opacity: 0;
      transition: opacity 0.3s ease;
      pointer-events: none;
    }

    .garden-item:hover::after {
      opacity: 1;
    }

    .garden-title {
      font-size: 36px;
      color: #ffffff;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      margin-bottom: 20px;
      background: linear-gradient(45deg, #67b93e, #4a8c2b);
      padding: 10px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    /* Add a pulsing glow effect to emphasize new growth */
    @keyframes gardenGlow {
      0% { box-shadow: 0 0 20px rgba(103, 185, 62, 0.5); }
      50% { box-shadow: 0 0 30px rgba(103, 185, 62, 0.8); }
      100% { box-shadow: 0 0 20px rgba(103, 185, 62, 0.5); }
    }

    .garden-frame {
      padding: 15px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      animation: gardenGlow 2s infinite;
      width: fit-content;
      margin: 0 auto;
      cursor: pointer;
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

    .modal-content {
      position: relative;
      padding: 20px;
      border-radius: 15px;
      animation: modalGrow 0.5s ease-out;
      background: linear-gradient(135deg, rgba(74, 36, 16, 0.9), rgba(103, 185, 62, 0.2));
      border: 3px solid #67b93e;
      box-shadow: 0 0 30px rgba(103, 185, 62, 0.3);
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

    .modal-img {
      max-height: 85vh;
      max-width: 85vw;
      object-fit: contain;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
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

    .modal-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 50px;
      height: 50px;
      background: rgba(103, 185, 62, 0.8);
      color: white;
      border: none;
      border-radius: 50%;
      cursor: pointer;
      font-size: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      z-index: 2;
      border: 2px solid white;
    }

    .modal-nav:hover {
      background: rgba(103, 185, 62, 1);
      transform: translateY(-50%) scale(1.1);
    }

    .modal-nav.prev {
      left: 20px;
    }

    .modal-nav.next {
      right: 20px;
    }

    .modal-counter {
      position: absolute;
      bottom: -30px;
      left: 50%;
      transform: translateX(-50%);
      color: white;
      font-size: 16px;
      background: rgba(103, 185, 62, 0.8);
      padding: 5px 15px;
      border-radius: 15px;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    @media (max-width: 768px) {
      .garden-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
        padding: 10px;
      }
      
      .modal-nav {
        width: 40px;
        height: 40px;
        font-size: 20px;
      }

      .garden-title {
        font-size: 24px;
        padding: 8px 20px;
      }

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

      .modal-content {
        padding: 10px;
      }

      .modal-close {
        width: 25px;
        height: 25px;
        font-size: 16px;
      }

      .modal-nav {
        width: 35px;
        height: 35px;
      }

      .modal-nav.prev {
        left: 10px;
      }

      .modal-nav.next {
        right: 10px;
      }

      .modal-counter {
        bottom: -25px;
        font-size: 14px;
        padding: 3px 10px;
      }
    }

    /* Additional mobile optimization */
    @media (max-width: 480px) {
      .garden-container {
        margin-top: 140px; /* Extra space for wrapped navigation */
      }

      .garden-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .garden-title {
        font-size: 20px;
        width: 90%;
        margin: 0 auto 15px;
        text-align: center;
      }

      /* Prevent text size adjustment */
      html {
        -webkit-text-size-adjust: 100%;
      }

      /* Improve touch targets */
      .garden-item {
        min-height: 120px;
      }

      /* Better modal handling on small screens */
      .modal-img {
        max-height: 80vh;
        max-width: 90vw;
      }
    }

    /* Prevent horizontal scroll on all screen sizes */
    html, body {
      overflow-x: hidden;
      width: 100%;
      position: relative;
    }
  </style>
</head>
<body>
  <div class="nav-buttons">
    <a href="shop.php" class="nav-button home">Home</a>
    <a href="page.php" class="nav-button sheckles">Sheckles</a>
    <div class="nav-button garden">Garden</div>
    <div class="nav-button sell">Sell</div>
  </div>

  <div class="garden-container">
    <h1 class="garden-title">My Beautiful Garden</h1>
    <div class="garden-grid">
      <div class="garden-item">
        <img src="images/garden1.png" alt="Garden View 1" class="garden-image">
      </div>
      <div class="garden-item">
        <img src="images/zen.png" alt="Zen Garden" class="garden-image">
      </div>
      <div class="garden-item">
        <img src="images/kodama.png" alt="Garden Spirit" class="garden-image">
      </div>
      <div class="garden-item">
        <img src="images/mimic.png" alt="Garden Mimic" class="garden-image">
      </div>
      <div class="garden-item">
        <img src="images/owl.png" alt="Garden Owl" class="garden-image">
      </div>
      <div class="garden-item">
        <img src="images/rabbit.png" alt="Garden Rabbit" class="garden-image">
      </div>
    </div>
  </div>

  <!-- Garden Modal -->
  <div class="modal" id="gardenModal">
    <div class="modal-content">
      <button class="modal-close">&times;</button>
      <button class="modal-nav prev">&lsaquo;</button>
      <button class="modal-nav next">&rsaquo;</button>
      <img class="modal-img" src="" alt="Garden View">
      <div class="modal-counter">1 / 6</div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const gardenItems = document.querySelectorAll('.garden-item');
      const modal = document.getElementById('gardenModal');
      const modalImg = modal.querySelector('.modal-img');
      const modalClose = modal.querySelector('.modal-close');
      const modalPrev = modal.querySelector('.modal-nav.prev');
      const modalNext = modal.querySelector('.modal-nav.next');
      const modalCounter = modal.querySelector('.modal-counter');
      let currentImageIndex = 0;

      const images = Array.from(document.querySelectorAll('.garden-image'));

      function updateModal(index) {
        modalImg.src = images[index].src;
        modalImg.alt = images[index].alt;
        currentImageIndex = index;
        modalCounter.textContent = `${index + 1} / ${images.length}`;
      }

      // Open modal when clicking a garden item
      gardenItems.forEach((item, index) => {
        item.addEventListener('click', () => {
          modal.classList.add('show');
          updateModal(index);
        });
      });

      // Previous image
      modalPrev.addEventListener('click', (e) => {
        e.stopPropagation();
        currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
        updateModal(currentImageIndex);
      });

      // Next image
      modalNext.addEventListener('click', (e) => {
        e.stopPropagation();
        currentImageIndex = (currentImageIndex + 1) % images.length;
        updateModal(currentImageIndex);
      });

      // Close modal when clicking the close button
      modalClose.addEventListener('click', () => {
        modal.classList.remove('show');
      });

      // Close modal when clicking outside the image
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          modal.classList.remove('show');
        }
      });

      // Keyboard navigation
      document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('show')) return;
        
        switch(e.key) {
          case 'ArrowLeft':
            modalPrev.click();
            break;
          case 'ArrowRight':
            modalNext.click();
            break;
          case 'Escape':
            modal.classList.remove('show');
            break;
        }
      });
    });
  </script>
</body>
</html>
