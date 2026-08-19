# Paddock Brand Assets

Identity: the **start lights bar** (three lamps, one lit) — racing grid meets health checks.
Wordmark set in Chakra Petch (SIL OFL), outlined to paths (no font dependency).

## Naming

`paddock-{asset}-[{detail}-]{mode}-{accent}[-{size}].{ext}`

| Part     | Values            | Meaning                                            |
|----------|-------------------|----------------------------------------------------|
| `asset`  | `logo`, `icon`, `favicon` | stacked wordmark+lights / lights bar alone / ico |
| `detail` | `hd`, `ld`        | logos only — `hd` fine strokes (>= 256px), `ld` thickened & tightened for small sizes |
| `mode`   | `light`, `dark`   | ink for light backgrounds / off-white for dark ones |
| `accent` | `red`, `green`    | racing red `#C2202E` / checks green `#1E9E5A`       |
| `size`   | px                | raster width (logos) or square size (icons)         |

## Contents

- `logo/svg` — 8 masters (hd/ld x light/dark x red/green), vector paths only
- `logo/png` — hd at 512/1024/2048, ld at 256/512, transparent
- `logo/jpg` — hd 1024 on solid background (white / `#171411`)
- `icon/svg` — 4 masters (light/dark x red/green), 24x24 grid
- `icon/png` — 16 / 24 / 32 / 48 / 64 / 128 / 256 / 512
- `favicon` — multi-size `.ico` (16-64, red & green) + 16/32 png

Default pick: `red` accent, `light` mode. Colors: ink `#1A1712`, off-white `#F5F2EC`.
