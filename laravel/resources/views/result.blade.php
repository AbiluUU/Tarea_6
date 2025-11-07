<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🎯 Resultado de Clasificación - IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .result-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            margin-top: 30px;
            transition: transform 0.3s ease;
        }
        .result-container:hover {
            transform: translateY(-5px);
        }
        .title-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 30px;
        }
        .main-prediction {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            animation: fadeInUp 0.6s ease;
        }
        .confidence-badge {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 1.2rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }
        .image-preview {
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            max-width: 100%;
            height: auto;
            transition: transform 0.3s ease;
        }
        .image-preview:hover {
            transform: scale(1.02);
        }
        .prediction-card {
            background: #f8f9ff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease;
        }
        .prediction-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .confidence-bar {
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 10px;
        }
        .confidence-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 4px;
            transition: width 1s ease;
        }
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        .icon-animated {
            animation: bounce 2s infinite;
        }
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
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        .stats-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            color: white;
            backdrop-filter: blur(5px);
            text-align: center;
        }
        .success-animation {
            animation: successPulse 0.6s ease;
        }
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="result-container">
                    <h1 class="text-center title-gradient">
                        <i class="fas fa-trophy icon-animated"></i> Resultado de Clasificación
                    </h1>
                    
                    @if (isset($ml_response['result']))
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="result-card">
                                    <div class="result-icon">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <h5 class="result-label">Clase Predicha</h5>
                                    <h3 class="result-value text-primary">{{ $ml_response['result']['class'] ?? 'Desconocido' }}</h3>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="result-card">
                                    <div class="result-icon">
                                        <i class="fas fa-percentage"></i>
                                    </div>
                                    <h5 class="result-label">Confianza</h5>
                                    <h3 class="result-value text-success">{{ number_format($ml_response['result']['confidence'] * 100, 2) }}%</h3>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="stats-card">
                                    <i class="fas fa-brain fa-2x mb-2"></i>
                                    <h5>Modelo IA</h5>
                                    <p>MobileNetV2</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card">
                                    <i class="fas fa-eye fa-2x mb-2"></i>
                                    <h5>Reconocimiento</h5>
                                    <p>1000+ categorías</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h5>Procesamiento</h5>
                                    <p>Instantáneo</p>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('upload.form') }}" class="btn btn-gradient btn-lg">
                                <i class="fas fa-redo"></i> Clasificar Otra Imagen
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                            <h4>Respuesta del servicio ML</h4>
                            <pre class="mt-3">{{ json_encode($ml_response, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('upload.form') }}" class="btn btn-gradient">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animar las barras de confianza al cargar la página
        window.addEventListener('load', () => {
            const confidenceBars = document.querySelectorAll('.confidence-fill');
            confidenceBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        });

        // Añadir efecto de parpadeo al resultado principal
        const mainPrediction = document.querySelector('.main-prediction');
        if (mainPrediction) {
            setInterval(() => {
                mainPrediction.style.boxShadow = '0 15px 40px rgba(102, 126, 234, 0.5)';
                setTimeout(() => {
                    mainPrediction.style.boxShadow = '0 10px 30px rgba(102, 126, 234, 0.3)';
                }, 1000);
            }, 3000);
        }
    </script>
</body>
</html>
