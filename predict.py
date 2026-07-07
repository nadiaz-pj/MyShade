import sys
import cv2
import numpy as np
import pandas as pd
import pickle
import json
import os

def preprocess_and_extract_rgb(image_path):
    """
    Baca gambar, crop area tengah wajah,
    resize, dan ekstrak nilai RGB
    (Sama seperti proses saat training)
    """
    # 1. Baca gambar
    img = cv2.imread(image_path)

    if img is None:
        return None

    # 2. Konversi BGR ke RGB
    img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)

    # 3. Crop area tengah wajah
    h, w, _ = img.shape
    x1 = int(w * 0.25)
    x2 = int(w * 0.75)
    y1 = int(h * 0.20)
    y2 = int(h * 0.80)
    face = img[y1:y2, x1:x2]

    # 4. Resize 100x100
    face = cv2.resize(face, (100, 100))

    # 5. Hitung rata-rata RGB
    rgb_mean = face.mean(axis=(0, 1))
    r_mean = int(rgb_mean[0])
    g_mean = int(rgb_mean[1])
    b_mean = int(rgb_mean[2])

    return r_mean, g_mean, b_mean


def label_undertone(r, g, b):
    """
    Rule-based labeling undertone
    (TANPA machine learning, sesuai aturan penelitian)
    """
    r_minus_b = r - b
    r_minus_g = r - g

    if r_minus_b < 35:
        return 'cool'
    elif r_minus_b > 55 and r_minus_g > 35:
        return 'warm'
    else:
        return 'neutral'


def load_model_skintone():
    """Load model KNN untuk skintone"""
    base_dir  = os.path.dirname(os.path.abspath(__file__))
    model_path = os.path.join(base_dir,'model', 'knn_skintone.pkl')

    with open(model_path, 'rb') as f:
        model_skintone = pickle.load(f)

    return model_skintone


def predict(image_path):
    """
    Prediksi skintone (KNN) dan undertone (rule-based)
    """

    # 1. Ekstraksi RGB dari gambar
    hasil_rgb = preprocess_and_extract_rgb(image_path)

    if hasil_rgb is None:
        return {
            'success': False,
            'error'  : 'Gambar tidak dapat dibaca'
        }

    r, g, b = hasil_rgb

    # 2. Load model KNN skintone
    model_skintone = load_model_skintone()

    # 3. Prediksi skintone (PENTING: gunakan DataFrame
    #    dengan nama kolom yang sama seperti saat training)
    fitur = pd.DataFrame([[r, g, b]], columns=['R', 'G', 'B'])
    skintone = model_skintone.predict(fitur)[0]

    # 4. Prediksi undertone (rule-based, TANPA model)
    undertone = label_undertone(r, g, b)

    # 5. Return hasil
    return {
        'success'  : True,
        'skintone' : str(skintone),
        'undertone': str(undertone),
        'rgb': {
            'r': r,
            'g': g,
            'b': b
        }
    }


# ============================================
# MAIN - dipanggil dari Laravel
# ============================================
if __name__ == '__main__':
    if len(sys.argv) < 2:
        print(json.dumps({
            'success': False,
            'error'  : 'Path gambar tidak diberikan'
        }))
        sys.exit(1)

    image_path = sys.argv[1]

    if not os.path.exists(image_path):
        print(json.dumps({
            'success': False,
            'error'  : f'File tidak ditemukan: {image_path}'
        }))
        sys.exit(1)

    hasil = predict(image_path)
    print(json.dumps(hasil))
