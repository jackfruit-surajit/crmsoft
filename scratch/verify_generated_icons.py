import os
from PIL import Image

icons_dir = 'assets/images/icons'
print("=== VERIFYING PWA ICONS ===")
for f in sorted(os.listdir(icons_dir)):
    p = os.path.join(icons_dir, f)
    if f.endswith('.png'):
        im = Image.open(p)
        print(f"{f}: {im.size[0]}x{im.size[1]}, mode={im.mode}, size={os.path.getsize(p)} bytes")

fav = Image.open('uploads/company/favicon.png')
print(f"favicon.png: {fav.size[0]}x{fav.size[1]}, mode={fav.mode}, size={os.path.getsize('uploads/company/favicon.png')} bytes")

