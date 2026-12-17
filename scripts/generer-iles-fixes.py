"""
Crée une copie fixe (sans animation) de chaque île :
  - Aether : resources/images/aether/iles/*.svg   -> resources/images/aether/iles-fixes/
  - Nether : resources/images/nether/iles/*.webp  -> resources/images/nether/iles-fixes/
  - End    : resources/images/end/iles/*.webp     -> resources/images/end/iles-fixes/
             (Nether et End : première image de l'animation ; nécessite Pillow)

Pourquoi : une île animée affichée avec <img> est entièrement redessinée à chaque image
(vent, fleurs, cascades…). Avec plusieurs grandes îles à l'écran, la salle d'entrée devient
très lourde. Les îles du décor utilisent donc ces copies fixes (elles flottent toujours :
ce mouvement-là est fait par le CSS et ne coûte presque rien).

Usage (depuis la racine du projet), à relancer si on modifie ou ajoute une île :
    python scripts/generer-iles-fixes.py
"""
import glob
import os

RACINE = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')
SOURCE = os.path.join(RACINE, 'resources', 'images', 'aether', 'iles')
CIBLE = os.path.join(RACINE, 'resources', 'images', 'aether', 'iles-fixes')

# Même règle que celle que les îles appliquent déjà pour "prefers-reduced-motion"
REGLE = '*{animation:none!important}'

os.makedirs(CIBLE, exist_ok=True)
for chemin in sorted(glob.glob(os.path.join(SOURCE, '*.svg'))):
    with open(chemin, encoding='utf-8') as f:
        svg = f.read()
    if '</style>' in svg:
        svg = svg.replace('</style>', REGLE + '</style>', 1)
    else:
        svg = svg.replace('>', '><style>' + REGLE + '</style>', 1)
    with open(os.path.join(CIBLE, os.path.basename(chemin)), 'w', encoding='utf-8') as f:
        f.write(svg)
    print('fixe :', os.path.basename(chemin))

# ----- Nether et End : première image de chaque île animée -----
from PIL import Image

for dimension in ('nether', 'end'):
    source = os.path.join(RACINE, 'resources', 'images', dimension, 'iles')
    cible = os.path.join(RACINE, 'resources', 'images', dimension, 'iles-fixes')
    os.makedirs(cible, exist_ok=True)
    for chemin in sorted(glob.glob(os.path.join(source, '*.webp'))):
        image = Image.open(chemin)
        image.seek(0)
        image.convert('RGBA').save(os.path.join(cible, os.path.basename(chemin)), 'WEBP', quality=90, method=6)
        print('fixe :', dimension, os.path.basename(chemin))
