# 🎬 KathaFrame

**Plan every scene. Prepare every shot. Organize every production.**

KathaFrame is a web-based pre-production planner for student filmmakers, freelance videographers, photographers, and independent content creators. It keeps storyboards, shot plans, schedules, locations, weather, equipment, and crew in one workspace instead of scattered spreadsheets and notes.

> KathaFrame focuses on **pre-production only**. It is not a video editor.

## Features

| Module | What it does |
|---|---|
| **Storyboard & Shot Planner** | Scenes and shots with shot type, camera angle, movement, lens, aperture, lighting, duration, and notes |
| **Location & Weather** | Pin locations on an OpenStreetMap map, show 5-day forecasts for scheduled scenes, approximate golden hour, rain warnings, and clearer-day suggestions |
| **Call Sheet** | Read-only, shareable call sheet per shooting date with scenes, shots, talent, crew, and equipment checklist |
| **Audio Timeline** | Upload music, view the waveform, mark beats and cues, compare total planned shot time against audio length |
| **Equipment Manager** | Inventory of cameras, lenses, lights, props, and costumes, with availability and scene reservation |
| **Talent & Crew** | Track who is on the production and whether they are ready |
| **Readiness Dashboard** | Scene status chart, readiness percentages, list of incomplete requirements, printable summary |

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5
- **Backend:** PHP 8 (PDO)
- **Database:** MySQL / MariaDB
- **Libraries (via CDN):** Leaflet + OpenStreetMap, WaveSurfer.js, Chart.js
- **API:** OpenWeather 5-day forecast

## Installation (XAMPP on Windows)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** in the Control Panel.
2. Copy this folder to `C:\xampp\htdocs\kathaframe`. `index.php` must sit directly inside it.
3. Open `http://localhost/phpmyadmin`, go to **Import**, choose `schema.sql`, and click **Import**. This creates the `kathaframe` database and its tables.
4. Copy `config.sample.php` and rename the copy to `config.php`.
5. Open `config.php` and set your OpenWeather key:
   ```php
   const OWM_KEY='your_key_here';
   ```
   Get a free key at [openweathermap.org](https://openweathermap.org/api). A new key can take a few hours to activate.
6. Open `http://localhost/kathaframe/` in your browser.

An internet connection is needed because Bootstrap, the map, charts, and waveform libraries load from CDNs.

## How to Use

1. **Location & Weather:** click the map, enter a name, and add the location.
2. **Storyboard:** add scenes (with location and date), then add shots to each scene.
3. **Equipment** and **Talent & Crew:** add items and people, then reserve equipment for scenes.
4. **Audio Timeline:** load a song and mark cues at the beats.
5. **Dashboard:** check readiness and fix the items listed as incomplete.
6. **Call sheet:** open `call.php?date=YYYY-MM-DD` and share the link with the team.

## Project Structure

```
kathaframe/
├── index.php          # Main interface (tabs and all modules)
├── api.php            # JSON CRUD API + OpenWeather proxy
├── call.php           # Read-only shareable call sheet
├── config.php         # Local settings (not committed)
├── config.sample.php  # Settings template
└── schema.sql         # Database structure
```

## Database Tables

`locations`, `scenes`, `shots`, `equipment`, `crew`, `cues`

## Known Limitations

- No login system. Do not expose it to the public internet without adding authentication.
- Drag-and-drop cards and reference image uploads are not implemented yet.
- Equipment can be reserved for one scene at a time.
- Golden hour uses the current day's sunrise and sunset, so it is approximate for other dates.
- Forecasts cover only the next 5 days.

## Roadmap

- [ ] FullCalendar schedule view
- [ ] Reference and continuity image uploads
- [ ] Production budget estimator
- [ ] Scene dependency tracker
- [ ] User accounts and roles

## Author

Phol Jamel A. Cardinoza· BSIS · Laguna State Polytechnic University Siniloan Host Campus
