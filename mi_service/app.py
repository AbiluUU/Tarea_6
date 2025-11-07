from flask import Flask, request, jsonify
from tensorflow.keras.applications.mobilenet_v2 import MobileNetV2, preprocess_input, decode_predictions
from tensorflow.keras.preprocessing import image
import numpy as np
import os

app = Flask(__name__)

# 🔹 Cargar el modelo preentrenado una sola vez
model = MobileNetV2(weights="imagenet")

# 🔹 Función para clasificar la imagen
def predict_image(img_path):
    img = image.load_img(img_path, target_size=(224, 224))
    img_array = image.img_to_array(img)
    img_array = np.expand_dims(img_array, axis=0)
    img_array = preprocess_input(img_array)

    preds = model.predict(img_array)
    decoded = decode_predictions(preds, top=3)[0]

    top_pred = decoded[0]
    predicted_class = top_pred[1]
    confidence = top_pred[2]

    return predicted_class, confidence, decoded


# 🔹 Función para agrupar clases técnicas a categorías simples
def map_to_simple_class(class_name):
    """Convierte nombres de clases de ImageNet a categorías simples"""
    perros = ['dog', 'hound', 'terrier', 'retriever', 'bulldog', 'beagle', 'shepherd', 'spaniel', 'pug', 'chihuahua']
    gatos = ['cat', 'tabby', 'siamese', 'persian', 'kitten']

    name = class_name.lower()

    if any(p in name for p in perros):
        return 'Perro'
    elif any(g in name for g in gatos):
        return 'Gato'
    else:
        return 'Otro'


# 🔹 Endpoint principal
@app.route('/classify_image', methods=['POST'])
def classify_image():
    try:
        # Verificar si se envió image_b64 (desde Laravel) o image (archivo)
        if 'image_b64' in request.json:
            # Procesar imagen base64 desde Laravel
            from model_utils import predict_from_b64
            image_b64 = request.json['image_b64']
            result = predict_from_b64(image_b64)
            
            # Mapear a clases simples
            simple_class = map_to_simple_class(result['class'])
            
            response = {
                "class": simple_class,
                "original_class": result['class'],
                "confidence": round(float(result['confidence']) * 100, 2),
                "top3": [
                    {"class": pred['label'], "confidence": round(float(pred['confidence']) * 100, 2)}
                    for pred in result['predictions']
                ]
            }
            
            return jsonify(response)
            
        elif 'image' in request.files:
            # Procesar archivo de imagen tradicional
            file = request.files['image']
            if file.filename == '':
                return jsonify({'error': 'Nombre de archivo vacío'}), 400

            # Guardar temporalmente la imagen
            file_path = os.path.join("uploads", file.filename)
            os.makedirs("uploads", exist_ok=True)
            file.save(file_path)

            # Realizar la predicción
            predicted_class, confidence, top3 = predict_image(file_path)
            simple_class = map_to_simple_class(predicted_class)

            # Preparar respuesta
            response = {
                "class": simple_class,  # Clase general
                "original_class": predicted_class,  # Nombre técnico
                "confidence": round(float(confidence) * 100, 2),
                "top3": [
                    {"class": c[1], "confidence": round(float(c[2]) * 100, 2)}
                    for c in top3
                ]
            }

            # Eliminar imagen temporal
            os.remove(file_path)

            return jsonify(response)
        else:
            return jsonify({'error': 'No se envió ninguna imagen (ni como archivo ni como base64)'}), 400

    except Exception as e:
        return jsonify({'error': str(e)}), 500


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
