"""Generate the Windows/browser icon for the Visit Aikbukak mountain logo."""
import math
import struct
import zlib
from pathlib import Path


def inside(x, y, points):
    result = False
    j = len(points) - 1
    for i in range(len(points)):
        ax, ay = points[i]
        bx, by = points[j]
        if (ay > y) != (by > y) and x < (bx - ax) * (y - ay) / (by - ay) + ax:
            result = not result
        j = i
    return result


def color_at(x, y):
    radius = math.hypot(x - 32, y - 32)
    if radius > 32:
        return (0, 0, 0, 0)
    if radius > 30:
        return (211, 237, 223, 255)
    t = min(1, max(0, (x + y) / 128))
    color = tuple(round(a + (b - a) * t) for a, b in zip((22, 123, 120), (18, 75, 104)))
    if math.hypot(x - 42, y - 20) < 6:
        color = (245, 198, 109)
    if inside(x, y, [(8, 37), (24, 17), (33, 29), (39, 23), (56, 39)]):
        color = (213, 234, 213)
    if inside(x, y, [(17, 34), (24, 17), (33, 29), (27, 26), (24, 30), (21, 27)]):
        color = (255, 255, 255)
    for baseline, left, right in [(39, 8, 56), (46, 10, 54)]:
        wave = baseline - 2.4 * math.sin((x - left) * math.pi / 12)
        if left <= x <= right and abs(y - wave) < 1.5:
            color = (141, 219, 211)
    return (*color, 255)


def chunk(kind, data):
    return struct.pack(">I", len(data)) + kind + data + struct.pack(">I", zlib.crc32(kind + data) & 0xffffffff)


def png(size):
    rows = bytearray()
    samples = 3
    for y in range(size):
        rows.append(0)
        for x in range(size):
            values = [color_at((x + (sx + .5) / samples) * 64 / size,
                               (y + (sy + .5) / samples) * 64 / size)
                      for sy in range(samples) for sx in range(samples)]
            opaque = [v for v in values if v[3]]
            rgb = [round(sum(v[c] for v in opaque) / len(opaque)) if opaque else 0 for c in range(3)]
            rows.extend([*rgb, round(255 * len(opaque) / len(values))])
    return (b"\x89PNG\r\n\x1a\n" + chunk(b"IHDR", struct.pack(">IIBBBBB", size, size, 8, 6, 0, 0, 0))
            + chunk(b"IDAT", zlib.compress(rows)) + chunk(b"IEND", b""))


sizes = [16, 32, 48, 64]
images = [png(size) for size in sizes]
offset = 6 + 16 * len(sizes)
entries = bytearray()
for size, image in zip(sizes, images):
    entries.extend(struct.pack("<BBBBHHII", size, size, 0, 0, 1, 32, len(image), offset))
    offset += len(image)
Path(__file__).resolve().parents[1].joinpath("favicon.ico").write_bytes(
    struct.pack("<HHH", 0, 1, len(sizes)) + entries + b"".join(images))
