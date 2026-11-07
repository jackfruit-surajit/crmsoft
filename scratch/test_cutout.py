from PIL import Image
import numpy as np

src_path = 'C:/Users/user/.gemini/antigravity/brain/ded3f4a4-3a90-4235-b867-9623f9c333ee/.user_uploaded/media_1793449439521_6ce2053a.jpg'
img = Image.open(src_path).convert('RGB')
arr = np.array(img, dtype=np.float32)

# Distance from pure white (255, 255, 255)
# In RGB, white is (255, 255, 255)
diff = 255.0 - arr
# Brightness distance: max difference among R, G, B
# For pure white, diff is 0
max_diff = np.max(diff, axis=2)

# Thresholds:
# diff < 5 -> completely transparent
# diff > 30 -> completely opaque
# between 5 and 30 -> smooth transition
alpha = np.clip((max_diff - 4.0) / (28.0 - 4.0), 0.0, 1.0)

# Color recovery (un-multiply against white):
# C = a * F + (1 - a) * 255  =>  F = (C - (1 - a) * 255) / a
recovered = np.zeros_like(arr)
mask = alpha > 0.01
for c in range(3):
    recovered[:, :, c] = np.where(
        mask,
        np.clip((arr[:, :, c] - (1.0 - alpha) * 255.0) / np.maximum(alpha, 0.01), 0.0, 255.0),
        0.0
    )

rgba = np.dstack([recovered, alpha * 255.0]).astype(np.uint8)
cutout = Image.fromarray(rgba, 'RGBA')
cutout.save('scratch/cutout_test.png')
print("Saved cutout_test.png successfully")

# Let's test placing this cutout on dark #0b0d14 background
dark_bg = Image.new('RGBA', cutout.size, (11, 13, 20, 255))
composited_dark = Image.alpha_composite(dark_bg, cutout)
composited_dark.save('scratch/composited_dark.png')
print("Saved composited_dark.png successfully")

