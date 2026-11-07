from PIL import Image, ImageChops, ImageFilter
import numpy as np

src_path = 'C:/Users/user/.gemini/antigravity/brain/ded3f4a4-3a90-4235-b867-9623f9c333ee/.user_uploaded/media_1793449439521_6ce2053a.jpg'
img = Image.open(src_path).convert('RGBA')
print(f"Original size: {img.size}")

# Let's inspect the white background
# Sample the background color from top-left, top-right, bottom-left, bottom-right
data = np.array(img)
r, g, b, a = data[:,:,0], data[:,:,1], data[:,:,2], data[:,:,3]

# Check background brightness
bg_mask = (r > 245) & (g > 245) & (b > 245)
print(f"Percentage of pure white background: {np.sum(bg_mask) / (img.width * img.height) * 100:.2f}%")

# Bounding box of the emblem
non_bg = ~bg_mask
y_indices, x_indices = np.where(non_bg)
bbox = (x_indices.min(), y_indices.min(), x_indices.max(), y_indices.max())
print(f"Emblem bbox: {bbox}, width: {bbox[2]-bbox[0]}, height: {bbox[3]-bbox[1]}")

