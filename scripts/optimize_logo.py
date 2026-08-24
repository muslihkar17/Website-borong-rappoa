from PIL import Image
import os, time

src = os.path.join('public', 'images', 'logo.png')
if not os.path.exists(src):
    print('File not found:', src)
    raise SystemExit(1)

# Backup
stamp = time.strftime('%Y%m%d%H%M%S')
backup = os.path.join('public', 'images', f'logo_backup_{stamp}.png')
if not os.path.exists(backup):
    os.rename(src, backup)
    print('Backup created:', backup)
else:
    print('Backup exists:', backup)

# Load original
img = Image.open(backup).convert('RGBA')
orig_size = os.path.getsize(backup)
print('Original size:', orig_size, 'bytes')

# Target range
min_size = 50 * 1024
max_size = 150 * 1024

best_path = None
best_size = orig_size

# Try combinations of widths and quantize palettes
widths = [1024, 800, 640, 512, 400, 320, 256, 200, 160]
quant_levels = [None, 256, 128, 64, 32]

for w in widths:
    h = int(img.height * (w / img.width))
    resized = img.resize((w, h), Image.LANCZOS)
    for q in quant_levels:
        trial = resized
        out_path = os.path.join('public', 'images', 'logo_tmp.png')
        try:
            if q is None:
                # Save RGBA PNG with optimization
                trial.save(out_path, format='PNG', optimize=True)
            else:
                # Convert to P mode (palette) which reduces size
                p = trial.convert('RGBA').convert('P', palette=Image.ADAPTIVE, colors=q)
                p.save(out_path, format='PNG', optimize=True)
        except Exception as e:
            print('Save error:', e)
            continue
        s = os.path.getsize(out_path)
        print(f'Tried {w}px, colors={q}: {s} bytes')
        if min_size <= s <= max_size:
            # success: move tmp to final
            os.replace(out_path, src)
            print('Optimized image saved to', src)
            print('Final size:', s, 'bytes')
            best_path = src
            best_size = s
            raise SystemExit(0)
        # track best candidate under max_size or smallest over
        if s <= max_size and s < best_size:
            best_size = s
            best_path = out_path
        elif s < best_size:
            best_size = s
            best_path = out_path

# If not found exact range, use best candidate
if best_path and os.path.exists(best_path):
    os.replace(best_path, src)
    print('Saved best-attempt to', src)
    print('Final size:', os.path.getsize(src), 'bytes')
else:
    # fallback: restore original
    os.rename(backup, src)
    print('Could not optimize to desired range; original restored.')
