---
 
# ⏱️ PlayTime – Automatic Playtime Tracker for PocketMine-MP

**PlayTime** is a minimalist plugin for PocketMine-MP that automatically tracks the total time each player spends online. It requires no commands or configuration: just install it and it starts tracking.

---

## ⚙️ How it works

* Activates on `PlayerJoinEvent`.
* Adds one second to the player’s counter every second online.
* Automatically saves data in `plugin_data/PlayTime/playtime.json`.
* Completely passive and transparent: no visible commands required.

---

## 📁 Data structure

The `playtime.json` file stores playtime in seconds per player:

```json
{
    "Steve": 3600,
    "Alex": 125
}
```

---

## 🧠 Suggested usage

Use this plugin as a base for:

* Time-based rewards systems.
* Automatic rank upgrades based on hours played.
* Internal server statistics.

Example of integration:

```php
$time = $playTimeAPI->getPlayTime($playerName); // Returns seconds
if ($time >= 7200) {
    // Grant a rank for 2 hours of playtime
}
```

---

## 📦 Installation

* Clone or download the repository.
* Place the plugin in the `plugins/` folder of your PocketMine server.
* Restart the server. Done!

---

## 🧩 API

Access player playtime from other plugins:

```php
use shadow\Loader;

$playtimeData = Loader::getInstance()->getPlayTimeData();
$secondsPlayed = $playtimeData['playTime'];
```

---

## 👨‍💻 Author

Developed by ! </404_SHADOW×>
Optimized for efficiency, discretion, and full control.

---

## 📄 License

MIT License

---