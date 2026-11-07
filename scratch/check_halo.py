from PIL import Image
import numpy as np

img = Image.open('scratch/composited_dark.png').convert('RGB')
arr = np.array(img)
# Check edge areas
# Let's inspect rows around y=120-130 and x around 300-500
crop = arr[120:135, 400:415]
print("Sample edge pixels (R,G,B):")
for r in crop[:5, :5]:
    print([list(p) for p in r])

