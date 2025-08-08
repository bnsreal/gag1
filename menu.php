<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Choose Category</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background: repeating-conic-gradient(
        #4a2410 0% 25%,
        #3d1d0c 25% 50%
      ) 50% / 60px 60px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .menu-container {
      display: flex;
      gap: 30px;
      padding: 20px;
    }

    .menu-item {
      width: 200px;
      height: 200px;
      background: rgba(0, 0, 0, 0.7);
      border: 3px solid #3d1d0c;
      border-radius: 15px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      color: white;
      position: relative;
      overflow: hidden;
    }

    .menu-item:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    }

    .menu-item img {
      width: 120px;
      height: 120px;
      object-fit: contain;
      margin-bottom: 15px;
      transition: transform 0.3s ease;
    }

    .menu-item:hover img {
      transform: scale(1.1);
    }

    .menu-item-title {
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .pets {
      border-color: #67b93e;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(103, 185, 62, 0.3));
    }

    .sheckles {
      border-color: #ffd700;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(255, 215, 0, 0.3));
    }

    .nav-button {
      position: fixed;
      top: 20px;
      left: 20px;
      padding: 10px 20px;
      font-size: 18px;
      font-weight: bold;
      background: #9b59b6;
      color: white;
      border: 3px solid #000;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      text-shadow: 2px 2px 0 #000;
      box-shadow: 0 4px 0 #000;
      transition: all 0.2s ease;
    }

    .nav-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 0 #000;
    }

    .nav-button:active {
      transform: translateY(2px);
      box-shadow: 0 2px 0 #000;
    }
  </style>
</head>
<body>
  <a href="index.php" class="nav-button">← Back</a>
  
  <div class="menu-container">
    <a href="shop.php" class="menu-item pets">
      <img src="images/cat.png" alt="Pets">
      <div class="menu-item-title">Pets</div>
    </a>
    <div class="menu-item sheckles">
      <img src="images/gcash.png" alt="Sheckles">
      <div class="menu-item-title">Sheckles</div>
    </div>
  </div>
</body>
</html>
