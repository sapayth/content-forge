# DESCRIPTION: Draws the WordPress.org banner (1544x500 and 772x250) into .wordpress-org/. Run: python3 scripts/banner.py
# DESCRIPTION: Needs Pillow and the macOS system font. Drawn at 2x, then downsampled for smooth edges.

from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont

OUT = Path(__file__).resolve().parent.parent / '.wordpress-org'
S = 2
W, H = 1544, 500
SLATE, DEEP, LIME, GREEN = '#334155', '#0f172a', '#95be46', '#557e36'
WHITE, INK, MUTED, LINE = '#ffffff', '#1e293b', '#cbd5e1', '#e2e8f0'


def font(size, weight):
    f = ImageFont.truetype('/System/Library/Fonts/SFNS.ttf', size * S)
    f.set_variation_by_name(weight)
    return f


def box(*xywh):
    x, y, w, h = xywh
    return [x * S, y * S, (x + w) * S, (y + h) * S]


def rect(d, x, y, w, h, r, fill):
    d.rounded_rectangle(box(x, y, w, h), r * S, fill=fill)


def text(d, x, y, value, size, weight, fill):
    d.text((x * S, y * S), value, font=font(size, weight), fill=fill)


def background():
    # Diagonal gradient from the icon's slate into near-black.
    ramp = Image.linear_gradient('L').rotate(45, expand=True).crop((90, 90, 272, 272))
    ramp = ramp.resize((W * S, H * S))
    return Image.composite(Image.new('RGB', ramp.size, DEEP), Image.new('RGB', ramp.size, SLATE), ramp).convert('RGBA')


def card(canvas, x, y, title, kind):
    w, h = 268, 176
    shadow = Image.new('RGBA', canvas.size)
    rect(ImageDraw.Draw(shadow), x, y + 14, w, h, 18, (2, 6, 23, 130))
    canvas.alpha_composite(shadow.filter(ImageFilter.GaussianBlur(18 * S)))
    d = ImageDraw.Draw(canvas)
    rect(d, x, y, w, h, 18, WHITE)
    text(d, x + 22, y + 20, title, 19, 'Bold', INK)
    rect(d, x + w - 44, y + 24, 22, 14, 7, LIME)

    if kind == 'post':
        rect(d, x + 22, y + 60, w - 44, 52, 10, '#e8f2d4')
        d.polygon([(px * S, py * S) for px, py in [(x + 40, y + 112), (x + 80, y + 74), (x + 120, y + 112)]], fill=LIME)
        d.polygon([(px * S, py * S) for px, py in [(x + 95, y + 112), (x + 125, y + 86), (x + 155, y + 112)]], fill=GREEN)
        rect(d, x + 22, y + 128, w - 60, 10, 5, LINE)
        rect(d, x + 22, y + 148, w - 120, 10, 5, LINE)
    elif kind == 'product':
        rect(d, x + 22, y + 60, 90, 92, 10, '#e8f2d4')
        rect(d, x + 47, y + 88, 40, 44, 6, GREEN)
        rect(d, x + 128, y + 68, 112, 10, 5, LINE)
        rect(d, x + 128, y + 88, 80, 10, 5, LINE)
        text(d, x + 128, y + 114, '$24.00', 22, 'Bold', GREEN)
    elif kind == 'users':
        for i, (colour, width) in enumerate([(LIME, 150), (SLATE, 120), (GREEN, 170)]):
            top = y + 60 + i * 34
            d.ellipse(box(x + 22, top, 24, 24), fill=colour)
            rect(d, x + 58, top + 7, width, 10, 5, LINE)
    else:
        for indent, top in [(0, 60), (34, 108)]:
            rect(d, x + 22 + indent, y + top, w - 44 - indent, 40, 12, '#f1f5f9')
            d.ellipse(box(x + 32 + indent, y + top + 10, 20, 20), fill=LIME if indent else GREEN)
            rect(d, x + 62 + indent, y + top + 15, 110, 10, 5, MUTED)


canvas = background()
d = ImageDraw.Draw(canvas)

rect(d, 96, 98, 10, 28, 5, LIME)
text(d, 120, 98, 'Content Forge', 28, 'Semibold', LIME)
text(d, 92, 150, 'Fill your WordPress', 66, 'Bold', WHITE)
text(d, 92, 230, 'site in seconds.', 66, 'Bold', WHITE)
text(d, 96, 340, 'Dummy posts, products, users, comments and terms.', 27, 'Regular', MUTED)
text(d, 96, 378, 'No API key needed. AI when you want it.', 27, 'Regular', MUTED)

card(canvas, 884, 56, 'Posts & pages', 'post')
card(canvas, 1180, 90, 'Products', 'product')
card(canvas, 884, 260, 'Users', 'users')
card(canvas, 1180, 294, 'Comments', 'comments')

for width in (W, W // 2):
    height = H * width // W
    canvas.convert('RGB').resize((width, height), Image.LANCZOS).save(OUT / f'banner-{width}x{height}.png', optimize=True)
    print(f'banner-{width}x{height}.png')
