<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>Projets — Yasmina Aouladhaj</title>
<style>

:root {
    /* Palette : Powder Blue #8DB9F0 + Soft Lavender White #E9E8F8 + Warm Sunset Peach #F5B69E */
    --bg-main: #E9E8F8;
    --bg-card: rgba(255, 255, 255, 0.55);
    --bg-card-hover: rgba(255, 255, 255, 0.82);
    --crimson: #F5B69E;              /* Warm Sunset Peach */
    --crimson-glow: rgba(245, 182, 158, 0.45);
    --crimson-light: #3f6fba;        /* Powder Blue (foncé, lisible pour le texte) */
    --maron-khfif: #8DB9F0;          /* Powder Blue */
    --ink: #2b2a55;
    --text-main: #2b2a55;
    --text-muted: #5d5b86;
    --border-color: rgba(141, 185, 240, 0.45);
    --border-hover: rgba(245, 182, 158, 0.95);
    --max-width: 1200px;
}

* { box-sizing: border-box; margin: 0; padding: 0; scroll-behavior: smooth; }

body {
    background-color: var(--bg-main);
    color: var(--text-main);
    font-family: 'Plus Jakarta Sans', sans-serif;
    overflow-x: hidden;
    background-image: 
        radial-gradient(circle at 10% 15%, rgba(141, 185, 240, 0.75) 0%, transparent 50%),
        radial-gradient(circle at 90% 85%, rgba(245, 182, 158, 0.55) 0%, transparent 45%),
        linear-gradient(180deg, #cfdcf6 0%, #E9E8F8 60%);
    background-attachment: fixed;
}

a { text-decoration: none; color: inherit; }
ul { list-style: none; }
button { font-family: inherit; }

.container { max-width: var(--max-width); margin: 0 auto; padding: 0 24px; }

/* Navigation bar */
header {
    position: fixed; top: 20px; left: 0; right: 0; z-index: 1000;
    display: flex; justify-content: center; padding: 0 20px;
}
.nav-container {
    background: rgba(233, 232, 248, 0.8);
    backdrop-filter: blur(16px);
    border: 1px solid var(--border-color);
    padding: 12px 28px;
    border-radius: 999px;
    display: flex; align-items: center; gap: 40px;
    box-shadow: 0 10px 30px rgba(43, 42, 85, 0.14), 0 0 20px var(--crimson-glow);
}
.nav-logo { font-weight: 700; font-size: 1.1rem; color: var(--crimson-light); }
.nav-links { display: flex; gap: 22px; }
.nav-links a {
    font-size: 0.9rem; color: var(--text-muted); transition: color 0.3s ease;
    display: flex; align-items: center; gap: 6px;
}
.nav-links a:hover, .nav-links a.active { color: var(--crimson-light); }

@media(max-width: 768px) {
    .nav-container { gap: 15px; padding: 10px 18px; }
    .nav-links span { display: none; }
}

/* Hero Section */
.hero {
    min-height: 100vh; display: flex; align-items: center; padding-top: 100px;
}
.hero-grid {
    display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 50px; align-items: center; width: 100%;
}
.badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255, 255, 255, 0.55); border: 1px solid var(--border-color);
    padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; color: var(--crimson-light);
    margin-bottom: 20px; animation: pulseGlow 3s infinite alternate;
}
.hero h1 { font-size: clamp(2.5rem, 5vw, 4.2rem); font-weight: 700; line-height: 1.1; margin-bottom: 20px; }
.hero h1 span { color: var(--crimson-light); text-shadow: 0 0 20px var(--crimson-glow); }
.hero p { color: var(--text-muted); font-size: 1.05rem; line-height: 1.6; margin-bottom: 30px; max-width: 500px; }

.hero-buttons { display: flex; gap: 15px; }
.btn {
    padding: 12px 28px; border-radius: 30px; font-weight: 600; font-size: 0.95rem;
    cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px;
    border: none;
}
.btn-primary {
    background: linear-gradient(135deg, var(--crimson), var(--maron-khfif));
    color: var(--ink); border: 1px solid rgba(255, 255, 255, 0.6);
    box-shadow: 0 4px 20px var(--crimson-glow);
}
.btn-primary:hover { transform: translateY(-3px); box-shadow: 0 6px 25px rgba(245, 182, 158, 0.6); }
.btn-outline {
    background: transparent; color: var(--text-main);
    border: 1px solid var(--border-color);
}
.btn-outline:hover { border-color: var(--crimson); background: rgba(245, 182, 158, 0.22); }

/* Hero Card */
.hero-card {
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 24px; padding: 30px; text-align: center;
    backdrop-filter: blur(12px); box-shadow: 0 20px 40px rgba(43, 42, 85, 0.14);
    position: relative; overflow: hidden;
}
.hero-card::before {
    content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
    background: radial-gradient(circle, var(--crimson-glow) 0%, transparent 70%);
    opacity: 0.3; z-index: -1; animation: rotateBg 10s linear infinite;
}
.avatar-wrapper {
    width: 180px; height: 180px; margin: 0 auto 20px; border-radius: 20px;
    overflow: hidden; border: 2px solid var(--crimson);
    box-shadow: 0 0 25px var(--crimson-glow);
}
.avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; }

@media(max-width: 968px) {
    .hero-grid { grid-template-columns: 1fr; text-align: center; justify-items: center; }
    .hero p { margin: 0 auto 30px; }
    .hero-buttons { justify-content: center; }
}

/* Sections General */
section { padding: 100px 0; }
.section-title { text-align: center; margin-bottom: 60px; }
.section-title h2 { font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; }
.section-title p { color: var(--text-muted); font-size: 0.95rem; max-width: 560px; margin: 0 auto; }

/* Services Grid */
.services-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;
}
.service-card {
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 20px; padding: 36px 30px; transition: all 0.4s ease;
    backdrop-filter: blur(12px); position: relative; overflow: hidden;
}
.service-card:hover {
    transform: translateY(-8px); border-color: var(--border-hover);
    background: var(--bg-card-hover); box-shadow: 0 15px 35px rgba(43, 42, 85, 0.14);
}
.service-card-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px; }
.service-index { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; letter-spacing: 0.5px; }
.service-icon {
    font-size: 1.7rem; width: 54px; height: 54px; border-radius: 14px;
    background: rgba(255, 255, 255, 0.65); border: 1px solid var(--border-color);
    display: flex; align-items: center; justify-content: center;
    color: var(--crimson-light); flex-shrink: 0;
}
.service-card h3 { font-size: 1.25rem; margin-bottom: 12px; font-weight: 700; }
.service-card p { color: var(--text-muted); font-size: 0.92rem; margin-bottom: 22px; line-height: 1.55; }
.service-features { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
.service-features span {
    background: rgba(245, 182, 158, 0.3); border: 1px solid rgba(245, 182, 158, 0.7);
    padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; color: var(--text-muted);
}
.service-link {
    display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; font-weight: 700;
    color: var(--crimson-light); transition: color 0.25s ease, gap 0.25s ease;
}
.service-link:hover { color: var(--ink); text-decoration: underline; gap: 10px; }
.service-link { cursor: pointer; background: none; border: none; font-family: inherit; }

/* Service Details Page (overlay) */
.service-modal {
    position: fixed; inset: 0; z-index: 2000; overflow-y: auto;
    opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease;
    background: var(--bg-main);
    background-image:
        radial-gradient(circle at 10% 15%, rgba(141, 185, 240, 0.55) 0%, transparent 45%),
        radial-gradient(circle at 90% 85%, rgba(245, 182, 158, 0.3) 0%, transparent 45%);
}
.service-modal.open { opacity: 1; visibility: visible; }
.service-modal-overlay { display: none; }
.service-modal-panel {
    position: relative; width: 100%; max-width: 1200px; margin: 0 auto;
    padding: 70px 40px 100px;
    transform: translateY(14px); transition: transform 0.4s cubic-bezier(.16,.84,.44,1);
}
.service-modal.open .service-modal-panel { transform: translateY(0); }
.service-modal-back {
    display: inline-flex; align-items: center; gap: 8px; background: none; border: none; cursor: pointer;
    color: var(--crimson-light); font-weight: 700; font-size: 0.95rem; font-family: inherit;
    margin-bottom: 40px; padding: 0;
}
.service-modal-back:hover { text-decoration: underline; }
.service-modal-close {
    position: fixed; top: 24px; right: 24px; width: 40px; height: 40px; border-radius: 50%;
    background: rgba(255, 255, 255, 0.75); border: 1px solid var(--border-color); color: var(--text-main);
    font-size: 1.3rem; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: all 0.25s ease; z-index: 5; backdrop-filter: blur(8px);
}
.service-modal-close:hover { background: var(--crimson); border-color: var(--crimson); }
.service-modal-label {
    font-size: 0.8rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--crimson-light); margin-bottom: 10px;
}
.service-modal-panel h2 { font-size: clamp(2rem, 4.5vw, 3.2rem); font-weight: 700; margin-bottom: 44px; }
.service-modal-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
.service-detail-card {
    background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 18px;
    padding: 28px; display: flex; flex-direction: column;
}
.service-detail-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; }
.service-detail-icon {
    width: 48px; height: 48px; border-radius: 12px; background: rgba(255, 255, 255, 0.65);
    border: 1px solid var(--border-color); color: var(--crimson-light);
    display: flex; align-items: center; justify-content: center; font-size: 1.25rem;
}
.service-detail-index { font-size: 0.78rem; color: var(--text-muted); font-weight: 600; }
.service-detail-card h4 { font-size: 1.1rem; font-weight: 700; margin-bottom: 12px; }
.service-detail-card p { color: var(--text-muted); font-size: 0.9rem; line-height: 1.55; margin-bottom: 22px; flex-grow: 1; }
.service-detail-links { display: flex; gap: 10px; flex-wrap: wrap; }
.service-detail-links a {
    display: inline-flex; align-items: center; gap: 6px; font-size: 0.82rem; font-weight: 600;
    padding: 9px 16px; border-radius: 20px; border: 1px solid var(--border-color);
    color: var(--text-main); background: rgba(255, 255, 255, 0.5); transition: all 0.25s ease;
}
.service-detail-links a:hover { border-color: var(--border-hover); background: var(--bg-card-hover); }
.service-detail-links a.primary {
    background: var(--crimson); border-color: var(--crimson); color: var(--ink);
}
.service-detail-links a.primary:hover { background: var(--maron-khfif); }

@media(max-width: 640px) {
    .service-modal-panel { padding: 60px 22px 80px; }
}


/* Projects Grid */
.projects-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;
}
.project-card {
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 20px; overflow: hidden; transition: all 0.4s ease;
    backdrop-filter: blur(12px); display: flex; flex-direction: column;
}
.project-card:hover {
    transform: translateY(-8px); border-color: var(--border-hover);
    box-shadow: 0 20px 40px rgba(43, 42, 85, 0.14);
}
.project-img { height: 220px; overflow: hidden; position: relative; }
.project-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.project-card:hover .project-img img { transform: scale(1.05); }
.project-content { padding: 25px; display: flex; flex-direction: column; flex-grow: 1; }
.project-cat { font-size: 0.8rem; color: var(--crimson-light); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; font-weight: 600; }
.project-content h3 { font-size: 1.25rem; margin-bottom: 10px; font-weight: 600; }
.project-content p { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px; flex-grow: 1; line-height: 1.5; }
.project-links { display: flex; gap: 12px; }
.project-btn {
    padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;
    background: rgba(255, 255, 255, 0.55); border: 1px solid var(--border-color);
    color: var(--text-main); transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px;
}
.project-btn:hover { background: var(--crimson); border-color: var(--crimson); color: var(--ink); }

/* About Section */
.about-grid { display: grid; grid-template-columns: 0.65fr 1fr 0.75fr; gap: 40px; align-items: start; }
.about-photo { display: flex; justify-content: center; }
.about-photo-wrapper {
    width: 100%; max-width: 260px; aspect-ratio: 3 / 4; border-radius: 22px;
    overflow: hidden; border: 2px solid var(--crimson);
    box-shadow: 0 0 30px var(--crimson-glow), 0 20px 40px rgba(43, 42, 85, 0.14);
    position: sticky; top: 120px;
}
.about-photo-wrapper img { width: 100%; height: 100%; object-fit: cover; display: block; }
.about-text p { color: var(--text-muted); font-size: 1rem; line-height: 1.7; margin-bottom: 20px; }
.about-stats { display: grid; grid-template-columns: 1fr; gap: 16px; }
.formation-card {
    display: flex; flex-wrap: wrap; gap: 10px 28px; align-items: baseline;
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 14px; padding: 18px 22px; margin-bottom: 24px;
}
.formation-card div { font-size: 0.85rem; color: var(--text-muted); }
.formation-card strong { display: block; color: var(--crimson-light); font-size: 0.95rem; margin-bottom: 2px; font-weight: 600; }

.stat-box {
    background: var(--bg-card); border: 1px solid var(--border-color);
    padding: 20px; border-radius: 16px; text-align: center;
    backdrop-filter: blur(12px);
}
.stat-box h4 { font-size: 2rem; color: var(--crimson-light); font-weight: 700; margin-bottom: 5px; }
.stat-box p { font-size: 0.8rem; color: var(--text-muted); margin: 0; }

@media(max-width: 900px) {
    .about-grid { grid-template-columns: 1fr; }
    .about-photo-wrapper { position: static; max-width: 220px; }
}

/* Modules & Ateliers */
.modules-list { display: flex; flex-direction: column; gap: 20px; }
.module-block {
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 22px; padding: 32px; backdrop-filter: blur(12px);
    transition: border-color 0.3s ease;
}
.module-block:hover { border-color: var(--border-hover); }
.module-block-head { display: flex; flex-wrap: wrap; align-items: baseline; gap: 10px 16px; margin-bottom: 6px; }
.module-block-head .module-index {
    font-size: 0.8rem; color: var(--crimson-light); font-weight: 700; letter-spacing: 0.5px;
    background: rgba(255, 255, 255, 0.65); border: 1px solid var(--border-color);
    padding: 4px 12px; border-radius: 20px;
}
.module-block-head h3 { font-size: 1.3rem; font-weight: 700; }
.module-block-head .module-duration {
    font-size: 0.75rem; color: var(--text-muted); border: 1px solid var(--border-color);
    padding: 3px 10px; border-radius: 20px; white-space: nowrap; margin-left: auto;
}
.module-block .module-sub { font-size: 0.85rem; color: var(--crimson-light); margin-bottom: 10px; }
.module-block p.module-desc { color: var(--text-muted); font-size: 0.92rem; line-height: 1.55; margin-bottom: 22px; max-width: 720px; }

.atelier-block { margin-bottom: 22px; }
.atelier-block:last-child { margin-bottom: 0; }
.atelier-head { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
.atelier-pill {
    display: inline-flex; align-items: center; flex-shrink: 0;
    background: linear-gradient(135deg, var(--maron-khfif), var(--crimson));
    color: var(--ink); font-weight: 700; font-size: 0.82rem;
    padding: 8px 18px; border-radius: 999px; box-shadow: 0 4px 14px var(--crimson-glow);
}
.atelier-titre { font-size: 0.85rem; color: var(--text-muted); }
.seances-row {
    display: flex; gap: 16px; overflow-x: auto; padding-bottom: 6px; scroll-snap-type: x proximity;
}
.seances-row::-webkit-scrollbar { height: 6px; }
.seances-row::-webkit-scrollbar-thumb { background: var(--border-hover); border-radius: 6px; }
.seance-card {
    scroll-snap-align: start; flex: 0 0 220px;
    background: linear-gradient(160deg, rgba(245, 182, 158, 0.3), rgba(245, 182, 158, 0.22));
    border: 1px solid var(--border-color); border-radius: 16px;
    padding: 18px 16px; text-align: center; transition: transform 0.3s ease, border-color 0.3s ease;
}
.seance-card:hover { transform: translateY(-4px); border-color: var(--border-hover); }
.seance-card h4 { font-size: 0.95rem; font-weight: 700; color: var(--text-main); margin-bottom: 10px; }
.seance-card a {
    display: block; font-size: 0.82rem; font-weight: 600; color: var(--crimson-light);
    padding: 4px 0; transition: color 0.25s ease;
}
.seance-card a:hover { color: var(--ink); text-decoration: underline; }

@media(max-width: 640px) {
    .module-block { padding: 22px; }
    .seance-card { flex-basis: 180px; }
}

/* Contact Section */
.contact-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 50px; }
.contact-info h3 { font-size: 1.8rem; margin-bottom: 15px; }
.contact-info p { color: var(--text-muted); margin-bottom: 30px; line-height: 1.6; }
.contact-details { display: flex; flex-direction: column; gap: 15px; margin-bottom: 30px; }
.contact-item { display: flex; align-items: center; gap: 12px; color: var(--text-muted); font-size: 0.95rem; }
.contact-item span { color: var(--crimson-light); }

.contact-form {
    background: var(--bg-card); border: 1px solid var(--border-color);
    padding: 40px; border-radius: 24px; backdrop-filter: blur(12px);
}
.form-group { margin-bottom: 20px; }
.form-group label { display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 8px; }
.form-control {
    width: 100%; background: rgba(255, 255, 255, 0.75); border: 1px solid var(--border-color);
    padding: 14px 18px; border-radius: 12px; color: var(--text-main); font-family: inherit;
    font-size: 0.95rem; transition: all 0.3s ease;
}
.form-control:focus { outline: none; border-color: var(--crimson); box-shadow: 0 0 10px var(--crimson-glow); }
textarea.form-control { resize: vertical; min-height: 120px; }
.hp { display: none; }

.form-msg { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
.form-msg.success { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #0f8f64; }
.form-msg.error { background: rgba(194, 65, 93, 0.1); border: 1px solid rgba(194, 65, 93, 0.35); color: #c2415d; }

@media(max-width: 768px) {
    .contact-grid { grid-template-columns: 1fr; }
    .contact-form { padding: 25px; }
}

/* Footer */
footer {
    border-top: 1px solid var(--border-color); padding: 40px 0; text-align: center; color: var(--text-muted); font-size: 0.85rem;
}

/* Animations */
@keyframes pulseGlow {
    0% { box-shadow: 0 0 5px var(--crimson-glow); }
    100% { box-shadow: 0 0 20px var(--crimson-glow); }
}
@keyframes rotateBg {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.reveal {
    opacity: 0; transform: translateY(30px); transition: opacity 0.7s cubic-bezier(.16,.84,.44,1), transform 0.7s cubic-bezier(.16,.84,.44,1);
}
.reveal.active { opacity: 1; transform: translateY(0); }

/* ===== Preloader / Welcome splash ===== */
#loader {
    position: fixed; inset: 0; z-index: 9999; background: var(--bg-main);
    display: flex; align-items: center; justify-content: center; padding: 24px;
    background-image:
        radial-gradient(circle at 15% 25%, rgba(141, 185, 240, 0.6) 0%, transparent 45%),
        radial-gradient(circle at 85% 75%, rgba(245, 182, 158, 0.4) 0%, transparent 45%);
    transition: opacity 0.6s ease, visibility 0.6s ease;
}
#loader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }

.intro-shell {
    width: 100%; max-width: 980px;
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 28px; padding: 48px; backdrop-filter: blur(16px);
    display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 40px; align-items: center;
    position: relative; overflow: hidden;
    box-shadow: 0 30px 70px rgba(43, 42, 85, 0.16), 0 0 60px var(--crimson-glow);
    opacity: 0; transform: translateY(16px) scale(0.98);
    animation: introShellIn 0.7s cubic-bezier(.16,.84,.44,1) 0.15s forwards;
}
.intro-shell::before {
    content: ''; position: absolute; top: -60%; left: -30%; width: 200%; height: 200%;
    background: radial-gradient(circle, var(--crimson-glow) 0%, transparent 65%);
    opacity: 0.35; z-index: 0; animation: rotateBg 14s linear infinite;
}
.intro-shell > * { position: relative; z-index: 1; }
@keyframes introShellIn { to { opacity: 1; transform: translateY(0) scale(1); } }

.intro-badges { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 26px; }
.intro-badge {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 0.72rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;
    color: var(--crimson-light); background: rgba(255, 255, 255, 0.6);
    border: 1px solid var(--border-color); padding: 6px 14px; border-radius: 20px;
}
.intro-badge .dot {
    width: 6px; height: 6px; border-radius: 50%; background: #2fa36b;
    box-shadow: 0 0 8px #2fa36b; display: inline-block; animation: dotBlink 1.8s ease-in-out infinite;
}
@keyframes dotBlink { 0%,100% { opacity: 1; } 50% { opacity: 0.4; } }

.intro-title { font-size: clamp(1.9rem, 4vw, 2.9rem); font-weight: 700; line-height: 1.15; margin-bottom: 16px; }
.intro-title span { color: var(--crimson-light); text-shadow: 0 0 20px var(--crimson-glow); }
.intro-text { color: var(--text-muted); font-size: 0.98rem; line-height: 1.6; margin-bottom: 26px; max-width: 460px; }

.intro-live-label {
    font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--crimson-light); margin-bottom: 12px;
}
.intro-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; }
.intro-pill {
    font-size: 0.8rem; font-weight: 600; color: var(--text-main);
    background: rgba(255, 255, 255, 0.6); border: 1px solid var(--border-color);
    padding: 8px 16px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;
}

.intro-panel {
    background: rgba(255, 255, 255, 0.6); border: 1px solid var(--border-color);
    border-radius: 22px; padding: 24px; min-height: 300px;
    display: flex; flex-direction: column; justify-content: space-between;
}
.intro-panel-top { display: flex; justify-content: space-between; font-size: 0.68rem; letter-spacing: 1px; color: var(--text-muted); text-transform: uppercase; }
.intro-panel-top .online { color: #2fa36b; font-weight: 700; }
.intro-orb-wrap { flex: 1; display: flex; align-items: center; justify-content: center; }
.intro-orb {
    width: 160px; height: 160px; border-radius: 50%;
    background: radial-gradient(circle at 35% 30%, rgba(255, 255, 255, 0.8), var(--crimson) 45%, var(--maron-khfif) 85%);
    box-shadow: 0 0 55px var(--crimson-glow), inset 0 0 30px rgba(43, 42, 85, 0.22);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.95rem; letter-spacing: 1px; color: var(--ink);
    animation: orbPulse 2.6s ease-in-out infinite;
}
@keyframes orbPulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.06); } }
.intro-panel-bottom { display: flex; justify-content: space-between; gap: 16px; }
.intro-stat strong { display: block; font-size: 1.3rem; color: var(--crimson-light); font-weight: 700; }
.intro-stat span { font-size: 0.68rem; color: var(--text-muted); letter-spacing: 0.5px; text-transform: uppercase; }

@media(max-width: 860px) {
    .intro-shell { grid-template-columns: 1fr; padding: 32px; }
    .intro-text { max-width: none; }
    .intro-panel { min-height: 220px; }
}
@media(max-width: 480px) {
    .intro-shell { padding: 24px; border-radius: 20px; }
}

/* ===== Scroll progress bar ===== */
#scroll-progress {
    position: fixed; top: 0; left: 0; height: 3px; width: 0%; z-index: 1001;
    background: linear-gradient(90deg, var(--maron-khfif), var(--crimson), var(--crimson-light));
    box-shadow: 0 0 10px var(--crimson-glow); transition: width 0.08s linear;
}

/* ===== Cursor glow ===== */
#cursor-glow {
    position: fixed; top: 0; left: 0; width: 420px; height: 420px; border-radius: 50%;
    background: radial-gradient(circle, var(--crimson-glow) 0%, transparent 70%);
    pointer-events: none; z-index: 2; transform: translate(-50%, -50%); opacity: 0;
    transition: opacity 0.4s ease; filter: blur(10px);
}

/* ===== Typewriter ===== */
.typewriter-cursor {
    display: inline-block; width: 2px; margin-left: 2px; background: var(--crimson-light);
    animation: blinkCursor 0.9s steps(1) infinite;
}
@keyframes blinkCursor { 0%,49% { opacity: 1; } 50%,100% { opacity: 0; } }

/* ===== Floating avatar ===== */
.avatar-wrapper { animation: floatY 4.5s ease-in-out infinite; }
@keyframes floatY { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

/* ===== Badge shimmer ===== */
.badge { position: relative; overflow: hidden; }
.badge::after {
    content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.18), transparent);
    animation: shimmer 3.2s ease-in-out infinite;
}
@keyframes shimmer { 0% { left: -60%; } 60%,100% { left: 130%; } }

/* ===== Stagger for grids ===== */
.services-grid .reveal:nth-child(1), .projects-grid .reveal:nth-child(1) { transition-delay: 0s; }
.services-grid .reveal:nth-child(2), .projects-grid .reveal:nth-child(2) { transition-delay: 0.08s; }
.services-grid .reveal:nth-child(3), .projects-grid .reveal:nth-child(3) { transition-delay: 0.16s; }
.projects-grid .reveal:nth-child(4) { transition-delay: 0.24s; }
.projects-grid .reveal:nth-child(5) { transition-delay: 0.32s; }
.projects-grid .reveal:nth-child(6) { transition-delay: 0.4s; }
.modules-list .reveal:nth-child(1) { transition-delay: 0s; }
.modules-list .reveal:nth-child(2) { transition-delay: 0.06s; }
.modules-list .reveal:nth-child(3) { transition-delay: 0.12s; }
.modules-list .reveal:nth-child(4) { transition-delay: 0.18s; }
.modules-list .reveal:nth-child(5) { transition-delay: 0.24s; }
.modules-list .reveal:nth-child(6) { transition-delay: 0.3s; }
.modules-list .reveal:nth-child(7) { transition-delay: 0.36s; }

/* ===== Card tilt ===== */
.module-block, .project-card, .service-card {
    transform-style: preserve-3d; will-change: transform;
}

/* ===== Ripple on buttons ===== */
.btn, .project-btn { position: relative; overflow: hidden; }
.ripple {
    position: absolute; border-radius: 50%; transform: scale(0);
    background: rgba(255,255,255,0.6); animation: rippleAnim 0.65s ease-out;
    pointer-events: none;
}
@keyframes rippleAnim { to { transform: scale(3); opacity: 0; } }

/* ===== Animated counters ===== */
.stat-box h4 { font-variant-numeric: tabular-nums; }

/* ===== Nav active link underline ===== */
.nav-links a { position: relative; }
.nav-links a::after {
    content: ''; position: absolute; left: 0; bottom: -6px; width: 0; height: 2px;
    background: var(--crimson-light); transition: width 0.3s ease;
}
.nav-links a.active::after { width: 100%; }

/* ===== Section headings subtle entrance ===== */
.section-title h2 { position: relative; display: inline-block; }

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: 0.001ms !important; animation-iteration-count: 1 !important; transition-duration: 0.001ms !important; }
    #cursor-glow { display: none; }
}
@media (max-width: 900px), (hover: none) {
    #cursor-glow { display: none; }
}



</style>
<style>
body.projects-page { padding-top: 124px; }
.page-hero { position: relative; max-width: 1200px; margin: 20px auto 56px; padding: 56px clamp(24px, 6vw, 76px); border: 1px solid var(--border-color); border-radius: 32px; overflow: hidden; background: linear-gradient(125deg, rgba(255,255,255,.75), rgba(255,255,255,.3)); box-shadow: 0 24px 80px rgba(43,42,85,.1); }
.page-hero::before { content: ''; position: absolute; width: 300px; height: 300px; right: -80px; top: -150px; border-radius: 50%; background: var(--crimson); opacity: .35; filter: blur(4px); animation: orbitGlow 8s ease-in-out infinite alternate; }
.page-eyebrow { position: relative; color: var(--crimson-light); font-size: .76rem; letter-spacing: .18em; text-transform: uppercase; font-weight: 700; margin-bottom: 14px; }
.page-hero h1 { position: relative; font-size: clamp(2.4rem, 6vw, 4.4rem); line-height: 1.05; letter-spacing: -.055em; max-width: 760px; }
.page-hero p { position: relative; max-width: 680px; margin-top: 18px; color: var(--text-muted); line-height: 1.7; font-size: 1.03rem; }
.page-meta { position: relative; display: flex; flex-wrap: wrap; gap: 10px; margin-top: 26px; }
.page-meta span { padding: 9px 14px; border: 1px solid var(--border-color); border-radius: 999px; background: rgba(255,255,255,.55); font-size: .82rem; }
.projects-page .section-title { display: none; }
.projects-page .projects-grid { gap: 24px; }
.projects-page .project-card { border-radius: 24px; overflow: hidden; background: rgba(255,255,255,.64); box-shadow: 0 14px 40px rgba(43,42,85,.09); transition: transform .35s ease, box-shadow .35s ease; }
.projects-page .project-card:hover { transform: translateY(-8px); box-shadow: 0 26px 56px rgba(43,42,85,.17); }
.projects-page .project-img { height: 240px; }
.projects-page .project-img img { transition: transform .7s cubic-bezier(.2,.75,.25,1); }
.projects-page .project-card:hover .project-img img { transform: scale(1.08); }
.projects-page .project-btn { border-radius: 999px; transition: transform .2s ease, background .2s ease; }
.projects-page .project-btn:hover { transform: translateY(-2px); }
.motion-ready .reveal { opacity: 0; transform: translateY(24px); }
.motion-ready .reveal.active { animation: riseIn .65s cubic-bezier(.2,.75,.25,1) both; }
@keyframes riseIn { to { opacity: 1; transform: translateY(0); } }
@keyframes orbitGlow { to { transform: translate(-36px, 36px) scale(1.12); } }
@media(max-width:700px) { body.projects-page { padding-top: 100px; } .page-hero { margin: 12px 16px 36px; padding: 38px 24px; border-radius: 24px; } .projects-page .project-img { height: 205px; } }
@media(prefers-reduced-motion:reduce) { .motion-ready .reveal.active { animation: none; opacity: 1; transform: none; } .page-hero::before { animation: none; } }
</style>
</head>
<body class="projects-page">
<header><div class="nav-container"><a class="nav-logo" href="/">Yasmina Aouladhaj</a><nav class="nav-links"><a href="/">Accueil</a><a href="/modules.php">Modules</a><a href="/projets.php">Projets</a></nav></div></header><!-- Projects Section -->
<main><section class="page-hero"><div class="page-eyebrow">Réalisations · Design & développement</div><h1>Des idées transformées en projets</h1><p>Une sélection de réalisations web qui montre mon évolution, ma créativité et ma pratique du développement Full Stack.</p><div class="page-meta"><span>Applications web</span><span>UI & expérience</span><span>Projets concrets</span></div></section>
<section id="projects" class="container">
    <div class="section-title reveal">
        <h2>Projets Réalisés</h2>
        <p>Une sélection de mes projets récents illustrant mes compétences en développement full-stack et en résolution créative de problèmes.</p>
    </div>
    <div class="projects-grid">
        <div class="project-card reveal">
            <div class="project-img">
                <img src="https://images.unsplash.com/photo-1557821552-1710517667bc?auto=format&fit=crop&w=600&q=80" alt="Site E-Commerce">
            </div>
            <div class="project-content">
                <span class="project-cat">E-Commerce / UI & Code</span>
                <h3>Site E-Commerce</h3>
                <p>Boutique en ligne moderne avec filtrage des produits, panier et système de paiement.</p>
                <div class="project-links">
                    <a href="#" class="project-btn">GitHub</a>
                    <a href="#" class="project-btn" style="background:var(--crimson); color:var(--ink); border-color:var(--crimson);">Démo en ligne</a>
                </div>
            </div>
        </div>
        <div class="project-card reveal">
            <div class="project-img">
                <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=600&q=80" alt="Site Portfolio">
            </div>
            <div class="project-content">
                <span class="project-cat">UI Personnelle</span>
                <h3>Site Portfolio</h3>
                <p>Portfolio personnel pour présenter mes projets de design et de développement.</p>
                <div class="project-links">
                    <a href="https://portfolio-yasmina-2-anner-15k2-ddu3m0p2i.vercel.app/" class="project-btn">voir le site</a>
                    <a href="#" class="project-btn" style="background:var(--crimson); color:var(--ink); border-color:var(--crimson);">Démo en ligne</a>
                </div>
            </div>
        </div>
        <div class="project-card reveal">
            <div class="project-img">
                <img src="https://images.unsplash.com/photo-1592210454359-9043f067919b?auto=format&fit=crop&w=600&q=80" alt="Application Météo">
            </div>
            <div class="project-content">
                <span class="project-cat">Application Web</span>
                <h3>Application Météo</h3>
                <p>Application responsive affichant la météo en temps réel via une API.</p>
                <div class="project-links">
                    <a href="app meteo.html" class="project-btn">voir le site</a>
                    <a href="#" class="project-btn" style="background:var(--crimson); color:var(--ink); border-color:var(--crimson);">Démo en ligne</a>
                </div>
            </div>
        </div>
        <div class="project-card reveal">
            <div class="project-img">
                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=600&q=80" alt="Site de Blog">
            </div>
            <div class="project-content">
                <span class="project-cat">Plateforme de Contenu</span>
                <h3>Site de Blog</h3>
                <p>Plateforme de blog simple et épurée avec support du markdown.</p>
                <div class="project-links">
                    <a href="blog.html" class="project-btn">voir le site</a>
                    <a href="#" class="project-btn" style="background:var(--crimson); color:var(--ink); border-color:var(--crimson);">Démo en ligne</a>
                </div>
            </div>
        </div>
        <div class="project-card reveal">
            <div class="project-img">
                <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=600&q=80" alt="Landing Page Gaming">
            </div>
            <div class="project-content">
                <span class="project-cat">UI/UX Design</span>
                <h3>Landing Page Gaming</h3>
                <p>Page d'accueil pour un jeu vidéo avec animations et effets de parallaxe.</p>
                <div class="project-links">
                    <a href="#" class="project-btn">GitHub</a>
                    <a href="#" class="project-btn" style="background:var(--crimson); color:var(--ink); border-color:var(--crimson);">Démo en ligne</a>
                </div>
            </div>
        </div>
        <div class="project-card reveal">
            <div class="project-img">
                <img src="https://images.unsplash.com/photo-1540350394557-8d14678e7f91?auto=format&fit=crop&w=600&q=80" alt="Gestionnaire de Tâches">
            </div>
            <div class="project-content">
                <span class="project-cat">Application de Productivité</span>
                <h3>Gestionnaire de Tâches</h3>
                <p>Application de suivi de tâches avec fonctionnalités CRUD et interface épurée.</p>
                <div class="project-links">
                    <a href="Planner.html" class="project-btn">voir l'app</a>
                    <a href="#" class="project-btn" style="background:var(--crimson); color:var(--ink); border-color:var(--crimson);">Démo en ligne</a>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
document.documentElement.classList.add('motion-ready');
const revealObserver = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('active'); revealObserver.unobserve(entry.target); } }), { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
</script>
</main>
</body>
</html>

