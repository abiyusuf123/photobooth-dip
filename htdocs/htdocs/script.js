// =============================================
// MEMENTO PHOTOBOOTH — CAMERA, AUTO SEQUENCE, EDITOR
// =============================================
const video = document.getElementById("video");
const canvas = document.getElementById("canvas");
const captureButton = document.getElementById("captureButton");
const retakeButton = document.getElementById("retakeButton");
const saveButton = document.getElementById("saveButton");
const statusText = document.getElementById("status");
const cameraMessage = document.getElementById("camera-message");
const countdownOverlay = document.getElementById("countdownOverlay");
const countdownNumber = document.getElementById("countdownNumber");
const shotProgress = document.getElementById("shotProgress");
const editorCard = document.getElementById("editorCard");
const stripPreview = document.getElementById("stripPreview");
const previewCount = document.getElementById("previewCount");
const studioPage = document.getElementById("studioPage");
const emailPage = document.getElementById("emailPage");
const successPage = document.getElementById("successPage");
const emailPreview = document.getElementById("emailPreview");
const emailForm = document.getElementById("emailForm");
const recipientEmailInput = document.getElementById("recipientEmail");
const emailError = document.getElementById("emailError");
const confirmSaveButton = document.getElementById("confirmSaveButton");
const gallery = document.getElementById("gallery");

let cameraStream = null;
let capturedPhotos = [];
let finalPhotoData = null;
let selectedCount = 4;
let isCapturing = false;
let selectedFilter = "none";

const filterPresets = {
  none: "none",
  mono: "grayscale(1)",
  warm: "sepia(.28) saturate(1.18)",
  dream: "brightness(1.08) contrast(.92) saturate(.82)",
  vivid: "saturate(1.35) contrast(1.08)"
};

const sleep = ms => new Promise(resolve => setTimeout(resolve, ms));

async function startCamera() {
  try {
    if (!navigator.mediaDevices?.getUserMedia) {
      throw new Error("Browser tidak mendukung akses kamera.");
    }
    cameraStream = await navigator.mediaDevices.getUserMedia({
      video: { facingMode: "user" }, audio: false
    });
    video.srcObject = cameraStream;
    await video.play();
    cameraMessage.hidden = true;
    captureButton.disabled = false;
    statusText.textContent = "Kamera siap. Atur sesi, lalu mulai berpose.";
  } catch (error) {
    console.error("Kesalahan kamera:", error);
    cameraMessage.hidden = false;
    cameraMessage.textContent = "Kamera tidak dapat diakses. Periksa izin kamera browser.";
    statusText.textContent = "Gagal mengaktifkan kamera: " + error.message;
  }
}

document.querySelectorAll("[data-count]").forEach(button => {
  button.addEventListener("click", () => {
    if (isCapturing) return;
    document.querySelectorAll("[data-count]").forEach(item => item.classList.remove("active"));
    button.classList.add("active");
    selectedCount = Number(button.dataset.count);
    renderMiniStrip();
  });
});

function renderMiniStrip() {
  const miniStrip = document.getElementById("miniStrip");
  miniStrip.innerHTML = "";
  for (let i = 0; i < selectedCount; i++) {
    const frame = document.createElement("div");
    frame.className = "mini-frame";
    frame.textContent = String(i + 1).padStart(2, "0");
    miniStrip.appendChild(frame);
  }
}

function captureFrame() {
  const frame = document.createElement("canvas");
  frame.width = video.videoWidth;
  frame.height = video.videoHeight;
  const ctx = frame.getContext("2d");
  ctx.save();
  ctx.translate(frame.width, 0);
  ctx.scale(-1, 1);
  ctx.drawImage(video, 0, 0, frame.width, frame.height);
  ctx.restore();
  return frame;
}

async function runCountdown(seconds, shotIndex) {
  countdownOverlay.hidden = false;
  shotProgress.textContent = `SHOT ${shotIndex + 1} / ${selectedCount}`;
  for (let value = seconds; value >= 1; value--) {
    countdownNumber.textContent = value;
    countdownNumber.classList.remove("count-pop");
    void countdownNumber.offsetWidth;
    countdownNumber.classList.add("count-pop");
    await sleep(1000);
  }
  countdownNumber.textContent = "✦";
  await sleep(220);
}

async function startPhotoSession() {
  if (isCapturing) return;
  if (!video.videoWidth) {
    statusText.textContent = "Kamera belum siap. Tunggu sebentar.";
    return;
  }

  isCapturing = true;
  capturedPhotos = [];
  const countdownSeconds = Number(document.getElementById("countdownSelect").value);
  captureButton.disabled = true;
  retakeButton.hidden = true;
  document.querySelectorAll("[data-count]").forEach(button => button.disabled = true);
  document.getElementById("countdownSelect").disabled = true;

  try {
    for (let i = 0; i < selectedCount; i++) {
      await runCountdown(countdownSeconds, i);
      capturedPhotos.push(captureFrame());
      statusText.textContent = `Foto ${i + 1} dari ${selectedCount} berhasil diambil.`;
      await sleep(650);
    }
    countdownOverlay.hidden = true;
    showEditor();
  } catch (error) {
    console.error(error);
    countdownOverlay.hidden = true;
    statusText.textContent = "Sesi foto terganggu. Silakan coba lagi.";
    captureButton.disabled = false;
  } finally {
    isCapturing = false;
    document.querySelectorAll("[data-count]").forEach(button => button.disabled = false);
    document.getElementById("countdownSelect").disabled = false;
  }
}

function buildPhotostrip(filterString = "none", brightness = 100, contrast = 100, saturation = 100) {
  if (!capturedPhotos.length) return null;
  const first = capturedPhotos[0];
  const width = 600;
  const frameHeight = Math.round(width * first.height / first.width);
  const padding = 42;
  const gap = 22;
  const footer = 110;
  const output = document.createElement("canvas");
  output.width = width + padding * 2;
  output.height = padding * 2 + capturedPhotos.length * frameHeight + (capturedPhotos.length - 1) * gap + footer;
  const ctx = output.getContext("2d");

  // Background photostrip
  const gradient = ctx.createLinearGradient(0, 0, output.width, output.height);
  gradient.addColorStop(0, "#fff8fc");
  gradient.addColorStop(1, "#f0eaff");
  ctx.fillStyle = gradient;
  ctx.fillRect(0, 0, output.width, output.height);

  capturedPhotos.forEach((photo, index) => {
    const y = padding + index * (frameHeight + gap);
    ctx.save();
    ctx.filter = `${filterPresets[filterString]} brightness(${brightness}%) contrast(${contrast}%) saturate(${saturation}%)`;
    ctx.drawImage(photo, padding, y, width, frameHeight);
    ctx.restore();
    ctx.strokeStyle = "#ffffff";
    ctx.lineWidth = 8;
    ctx.strokeRect(padding, y, width, frameHeight);
  });

  ctx.fillStyle = "#7652ae";
  ctx.textAlign = "center";
  ctx.font = "700 30px Arial";
  ctx.fillText("MEMENTO PHOTOBOOTH  ✳", output.width / 2, output.height - 58);
  ctx.fillStyle = "#8b7d91";
  ctx.font = "18px Arial";
  ctx.fillText("CAPTURE THE NOW • KEEP IT FOREVER", output.width / 2, output.height - 28);
  return output.toDataURL("image/png");
}

function currentEditValues() {
  return {
    filter: selectedFilter,
    brightness: Number(document.getElementById("brightness").value),
    contrast: Number(document.getElementById("contrast").value),
    saturation: Number(document.getElementById("saturation").value)
  };
}

function updateEditedPreview() {
  const values = currentEditValues();
  finalPhotoData = buildPhotostrip(values.filter, values.brightness, values.contrast, values.saturation);
  stripPreview.src = finalPhotoData;
}

function showEditor() {
  editorCard.hidden = false;
  previewCount.textContent = `${capturedPhotos.length} FRAMES`;
  video.hidden = true;
  canvas.hidden = true;
  retakeButton.hidden = false;
  captureButton.hidden = true;
  statusText.textContent = "Sesi selesai! Atur filter dan sentuhan akhir photostrip-mu.";
  updateEditedPreview();
  editorCard.scrollIntoView({ behavior: "smooth", block: "start" });
}

function resetSession() {
  capturedPhotos = [];
  finalPhotoData = null;
  selectedFilter = "none";
  ["brightness", "contrast", "saturation"].forEach(id => {
    document.getElementById(id).value = 100;
    document.getElementById(id + "Value").textContent = "100%";
  });
  document.querySelectorAll(".filter-choice").forEach(button => button.classList.toggle("active", button.dataset.filter === "none"));
  editorCard.hidden = true;
  emailPage.hidden = true;
  successPage.hidden = true;
  studioPage.hidden = false;
  video.hidden = false;
  captureButton.hidden = false;
  captureButton.disabled = !cameraStream;
  retakeButton.hidden = true;
  countdownOverlay.hidden = true;
  statusText.textContent = "Sesi baru siap. Atur jumlah foto dan hitungan mundur.";
  window.scrollTo({ top: 0, behavior: "smooth" });
}

captureButton.addEventListener("click", startPhotoSession);
retakeButton.addEventListener("click", resetSession);

document.querySelectorAll(".filter-choice").forEach(button => {
  button.addEventListener("click", () => {
    selectedFilter = button.dataset.filter;
    document.querySelectorAll(".filter-choice").forEach(item => item.classList.toggle("active", item === button));
    updateEditedPreview();
  });
});

["brightness", "contrast", "saturation"].forEach(id => {
  const input = document.getElementById(id);
  input.addEventListener("input", () => {
    document.getElementById(id + "Value").textContent = input.value + "%";
    updateEditedPreview();
  });
});

document.getElementById("resetEditButton").addEventListener("click", () => {
  selectedFilter = "none";
  document.querySelectorAll(".filter-choice").forEach(button => button.classList.toggle("active", button.dataset.filter === "none"));
  ["brightness", "contrast", "saturation"].forEach(id => {
    document.getElementById(id).value = 100;
    document.getElementById(id + "Value").textContent = "100%";
  });
  updateEditedPreview();
});

saveButton.addEventListener("click", () => {
  if (!finalPhotoData) return;
  emailPreview.src = finalPhotoData;
  studioPage.hidden = true;
  emailPage.hidden = false;
  emailError.textContent = "";
  window.scrollTo({ top: 0, behavior: "smooth" });
  setTimeout(() => recipientEmailInput.focus(), 250);
});

document.getElementById("backToEditor").addEventListener("click", () => {
  emailPage.hidden = true;
  studioPage.hidden = false;
  editorCard.hidden = false;
  editorCard.scrollIntoView({ behavior: "smooth" });
});

emailForm.addEventListener("submit", async event => {
  event.preventDefault();
  const recipientEmail = recipientEmailInput.value.trim();
  if (!recipientEmailInput.checkValidity()) {
    recipientEmailInput.reportValidity();
    return;
  }
  if (!finalPhotoData) {
    emailError.textContent = "Photostrip tidak ditemukan. Silakan ulangi sesi foto.";
    return;
  }

  confirmSaveButton.disabled = true;
  confirmSaveButton.innerHTML = "Menyimpan foto...";
  emailError.textContent = "";

  try {
    const response = await fetch("api/save_photo.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ image: finalPhotoData, recipient_email: recipientEmail })
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(result.message || "Gagal menyimpan foto.");

    emailPage.hidden = true;
    successPage.hidden = false;
    document.getElementById("successMessage").textContent =
      result.n8n_sent === false
        ? `Foto tersimpan, tetapi pengiriman email mungkin tertunda. Periksa kembali ${recipientEmail}.`
        : `Photostrip berhasil disimpan. Tautan foto dikirim ke ${recipientEmail}.`;
    await loadGallery();
    window.scrollTo({ top: 0, behavior: "smooth" });
  } catch (error) {
    console.error("Kesalahan penyimpanan:", error);
    emailError.textContent = error.message;
  } finally {
    confirmSaveButton.disabled = false;
    confirmSaveButton.innerHTML = 'Simpan & kirim foto <span>→</span>';
  }
});

document.getElementById("newSessionButton").addEventListener("click", resetSession);

async function loadGallery() {
  gallery.innerHTML = '<p class="empty-gallery">Memuat galeri...</p>';
  try {
    const response = await fetch("api/get_photo.php");
    if (!response.ok) throw new Error("Server gagal mengambil data foto.");
    const result = await response.json();
    if (!result.success) throw new Error(result.message || "Gagal memuat galeri.");
    if (!result.photos?.length) {
      gallery.innerHTML = '<p class="empty-gallery">Belum ada foto tersimpan.</p>';
      return;
    }
    gallery.innerHTML = "";
    result.photos.slice(0, 4).forEach(photo => {
      const item = document.createElement("div");
      item.className = "gallery-item";
      const img = document.createElement("img");
      img.src = "uploads/" + encodeURIComponent(photo.filename);
      img.alt = "Photostrip tersimpan";
      img.loading = "lazy";
      const meta = document.createElement("div");
      meta.className = "gallery-meta";
      const title = document.createElement("strong");
      title.textContent = "Memory #" + photo.id;
      const date = document.createElement("small");
      date.textContent = photo.created_at;
      meta.append(title, date);
      item.append(img, meta);
      gallery.appendChild(item);
    });
  } catch (error) {
    console.error("Kesalahan galeri:", error);
    gallery.innerHTML = '<p class="empty-gallery">Galeri belum dapat dimuat.</p>';
  }
}

window.addEventListener("beforeunload", () => {
  if (cameraStream) cameraStream.getTracks().forEach(track => track.stop());
});

document.addEventListener("DOMContentLoaded", () => {
  renderMiniStrip();
  startCamera();
  loadGallery();
});
