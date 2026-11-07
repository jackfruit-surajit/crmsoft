from PIL import Image, ImageDraw
import os

src_path = 'C:/Users/user/.gemini/antigravity/brain/ded3f4a4-3a90-4235-b867-9623f9c333ee/.user_uploaded/media_1793449439521_6ce2053a.jpg'
orig = Image.open(src_path).convert('RGB')

# Bounding box of emblem in original image:
# (63, 116, 898, 800)
bbox = (60, 112, 900, 804)
emblem = orig.crop(bbox)
emb_w, emb_h = emblem.size
print(f"Cropped emblem size: {emb_w}x{emb_h}")

out_dir = 'assets/images/icons'
os.makedirs(out_dir, exist_ok=True)

sizes = [72, 96, 128, 144, 152, 180, 192, 384, 512]

for sz in sizes:
    # Canvas: Pure White #ffffff
    canvas = Image.new('RGB', (sz, sz), (255, 255, 255))
    
    # Scale emblem to fit cleanly with nice padding (80% of canvas)
    target_dim = sz * 0.82
    scale = min(target_dim / emb_w, target_dim / emb_h)
    new_w = int(emb_w * scale)
    new_h = int(emb_h * scale)
    
    scaled_emblem = emblem.resize((new_w, new_h), Image.Resampling.LANCZOS)
    
    pos_x = (sz - new_w) // 2
    pos_y = (sz - new_h) // 2
    
    canvas.paste(scaled_emblem, (pos_x, pos_y))
    
    if sz == 180:
        canvas.save(os.path.join(out_dir, 'apple-touch-icon.png'), 'PNG', optimize=True)
        print("Generated apple-touch-icon.png (white bg)")
    else:
        filename = f'icon-{sz}x{sz}.png'
        canvas.save(os.path.join(out_dir, filename), 'PNG', optimize=True)
        print(f"Generated {filename} (white bg)")

# Maskable 512x512 icon (W3C standard: Central safe zone 64% so corners can be clipped cleanly)
mask_sz = 512
mask_canvas = Image.new('RGB', (mask_sz, mask_sz), (255, 255, 255))
mask_target_dim = mask_sz * 0.65
mask_scale = min(mask_target_dim / emb_w, mask_target_dim / emb_h)
mask_new_w = int(emb_w * mask_scale)
mask_new_h = int(emb_h * mask_scale)

mask_scaled = emblem.resize((mask_new_w, mask_new_h), Image.Resampling.LANCZOS)
mask_pos_x = (mask_sz - mask_new_w) // 2
mask_pos_y = (mask_sz - mask_new_h) // 2

mask_canvas.paste(mask_scaled, (mask_pos_x, mask_pos_y))
mask_canvas.save(os.path.join(out_dir, 'maskable-icon-512x512.png'), 'PNG', optimize=True)
print("Generated maskable-icon-512x512.png (white bg)")

# Also create a 128x128 white background favicon for clear tab view
fav_canvas = Image.new('RGB', (128, 128), (255, 255, 255))
fav_target_dim = 128 * 0.88
fav_scale = min(fav_target_dim / emb_w, fav_target_dim / emb_h)
fav_new_w = int(emb_w * fav_scale)
fav_new_h = int(emb_h * fav_scale)
fav_scaled = emblem.resize((fav_new_w, fav_new_h), Image.Resampling.LANCZOS)
fav_pos_x = (128 - fav_new_w) // 2
fav_pos_y = (128 - fav_new_h) // 2
fav_canvas.paste(fav_scaled, (fav_pos_x, fav_pos_y))
fav_canvas.save('uploads/company/favicon.png', 'PNG', optimize=True)
print("Updated uploads/company/favicon.png (white bg)")

print("All icons successfully generated on pure white background!")

