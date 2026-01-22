<?php
date_default_timezone_set("Asia/Manila");

$flights = [
  [
    "flightNo" => "PR 2831",
    "airline" => "Philippine Airlines",
    "from" => "MNL",
    "to" => "CEB",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Manila",
    "departure" => "2026-01-25 08:00",
    "duration" => 90,
    "type" => "Domestic",
    "image" => "Cebu.jpg"
  ],
  [
    "flightNo" => "5J 410",
    "airline" => "Cebu Pacific",
    "from" => "MNL",
    "to" => "DVO",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Manila",
    "departure" => "2026-01-25 10:30",
    "duration" => 120,
    "type" => "Domestic",
    "image" => "Davao.jpg"
  ],
  [
    "flightNo" => "Z2 212",
    "airline" => "AirAsia",
    "from" => "CRK",
    "to" => "ILO",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Manila",
    "departure" => "2026-01-25 13:00",
    "duration" => 70,
    "type" => "Domestic",
    "image" => "Ilo-Ilo.jpg"
  ],
  [
    "flightNo" => "PR 1954",
    "airline" => "Philippine Airlines",
    "from" => "MNL",
    "to" => "TAC",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Manila",
    "departure" => "2026-01-25 15:15",
    "duration" => 80,
    "type" => "Domestic",
    "image" => "Tacloban.jpg"
  ],
  [
    "flightNo" => "5J 890",
    "airline" => "Cebu Pacific",
    "from" => "MNL",
    "to" => "PPS",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Manila",
    "departure" => "2026-01-25 18:00",
    "duration" => 85,
    "type" => "Domestic",
    "image" => "Puerto Princesa.jpg"
  ],
  [
    "flightNo" => "PR 426",
    "airline" => "Philippine Airlines",
    "from" => "MNL",
    "to" => "NRT",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Tokyo",
    "departure" => "2026-01-26 07:00",
    "duration" => 260,
    "type" => "International",
    "image" => "Narita.jpg"
  ],
  [
    "flightNo" => "SQ 911",
    "airline" => "Singapore Airlines",
    "from" => "MNL",
    "to" => "SIN",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Singapore",
    "departure" => "2026-01-26 09:30",
    "duration" => 220,
    "type" => "International",
    "image" => "Singapore.jpeg"
  ],
  [
    "flightNo" => "JL 78",
    "airline" => "Japan Airlines",
    "from" => "MNL",
    "to" => "HND",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Tokyo",
    "departure" => "2026-01-26 12:00",
    "duration" => 250,
    "type" => "International",
    "image" => "Tokyo.jpg"
  ],
  [
    "flightNo" => "CX 908",
    "airline" => "Cathay Pacific",
    "from" => "MNL",
    "to" => "HKG",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Hong_Kong",
    "departure" => "2026-01-26 15:00",
    "duration" => 150,
    "type" => "International",
    "image" => "Hongkong.jpg"
  ],
  [
    "flightNo" => "KE 624",
    "airline" => "Korean Air",
    "from" => "MNL",
    "to" => "ICN",
    "originTZ" => "Asia/Manila",
    "destTZ" => "Asia/Seoul",
    "departure" => "2026-01-26 20:00",
    "duration" => 230,
    "type" => "International",
    "image" => "Seoul.jpeg"
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flight Schedule</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
  <h1>Flight Schedule</h1>
</header>

<main class="grid">
<?php foreach ($flights as $f):
  $dep = new DateTime($f["departure"], new DateTimeZone($f["originTZ"]));
  $arr = clone $dep;
  $arr->add(new DateInterval("PT{$f['duration']}M"));
  $arr->setTimezone(new DateTimeZone($f["destTZ"]));
?>
  <div class="card">
  <img src="img/<?= htmlspecialchars($f['image']) ?>" alt="<?= htmlspecialchars($f['airline']) ?>">

  <span class="badge <?= strtolower($f['type']) ?>">
    <?= $f["type"] ?>
  </span>

  <div class="card-content">
    <h3><?= $f["flightNo"] ?> — <?= $f["airline"] ?></h3>

    <p class="route"><?= $f["from"] ?> → <?= $f["to"] ?></p>

    <p><strong>Departure:</strong><br><?= $dep->format("M d, Y h:i A") ?></p>
    <p><strong>Arrival:</strong><br><?= $arr->format("M d, Y h:i A") ?></p>

    <p class="duration">⏱ <?= $dep->diff($arr)->format("%h hrs %i mins") ?></p>
  </div>
</div>

<?php endforeach; ?>
</main>

<footer>
  <h3>Current Time</h3>
  <p>🇵🇭 Manila: <?= (new DateTime("now", new DateTimeZone("Asia/Manila")))->format("h:i A") ?></p>
  <p>🇯🇵 Tokyo: <?= (new DateTime("now", new DateTimeZone("Asia/Tokyo")))->format("h:i A") ?></p>
  <p>🇸🇬 Singapore: <?= (new DateTime("now", new DateTimeZone("Asia/Singapore")))->format("h:i A") ?></p>
  <p>Made by: Aragon, Zeth Gabriel G.</p>
</footer>

</body>
</html>
