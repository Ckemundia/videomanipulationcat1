const player = document.getElementById('player');
const videoSelect = document.getElementById('videoSelect');
const playPause = document.getElementById('playPause');
const stopBtn = document.getElementById('stopBtn');
const capture = document.getElementById('capture');
const record = document.getElementById('record');
const canvas = document.getElementById('canvas');

// Filters
const filters = {
    brightness: document.getElementById('brightness'),
    contrast: document.getElementById('contrast'),
    saturate: document.getElementById('saturate'),
    grayscale: document.getElementById('grayscale'),
    rotate: document.getElementById('rotate'),
    mirror: document.getElementById('mirror')
};

function applyFilters() {
    player.style.filter = `
    brightness(${filters.brightness.value})
    contrast(${filters.contrast.value})
    saturate(${filters.saturate.value})
    grayscale(${filters.grayscale.value})
  `;
    const mirror = filters.mirror.checked ? 'scaleX(-1)' : 'scaleX(1)';
    player.style.transform = `${mirror} rotate(${filters.rotate.value}deg)`;
}

Object.values(filters).forEach(f => f.addEventListener('input', applyFilters));

// Load selected video
videoSelect.addEventListener('change', () => {
    if (videoSelect.value) {
        player.src = videoSelect.value;
        player.play();
    }
});

// Controls
playPause.onclick = () => player.paused ? player.play() : player.pause();
stopBtn.onclick = () => { player.pause(); player.currentTime = 0; };

// Capture frame
capture.onclick = () => {
    const w = player.videoWidth, h = player.videoHeight;
    canvas.width = w; canvas.height = h;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(player, 0, 0, w, h);
    canvas.toBlob(blob => {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = 'frame.png'; a.click();
    });
};

// Record 5s clip
record.onclick = () => {
    const stream = player.captureStream();
    const recorder = new MediaRecorder(stream);
    const chunks = [];
    recorder.ondataavailable = e => chunks.push(e.data);
    recorder.onstop = () => {
        const blob = new Blob(chunks, { type: 'video/webm' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = 'clip.webm'; a.click();
    };
    recorder.start();
    setTimeout(() => recorder.stop(), 5000);
};

applyFilters();
