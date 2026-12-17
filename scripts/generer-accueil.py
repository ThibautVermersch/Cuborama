"""
Génère arbre.svg et portail.svg (vus de face) à partir des textures de textures/.

Usage (depuis la racine du projet) :
    python scripts/generer-accueil.py

Les textures sont intégrées dans les SVG (data URI) car un SVG affiché avec <img>
ne peut pas charger d'images externes.
"""
import base64
import io
import os

from PIL import Image

DOSSIER = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'resources', 'images', 'accueil')
TEX = os.path.join(DOSSIER, 'textures')
B = 16  # taille d'un bloc (en pixels de texture)


def data_uri(img):
    buf = io.BytesIO()
    img.save(buf, 'PNG')
    return 'data:image/png;base64,' + base64.b64encode(buf.getvalue()).decode()


def charger(nom):
    return Image.open(os.path.join(TEX, nom)).convert('RGBA')


# Feuilles : texture en niveaux de gris -> teinte verte, trous remplis de vert foncé
feuilles = charger('feuilles.png')
vert = (118, 196, 64)
teinte = Image.new('RGBA', feuilles.size)
for x in range(feuilles.width):
    for y in range(feuilles.height):
        g, _, _, a = feuilles.getpixel((x, y))
        if a < 128:
            teinte.putpixel((x, y), (50, 96, 30, 255))
        else:
            teinte.putpixel((x, y), tuple(int(c * g / 255) for c in vert) + (255,))

# Portail : bande d'images (une image d'animation par carré) remise en 16x16 par image
bande = charger('portail.png')
n_images = bande.height // bande.width
bande = bande.resize((B, B * n_images), Image.NEAREST)


# Teinte du portail : on fait tourner la teinte du violet d'origine vers le bleu
DECALAGE_TEINTE = -38  # en degrés (0 = couleur d'origine)


def teinter(img, degres):
    h, sat, v = img.convert('RGB').convert('HSV').split()
    h = h.point(lambda x: (x + round(degres * 255 / 360)) % 256)
    out = Image.merge('HSV', (h, sat, v)).convert('RGB').convert('RGBA')
    out.putalpha(img.getchannel('A'))
    return out


bande = teinter(bande, DECALAGE_TEINTE)

TEXTURES = {
    'F': data_uri(teinte),
    'T': data_uri(charger('tronc.png')),
    'G': data_uri(charger('glowstone.png')),
}

RELIEF = ('<rect width="16" height="1" fill="#fff" opacity=".1"/><rect width="1" height="16" fill="#fff" opacity=".06"/>'
          '<rect y="15" width="16" height="1" fill="#000" opacity=".15"/><rect x="15" width="1" height="16" fill="#000" opacity=".1"/>')


def svg(grille, defs='', fond=''):
    lignes = grille.strip('\n').split('\n')
    h, w = len(lignes), max(len(l) for l in lignes)
    symboles = ''.join(
        f'<symbol id="b{k}" viewBox="0 0 16 16"><image href="{v}" width="16" height="16"/>{RELIEF}</symbol>'
        for k, v in TEXTURES.items() if any(k in l for l in lignes))
    blocs = ''.join(
        f'<use href="#b{ch}" x="{c * B}" y="{r * B}" width="16" height="16"/>'
        for r, l in enumerate(lignes) for c, ch in enumerate(l) if ch in TEXTURES)
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w * B} {h * B}" '
            f'shape-rendering="crispEdges" style="image-rendering:pixelated">'
            f'<defs>{symboles}{defs}</defs>{fond}{blocs}</svg>')


ARBRE = """
.FFF.
FFFFF
FFFFF
FFFFF
.FTF.
..T..
..T..
..T..
"""

PORTAIL = """
GGGGG
G...G
G...G
G...G
G...G
GGGGG
"""

# Intérieur du portail : la bande défile image par image (animation SMIL, fonctionne dans <img>)
valeurs = ';'.join(str(-i * B) for i in range(n_images))
defs_portail = (f'<pattern id="portail" width="16" height="16" patternUnits="userSpaceOnUse">'
                f'<image href="{data_uri(bande)}" width="16" height="{B * n_images}">'
                f'<animate attributeName="y" values="{valeurs}" dur="{n_images * 0.05:.2f}s" '
                f'calcMode="discrete" repeatCount="indefinite"/></image></pattern>')
fond_portail = f'<rect x="{B}" y="{B}" width="{3 * B}" height="{4 * B}" fill="url(#portail)" opacity=".92"/>'

with open(os.path.join(DOSSIER, 'arbre.svg'), 'w', encoding='utf-8') as f:
    f.write(svg(ARBRE))
with open(os.path.join(DOSSIER, 'portail.svg'), 'w', encoding='utf-8') as f:
    f.write(svg(PORTAIL, defs_portail, fond_portail))

print(f'arbre.svg et portail.svg generes ({n_images} images d\'animation pour le portail)')
