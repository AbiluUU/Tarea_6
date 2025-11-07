# model_utils.py
import io
import base64
import numpy as np
from PIL import Image
from tensorflow.keras.applications.mobilenet_v2 import (
    MobileNetV2, decode_predictions, preprocess_input
)
from tensorflow.keras.preprocessing.image import img_to_array

# Cargar el modelo (pre-entrenado)
MODEL = MobileNetV2(weights="imagenet")  # para integrar rápido

def b64_to_pil(b64_string: str) -> Image.Image:
    header_removed = b64_string.split(",")[-1]  # por si viene data:image/...
    img_bytes = base64.b64decode(header_removed)
    return Image.open(io.BytesIO(img_bytes)).convert("RGB")

def preprocess_for_model(pil_img: Image.Image, target_size=(224,224)) -> np.ndarray:
    img = pil_img.resize(target_size)
    arr = img_to_array(img)
    arr = np.expand_dims(arr, axis=0)
    arr = preprocess_input(arr)  # normaliza según MobileNetV2
    return arr

def predict_from_b64(b64_string: str):
    pil = b64_to_pil(b64_string)
    x = preprocess_for_model(pil)
    preds = MODEL.predict(x)  # shape (1,1000)
    decoded = decode_predictions(preds, top=3)[0]  # lista de tuplas
    # decoded: [(class_id, name, prob), ...]
    results = [{"class_id": cid, "label": name, "confidence": float(prob)} for cid, name, prob in decoded]
    # Responder primer resultado como principal
    main = results[0]
    return {
        "predictions": results,
        "class": main["label"],
        "confidence": main["confidence"]
    }
