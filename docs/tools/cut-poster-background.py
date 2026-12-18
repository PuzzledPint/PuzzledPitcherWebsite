# Make the gray background around the poster's book transparent.
#
# Usage: python cut-poster-background.py <flipped.png> <output.png>
# Needs numpy and opencv-python-headless. Run it on the output of
# flip-poster-page.py.
#
# The background is a neutral gray-green (red about equal to blue). The book
# is warm paper (red well above blue), outlined by a near-black edge. A
# pixel is background when it is neutral, not near-black, and connected to
# the image border through other background pixels, so no gray-looking spot
# inside the book can be cut.
import sys, numpy as np, cv2

src, out = sys.argv[1], sys.argv[2]
im = cv2.imread(src, cv2.IMREAD_COLOR)
b, g, r = [c.astype(int) for c in cv2.split(im)]
H, W = r.shape

neutral = (r - b) < 0
not_dark = (r + g + b) / 3 > 30
candidate = (neutral & not_dark).astype(np.uint8)

# Keep only the candidate regions that touch the border.
count, labels = cv2.connectedComponents(candidate, connectivity=4)
border = np.unique(np.concatenate([labels[0], labels[-1], labels[:, 0], labels[:, -1]]))
background = np.isin(labels, border[border != 0])

# Soften the cut edge by about 1 pixel so it does not look jagged.
alpha = (~background).astype(np.float32)
alpha = cv2.GaussianBlur(alpha, (0, 0), 0.8)
bgra = cv2.cvtColor(im, cv2.COLOR_BGR2BGRA)
bgra[..., 3] = np.clip(alpha * 255, 0, 255).astype(np.uint8)
cv2.imwrite(out, bgra)
print(f"transparent pixels: {background.mean():.1%}")
