<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🤖 Clasificador de Imágenes con IA - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        .hero-section {
            padding: 100px 0;
            text-align: center;
            color: white;
        }
        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease;
        }
        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 3rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease 0.2s both;
        }
        .cta-button {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease 0.4s both;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
        }
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 107, 107, 0.6);
            color: white;
        }
        .features-section {
            padding: 80px 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            margin: 20px 0;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .feature-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .demo-section {
            padding: 80px 0;
            text-align: center;
        }
        .demo-image {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: float 3s ease-in-out infinite;
        }
        .stats-section {
            padding: 60px 0;
            background: rgba(0,0,0,0.2);
            color: white;
        }
        .stat-item {
            text-align: center;
            padding: 20px;
        }
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: #ff6b6b;
        }
        .floating-icons {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .floating-icon {
            position: absolute;
            color: rgba(255,255,255,0.1);
            animation: float 6s ease-in-out infinite;
        }
        .floating-icon:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .floating-icon:nth-child(2) { top: 60%; left: 80%; animation-delay: 1s; }
        .floating-icon:nth-child(3) { top: 80%; left: 20%; animation-delay: 2s; }
        .floating-icon:nth-child(4) { top: 30%; left: 70%; animation-delay: 3s; }
        .floating-icon:nth-child(5) { top: 70%; left: 50%; animation-delay: 4s; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
    <!-- Floating Background Icons -->
    <div class="floating-icons">
        <i class="fas fa-brain floating-icon"></i>
        <i class="fas fa-image floating-icon"></i>
        <i class="fas fa-robot floating-icon"></i>
        <i class="fas fa-chart-line floating-icon"></i>
        <i class="fas fa-magic floating-icon"></i>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">🤖 Clasificador de Imágenes con IA</h1>
            <p class="hero-subtitle">Sube una imagen y deja que la inteligencia artificial la clasifique instantáneamente</p>
            <a href="{{ url('/upload') }}" class="cta-button pulse-animation">
                <i class="fas fa-upload me-2"></i>Comenzar Clasificación
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3>Inteligencia Artificial</h3>
                        <p>Utiliza modelos de aprendizaje profundo para clasificar imágenes con alta precisión</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3>Proceso Rápido</h3>
                        <p>Obtén resultados instantáneos con nuestro sistema optimizado de procesamiento</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Seguro y Confiable</h3>
                        <p>Tus imágenes se procesan de forma segura y no se almacenan permanentemente</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Section -->
    <section class="demo-section">
        <div class="container">
            <h2 class="text-white mb-5">¿Cómo funciona?</h2>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="https://via.placeholder.com/500x400/667eea/ffffff?text=Demo+de+Clasificacion" alt="Demo de clasificación" class="demo-image">
                </div>
                <div class="col-md-6 text-start text-white">
                    <h3>Proceso Simple</h3>
                    <ol class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Sube tu imagen</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> La IA analiza el contenido</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Recibe la clasificación instantánea</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Explora las predicciones detalladas</li>
                    </ol>
                    <a href="{{ url('/upload') }}" class="btn btn-light btn-lg mt-3">
                        <i class="fas fa-play me-2"></i>Probar Ahora
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">95%</div>
                        <div>Precisión Promedio</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div>Imágenes Procesadas</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div>Categorías Disponibles</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">< 1s</div>
                        <div>Tiempo de Respuesta</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-5 text-white">
        <div class="container">
            <p>&copy; 2024 Clasificador de Imágenes con IA. Desarrollado con Laravel & TensorFlow</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
