<?php
// Create uploads folder if missing
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}
$videos = array_filter(scandir('uploads'), function($f) {
    return !in_array($f, ['.', '..']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Video Player & Manipulator</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
    .container { display: flex; flex-wrap: wrap; gap: 20px; }
    video { max-width: 600px; background: #000; border-radius: 8px; }
    .panel { background: white; padding: 15px; border-radius: 8px; width: 300px; }
    input[type=range] { width: 100%; }
    button { margin-top: 8px; padding: 6px 10px; border-radius: 4px; }
  </style>
</head>
<body>
  <h1>🎬 Video Load, Play & Manipulate</h1>

  <div class="container">
    <div>
      <video id="player" controls></video><br>
      <button id="playPause">Play / Pause</button>
      <button id="stopBtn">Stop</button>
      <button id="capture">Capture Frame</button>
      <button id="record">Record 5s Clip</button>
    </div>

    <div class="panel">
      <h3>Upload Video</h3>
      <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="video" accept="video/*" required><br>
        <button type="submit">Upload</button>
      </form>

      <h3>Or Load Uploaded Video</h3>
      <select id="videoSelect">
        <option value="">-- Choose Video --</option>
        <?php foreach ($videos as $v): ?>
          <option value="uploads/<?= htmlspecialchars($v) ?>"><?= htmlspecialchars($v) ?></option>
        <?php endforeach; ?>
      </select>

      <h3>Filters</h3>
      <label>Brightness</label><input id="brightness" type="range" min="0" max="2" step="0.01" value="1">
      <label>Contrast</label><input id="contrast" type="range" min="0" max="2" step="0.01" value="1">
      <label>Saturate</label><input id="saturate" type="range" min="0" max="3" step="0.01" value="1">
      <label>Grayscale</label><input id="grayscale" type="range" min="0" max="1" step="0.01" value="0">
      <label>Rotate</label><input id="rotate" type="range" min="0" max="360" step="1" value="0">
      <label><input id="mirror" type="checkbox"> Mirror Horizontally</label>
    </div>
  </div>

  <canvas id="canvas" style="display:none"></canvas>

  <script src="script.js"></script>
</body>
</html>
