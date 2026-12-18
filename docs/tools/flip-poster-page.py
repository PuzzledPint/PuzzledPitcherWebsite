# Make the poster's page read as a right-hand page: mirror the book (page
# stack moves to the right), then lay the original, unmirrored page interior
# (paper and lettering) back on top, shifted left so it sits on the mirrored page.
import sys, numpy as np, cv2

# Usage: python flip-poster-page.py <source.png> <output.png>
# Needs numpy and opencv-python-headless. The page edges and the kept
# rectangle below fit the 2000 x 2000 "Puzzled Pitcher STD socials.png".
src, out = sys.argv[1], sys.argv[2]
im = cv2.imread(src, cv2.IMREAD_COLOR).astype(np.float32)
H, W = im.shape[:2]
mirrored = im[:, ::-1].copy()

PAGE_LEFT, PAGE_RIGHT = 150, 1985          # top page edges in the original
dx = (W - PAGE_RIGHT) - PAGE_LEFT          # -135: original page -> mirrored page
x0, x1, y0, y1 = 175, 1968, 30, 1930       # page interior to keep, original coords
CORNER = 70                                # leave the curled corners to the mirror

# Shift the whole image, not only the kept part, so the feathered edge of the
# mask blends paper with paper instead of with empty (black) pixels.
shifted = np.empty_like(im)
shifted[:, :W+dx] = im[:, -dx:]
shifted[:, W+dx:] = im[:, -1:]

mask = np.zeros((H, W), np.float32)
mask[y0:y1, x0+dx:x1+dx] = 1
for cy in (y0, y1-CORNER):
    for cx in (x0+dx, x1+dx-CORNER):
        mask[cy:cy+CORNER, cx:cx+CORNER] = 0
mask = cv2.GaussianBlur(mask, (0, 0), 6)[..., None]

result = mirrored*(1-mask) + shifted*mask
cv2.imwrite(out, np.clip(result, 0, 255).astype(np.uint8))
