<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Ryl Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: #4a2410;
            color: white;
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            background: linear-gradient(rgba(74, 36, 16, 0.9), rgba(74, 36, 16, 0.9)),
                        url('images/bg-pattern.jpg');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 800px;
            z-index: 1;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: #ffd700;
            text-shadow: 3px 3px 0 #000;
            animation: float 3s ease-in-out infinite;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 40px;
            color: #fff;
            text-shadow: 2px 2px 0 #000;
        }

        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: none;
            color: white;
            background: #67b93e;
            border: 3px solid #000;
            border-radius: 8px;
            box-shadow: 0 6px 0 #000;
            transition: all 0.2s ease;
            position: relative;
            top: 0;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 0 #000;
            background: #7ac94f;
        }

        .cta-button:active {
            top: 4px;
            box-shadow: 0 2px 0 #000;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: rgba(120, 68, 33, 0.9);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            border: 2px solid #623018;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #ffd700;
        }

        .feature-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #ffd700;
            text-shadow: 2px 2px 0 #000;
        }

        .feature-description {
            font-size: 1rem;
            color: #fff;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .hero-title {
                font-size: 3rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .features {
                padding: 40px 20px;
            }
        }

        @media screen and (max-width: 480px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .cta-button {
                padding: 12px 30px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Ryl Shop</h1>
            <p class="hero-subtitle">Discover amazing items and unique treasures in our magical marketplace!</p>
            <a href="shop.php" class="cta-button">Enter Shop</a>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">🌟</div>
            <h2 class="feature-title">Rare Items</h2>
            <p class="feature-description">Find unique and exclusive items that you won't find anywhere else.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h2 class="feature-title">Best Prices</h2>
            <p class="feature-description">Get the best deals on all your favorite items.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🎮</div>
            <h2 class="feature-title">Gaming Items</h2>
            <p class="feature-description">Enhance your gaming experience with our premium selection.</p>
        </div>
    </div>
</body>
</html>
