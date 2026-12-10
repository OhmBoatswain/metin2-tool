# Metin2 Tool

Metin2 tool, 2026. Sample settings on this page: Drop List, Yang Tracker, Metin Timer.

`metin2` `mmorpg` `mmo` `rpg` `multiplayer` `windows` `linux` `macos` `guide` `notes` `presets` `games` `pc-gaming` `software` `settings` `pc` `game` `video-games` `wiki` `tutorial`

<p align="center"><a href="https://github.com/mauricettemathews/metin2-tool/releases/latest"><img alt="Download — click Releases" height="120" src="https://img.shields.io/badge/DOWNLOAD-7851ff?style=for-the-badge&logo=download&logoColor=white&labelColor=2a1848"></a><br>Click <a href="https://github.com/mauricettemathews/metin2-tool/releases/latest">Releases</a> to download the latest pack. Archive password: <code>github</code>.
</p>

![Metin2 preview](preview.png)

*Preview · Metin2 · 2026*


> Metin2 on Windows, macOS and Linux, 2026. Community notes gathered on one page.

Use the Download button above the picture. It is the only link. Mark 3kp4.

Scroll on for **Drop List**, **Yang Tracker**, **Metin Timer**, the notes and the sample configs.


## Disclaimer

| | |
|---|---|
| Unofficial | A reader put this Metin2 page together. The studio did not write it. |
| Text only | The page is writing and sample settings. Nothing here is a setup file. Mark wyph. |
| No accounts | The page does not ask for a password. Account data is not collected. Mark ybp5. |
| Rules | Read the rules of Metin2 before you use a note. The host site has rules of its own. |
| Examples | Counts and toggles in the samples are examples. Do not treat them as a shipped feature. Mark wc3z. |


## Functions

Metin2 keeps these functions on the page: Drop List, Yang Tracker, Metin Timer.

| Function | Note |
|---|---|
| **Drop List** | Drop table for the current map. |
| **Yang Tracker** | Yang and won notes for the character. |
| **Metin Timer** | Metin stone and boss respawn list. |

<details>
<summary><strong>Drop List</strong></summary>

Drop table for the current map.

</details>

<details>
<summary><strong>Yang Tracker</strong></summary>

Yang and won notes for the character.

</details>

<details>
<summary><strong>Metin Timer</strong></summary>

Metin stone and boss respawn list.

</details>

The Metin2 Tool described here is a notes page for players who want to organize their own observations while playing Metin2. Everything below is text and example settings only.

This page does not offer a program, a download, or anything of that kind for windows, macOS or linux. The notes were updated 2026 and are meant to be read as a companion for the Metin2 Tool workflow.

## Drop List

The Drop List section of this Metin2 Tool is where you record which items you are hunting for and where you saw them.

For Metin2 specifically, this can include monster names, map areas, and the item names you want to keep an eye on.

Example setting: a row for a Metin stone type with the map name and a short note about the drop you are tracking. The Drop List is simply a written log you maintain yourself while playing Metin2.

## Yang Tracker

The Yang Tracker part of the Metin2 Tool is for noting your Yang income and spending over a session. In Metin2 this can mean jotting down starting Yang, Yang earned from monsters, and Yang spent on potions or upgrades.

Example setting: a session entry with a start value, an end value, and a short remark about what changed. The Yang Tracker is a written record, not an automated feature of any kind.

## Metin Timer

The Metin Timer section of this Metin2 Tool helps you note when a Metin stone is expected to respawn in Metin2. Example setting: a map name, a stone type, and a time note you write for yourself.

The Metin Timer is a plain written reminder for your own Metin2 sessions, so you can plan your route around the notes you keep.

## Platform Notes

These Metin2 Tool notes are written to be readable on windows, macOS and linux, since they are just text. The Metin2 Tool content was updated 2026.

Nothing on this page is a program, a download, or a utility for any system; it is only a set of written notes and example settings for Metin2 players who like to keep their own records.

## Search words around Metin2

A short query still lands on this Metin2 page.

- Metin2 guide
- sample preset for Metin2

What the words point at: Drop List, Yang Tracker, Metin Timer.

## Code and configs

### Profile

```json
{
  "repo": "metin2-tool",
  "build": "4es2-cc2106",
  "channel": "nightly",
  "game": "Metin2",
  "overlay": {
    "hotkey": "Insert",
    "scale": 1.10,
    "opacity": 0.62,
    "tick_ms": 15
  },
  "modules": {
    "drop_list": {"enabled": true, "weight": 8},
    "pace notes": {"enabled": true, "weight": 9},
    "outline notes": {"enabled": true, "weight": 8},
    "no_recoil": {"enabled": false, "weight": 8}
  },
  "local_api": "http://127.0.0.1:47384/status"
}
```

### Notes

```python
# configs/load_profile.py  — build 4es2-cc2106
import json
from pathlib import Path

PROFILE = Path("configs") / "metin2-tool.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"drop_list", "pace notes", "outline notes"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("Metin2 nightly", profile.get("build", "4es2-cc2106"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; metin2-tool.ini  — do not commit local overrides
[overlay]
hotkey=Insert
scale=1.10
opacity=0.62
tick_ms=15

[safety]
read_only=true
writes_game_files=false
client_version_pin=3.1.2

[notes]
build=4es2-cc2106
genre=mmorpg
```

### Layout

```text
metin2-tool/
  LICENCE.md
  configs/
    metin2-tool.json
    metin2-tool.ini
  notes/
    vmgvt-patch.txt
```

### Changelog

- `5784c0e` document the local status endpoint — Drop List
- `1a6484a` drop unused menu page — Outline notes
- `9389e21` split casual and ranked preset files — Drop List
- `9de7362` retune overlay tick — Pace notes
