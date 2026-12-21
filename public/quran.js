const API = "https://api.quran.com/api/v4";

// DOM
const reciterSelect = document.getElementById("reciterSelect");
const searchInput = document.getElementById("searchInput");
const sortBtn = document.getElementById("sortBtn");
const randomBtn = document.getElementById("randomBtn");
const highlight = document.getElementById("highlight");
const statusMessage = document.getElementById("statusMessage");
const trackCount = document.getElementById("trackCount");
const tracksContainer = document.getElementById("tracksContainer");

// Données
let chapters = [];
let reciters = [];
let audioMap = {};        // { chapterId: url } pour le récitant courant
let currentList = [];     // liste affichée (recherche / tri)
let requestToken = 0;     // évite les réponses périmées si on change vite de récitant

function setStatus(msg, isError = false) {
  statusMessage.textContent = msg;
  statusMessage.className = isError ? "error" : "";
}

// ---------- API ----------
async function loadChapters() {
  const response = await fetch(`${API}/chapters?language=fr`);
  if (!response.ok) throw new Error("Erreur HTTP sourates : " + response.status);
  const data = await response.json();
  return data.chapters;
}

async function loadReciters() {
  const response = await fetch(`${API}/resources/recitations?language=fr`);
  if (!response.ok) throw new Error("Erreur HTTP récitants : " + response.status);
  const data = await response.json();
  return data.recitations;
}

async function loadAudio(reciterId, chapterId) {
  const response = await fetch(`${API}/chapter_recitations/${reciterId}/${chapterId}`);
  if (!response.ok) throw new Error("Erreur de récupération audio");
  const data = await response.json();
  return data.audio_file;
}

// Normalise l'URL audio (parfois relative)
function getAudioUrl(audioFile) {
  const url = audioFile && audioFile.audio_url;
  if (!url) return null;
  return url.startsWith("http") ? url : "https://verses.quran.com/" + url;
}

// Charge l'audio des 114 sourates par lots (limite les requêtes parallèles)
async function loadAllAudio(reciterId) {
  const token = ++requestToken;
  audioMap = {};
  renderTracks(currentList);
  const BATCH = 10;
  for (let i = 0; i < chapters.length; i += BATCH) {
    const batch = chapters.slice(i, i + BATCH);
    setStatus(`Chargement audio... ${Math.min(i + BATCH, chapters.length)}/${chapters.length}`);
    const results = await Promise.all(batch.map(async ch => {
      try { return [ch.id, getAudioUrl(await loadAudio(reciterId, ch.id))]; }
      catch { return [ch.id, null]; }   // sourate sans audio
    }));
    if (token !== requestToken) return;  // récitant changé entre-temps
    results.forEach(([id, url]) => { if (url) audioMap[id] = url; });
    renderTracks(currentList);
  }
  setStatus("");
}

// ---------- Affichage ----------
function createCard(chapter) {
  const card = document.createElement("div");
  card.className = "track-card";
  const { id, name_simple, name_arabic, verses_count } = chapter;

  card.innerHTML = `
    <span class="num">Sourate ${id}</span>
    <h3></h3>
    <div class="ar"></div>
    <p>${verses_count} versets</p>`;
  card.querySelector("h3").textContent = name_simple;
  card.querySelector(".ar").textContent = name_arabic || "";

  if (audioMap[id]) {
    const audio = document.createElement("audio");
    audio.controls = true;
    audio.preload = "none";
    const source = document.createElement("source");
    source.src = audioMap[id];
    source.type = "audio/mpeg";
    audio.appendChild(source);
    audio.append("Votre navigateur ne prend pas en charge la lecture audio.");
    card.appendChild(audio);
  } else {
    const msg = document.createElement("span");
    msg.className = "no-audio";
    msg.textContent = "Audio non disponible";
    card.appendChild(msg);
  }
  return card;
}

function renderTracks(list) {
  currentList = list;
  tracksContainer.innerHTML = "";
  list.forEach(ch => tracksContainer.appendChild(createCard(ch)));
  trackCount.textContent = `${list.length} sourate(s) affichée(s)`;
}

function populateReciters(list) {
  reciterSelect.innerHTML = "";
  list.forEach(r => {
    const option = document.createElement("option");
    option.value = r.id;
    const style = r.style ? ` (${r.style})` : "";
    option.textContent = r.reciter_name + style;
    reciterSelect.appendChild(option);
  });
}

// ---------- Événements ----------
reciterSelect.addEventListener("change", () => loadAllAudio(reciterSelect.value));

searchInput.addEventListener("input", () => {
  const keyword = searchInput.value.toLowerCase().trim();
  renderTracks(chapters.filter(c => c.name_simple.toLowerCase().includes(keyword)));
});

sortBtn.addEventListener("click", () => {
  renderTracks([...chapters].sort((a, b) => b.verses_count - a.verses_count));
});

randomBtn.addEventListener("click", () => {
  if (!chapters.length) return;
  const chapter = chapters[Math.floor(Math.random() * chapters.length)];
  highlight.innerHTML = "";
  highlight.appendChild(createCard(chapter));
});

// ---------- Initialisation ----------
async function init() {
  setStatus("Chargement en cours...");
  try {
    [chapters, reciters] = await Promise.all([loadChapters(), loadReciters()]);
    if (!chapters.length || !reciters.length) throw new Error("Données vides");
    console.log("Nombre de sourates :", chapters.length);
    console.log("Nombre de récitants :", reciters.length);
    populateReciters(reciters);
    renderTracks(chapters);
    await loadAllAudio(reciterSelect.value);
  } catch (error) {
    setStatus("Erreur : " + error.message, true);
    console.error(error);
  }
}

init();
