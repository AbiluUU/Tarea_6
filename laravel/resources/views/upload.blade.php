<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🤖 Clasificador de Imágenes con IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .upload-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            margin-top: 50px;
            transition: transform 0.3s ease;
        }
        .upload-container:hover {
            transform: translateY(-5px);
        }
        .upload-area {
            border: 3px dashed #667eea;
            border-radius: 15px;
            padding: 60px 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #f8f9ff;
        }
        .upload-area:hover {
            border-color: #764ba2;
            background: #f0f2ff;
        }
        .upload-area.dragover {
            border-color: #28a745;
            background: #e8f5e8;
        }
        .upload-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 20px;
        }
        .btn-classify {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-classify:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        .title-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 30px;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            margin-top: 20px;
        }
        .loading-spinner {
            display: none;
            margin-top: 20px;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin: 10px 0;
            color: white;
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="upload-container">
                    <h1 class="text-center title-gradient">
                        <i class="fas fa-brain"></i> Clasificador de Imágenes con IA
                    </h1>
                    <p class="text-center text-muted mb-4">
                        Sube una imagen y deja que nuestra inteligencia artificial la clasifique instantáneamente
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('upload.image') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h4>Arrastra y suelta tu imagen aquí</h4>
                            <p class="text-muted">o</p>
                            <input type="file" name="image" id="imageInput" accept="image/*" required style="display: none;">
                            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('imageInput').click()">
                                <i class="fas fa-folder-open"></i> Seleccionar imagen
                            </button>
                        </div>

                        <div class="text-center">
                            <img id="previewImage" class="preview-image" style="display: none;">
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-classify" id="classifyBtn">
                                <i class="fas fa-magic"></i> Clasificar Imagen
                            </button>
                        </div>

                        <div class="loading-spinner text-center" id="loadingSpinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="mt-2 text-muted">Analizando imagen con IA...</p>
                        </div>
                    </form>

                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="feature-card text-center">
                                <i class="fas fa-robot fa-2x mb-3"></i>
                                <h5>IA Avanzada</h5>
                                <p>Modelo MobileNetV2 de última generación</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card text-center">
                                <i class="fas fa-bolt fa-2x mb-3"></i>
                                <h5>Rápido</h5>
                                <p>Clasificación en milisegundos</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card text-center">
                                <i class="fas fa-shield-alt fa-2x mb-3"></i>
                                <h5>Seguro</h5>
                                <p>Tus imágenes se procesan de forma segura</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const imageInput = document.getElementById('imageInput');
        const previewImage = document.getElementById('previewImage');
        const uploadForm = document.getElementById('uploadForm');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const classifyBtn = document.getElementById('classifyBtn');

        // Drag and drop functionality
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0 && files[0].type.startsWith('image/')) {
                imageInput.files = files;
                handleImagePreview(files[0]);
            }
        });

        // Image preview
        imageInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files[0]) {
                handleImagePreview(e.target.files[0]);
            }
        });

        function handleImagePreview(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
                uploadArea.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        // Form submission with loading state
        uploadForm.addEventListener('submit', () => {
            loadingSpinner.style.display = 'block';
            classifyBtn.disabled = true;
            classifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        });
    </script>
</body>
</html>
