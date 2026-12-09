# UltraOfertas · portadas del blog (9 dic 2026). Uso: python mezcla.py foto.jpg recorte_ia.png salida.png
# Une la mascara de la IA (rembg) con un relleno desde la orilla: lo que la IA quito pero NO esta
# conectado al fondo claro de la orilla (partes blancas del producto) se devuelve.
import sys
import numpy as np
from PIL import Image, ImageFilter
from scipy import ndimage
src, cut, out = sys.argv[1:4]
im = np.asarray(Image.open(src).convert('RGB')).astype(np.int16)
ai = np.asarray(Image.open(cut).convert('RGBA'))[:, :, 3].astype(np.float32) / 255
mn = im.min(axis=2); mx = im.max(axis=2)
claro = (mn > 200) & ((mx - mn) < 22)
lab, n = ndimage.label(claro)
borde = set(np.unique(np.concatenate([lab[0], lab[-1], lab[:, 0], lab[:, -1]]))) - {0}
fondo = np.isin(lab, list(borde))
fondo = ndimage.binary_dilation(fondo, iterations=1)
keep = (~fondo).astype(np.float32)
keep = np.asarray(Image.fromarray((keep * 255).astype(np.uint8)).filter(ImageFilter.GaussianBlur(0.8))).astype(np.float32) / 255
# La IA manda en el contorno; el relleno solo devuelve lo que la IA borro dentro del producto.
alfa = np.maximum(ai, keep * ndimage.binary_dilation(ai > 0.5, iterations=25))
o = np.dstack([im.astype(np.uint8), (np.clip(alfa, 0, 1) * 255).astype(np.uint8)])
Image.fromarray(o, 'RGBA').save(out)
