from PIL import Image, ImageDraw
import numpy as np
import os

src_path = 'C:/Users/user/.gemini/antigravity/brain/ded3f4a4-3a90-4235-b867-9623f9c333ee/.user_uploaded/media_1793449439521_6ce2053a.jpg'
img = Image.open(src_path).convert('RGB')
arr = np.array(img, dtype=np.float32)

# Distance from pure white (255, 255, 255)
diff = 255.0 - arr
max_diff = np.max(diff, axis=2)

# High precision alpha calculation
# Thresholds: <= 4 is background, >= 24 is full opacity
alpha = np.clip((max_diff - 4.0) / (24.0 - 4.0), 0.0, 1.0)

# Un-multiply against white background
recovered = np.zeros_like(arr)
mask = alpha > 0.01
for c in range(3):
    recovered[:, :, c] = np.where(
        mask,
        np.clip((arr[:, :, c] - (1.0 - alpha) * 255.0) / np.maximum(alpha, 0.01), 0.0, 255.0),
        0.0
    )

rgba = np.dstack([recovered, alpha * 255.0]).astype(np.uint8)
emblem = Image.fromarray(rgba, 'RGBA')

# Crop to tight bounding box of the emblem
bbox = emblem.getbbox()
print(f"Emblem tight bbox: {bbox}")
emblem_cropped = emblem.crop(bbox)
emb_w, emb_h = emblem_cropped.size
print(f"Cropped emblem size: {emb_w}x{emb_h}")

out_dir = 'assets/images/icons'
os.makedirs(out_dir, exist_ok=True)

# Standard icon sizes
sizes = [72, 96, 128, 144, 152, 180, 192, 384, 512]

for sz in sizes:
    # Canvas: #0b0d14
    canvas = Image.new('RGBA', (sz, sz), (11, 13, 20, 255))
    
    # Scale emblem to fit with padding (safe area: 72% of canvas)
    target_dim = sz * 0.74
    scale = min(target_dim / emb_w, target_dim / emb_h)
    new_w = int(emb_w * scale)
    new_h = int(emb_h * scale)
    
    scaled_emblem = emblem_cropped.resize((new_w, new_h), Image.Resampling.LANCZOS)
    
    # Center emblem
    pos_x = (sz - new_w) // 2
    pos_y = (sz - new_h) // 2
    
    canvas.paste(scaled_emblem, (pos_x, pos_y), scaled_emblem)
    
    # Draw subtle luxury gold border
    draw = ImageDraw.Draw(canvas)
    draw.rectangle([0, 0, sz - 1, sz - 1], outline=(212, 175, 55, 70), width=max(1, sz // 96))
    
    if sz == 180:
        canvas.save(os.path.join(out_dir, 'apple-touch-icon.png'), 'PNG', optimize=True)
        print("Generated apple-touch-icon.png")
    else:
        filename = f'icon-{sz}x{sz}.png'
        canvas.save(os.path.join(out_dir, filename), 'PNG', optimize=True)
        print(f"Generated {filename}")

# Maskable 512x512 icon (W3C standard: Safe zone is 80% circle, so emblem should be within central 60%)
mask_sz = 512
mask_canvas = Image.new('RGBA', (mask_sz, mask_sz), (11, 13, 20, 255))
mask_target_dim = mask_sz * 0.60
mask_scale = min(mask_target_dim / emb_w, mask_target_dim / emb_h)
mask_new_w = int(emb_w * mask_scale)
mask_new_h = int(emb_h * mask_scale)

mask_scaled = emblem_cropped.resize((mask_new_w, mask_new_h), Image.Resampling.LANCZOS)
mask_pos_x = (mask_sz - mask_new_w) // 2
mask_pos_y = (mask_sz - mask_new_h) // 2

mask_canvas.paste(mask_scaled, (mask_pos_x, mask_pos_y), mask_scaled)
mask_canvas.save(os.path.join(out_dir, 'maskable-icon-512x512.png'), 'PNG', optimize=True)
print("Generated maskable-icon-512x512.png")

# Also update favicon.png in uploads/company/ (128x128 with transparent background so it looks great in browser tab)
fav_sz = 128
fav_canvas = Image.new('RGBA', (fav_sz, fav_sz), (0, 0, 0, 0))
fav_target_dim = fav_sz * 0.90
fav_scale = min(fav_target_dim / emb_w, fav_target_dim / emb_h)
fav_new_w = int(emb_w * fav_scale)
fav_new_h = int(emb_h * fav_scale)
fav_scaled = emblem_cropped.resize((fav_new_w, fav_new_h), Image.Resampling.LANCZOS)
fav_pos_x = (fav_sz - fav_new_w) // 2
fav_pos_y = (fav_sz - fav_new_h) // 2
fav_canvas.paste(fav_scaled, (fav_pos_x, fav_pos_y), fav_scaled)
fav_canvas.save('uploads/company/favicon.png', 'PNG', optimize=True)
print("Updated uploads/company/favicon.png")

print("All icons successfully generated!")

