<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>Modules — Yasmina Aouladhaj</title>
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
.module-block-head { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 16px; margin-bottom: 6px; }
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
.module-toggle { display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; margin-left: 8px; border: 0; border-radius: 50%; background: transparent; color: var(--text-muted); cursor: pointer; transition: background .25s ease, color .25s ease; }
.module-toggle:hover, .module-toggle[aria-expanded="true"] { background: rgba(255,255,255,.72); color: var(--crimson); }
.module-toggle svg { width: 19px; height: 19px; transition: transform .35s cubic-bezier(.2,.75,.25,1); }
.module-toggle[aria-expanded="true"] svg { transform: rotate(180deg); }
.module-details { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .45s cubic-bezier(.2,.75,.25,1), opacity .3s ease; }
.module-details-inner { min-height: 0; overflow: hidden; }
.module-block.is-open .module-details { grid-template-rows: 1fr; opacity: 1; }
.module-block.is-open .module-details-inner { padding-top: 16px; }
.react-part { margin-top: 28px; border: 1px solid var(--border-color); border-radius: 18px; background: rgba(255,255,255,.48); overflow: hidden; }
.react-part-head { display: flex; align-items: center; gap: 12px; width: 100%; padding: 16px 18px; border: 0; background: transparent; color: inherit; text-align: left; cursor: pointer; }
.react-part-head .module-sub { margin: 0; font-size: .95rem; font-weight: 700; color: var(--ink); }
.react-part-hint { margin-left: auto; color: var(--text-muted); font-size: .78rem; }
.react-part-arrow { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; flex: 0 0 32px; border-radius: 50%; color: var(--crimson); background: rgba(255,255,255,.72); }
.react-part-arrow svg { width: 17px; height: 17px; transition: transform .35s cubic-bezier(.2,.75,.25,1); }
.react-part-head[aria-expanded="true"] .react-part-arrow svg { transform: rotate(180deg); }
.react-part-panel { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .4s cubic-bezier(.2,.75,.25,1), opacity .25s ease; }
.react-part.is-open .react-part-panel { grid-template-rows: 1fr; opacity: 1; }
.react-part-panel-inner { min-height: 0; overflow: hidden; padding: 0 18px; }
.react-part.is-open .react-part-panel-inner { padding: 0 18px 18px; }
.react-part-panel .module-desc { margin: 0 0 16px; }
.react-part-panel .atelier-block { margin-bottom: 12px; padding: 14px; border: 1px solid rgba(43,42,85,.08); border-radius: 14px; background: rgba(255,255,255,.72); }
.react-part-panel .atelier-block:last-child { margin-bottom: 0; }
.react-part-panel .atelier-head { margin-bottom: 8px; }
.react-part-panel .atelier-pill { padding: 6px 12px; font-size: .75rem; }
.react-part-panel .seance-card { padding: 12px 14px; }
.module-block .module-sub { font-size: 0.85rem; color: var(--crimson-light); margin-bottom: 10px; }
.module-block p.module-desc { color: var(--text-muted); font-size: 0.92rem; line-height: 1.55; margin-bottom: 22px; max-width: 720px; }
.react-part .react-part-head .module-sub { margin: 0; font-size: .95rem; font-weight: 700; color: var(--ink); }
.react-part .react-part-panel .module-desc { margin: 0 0 16px; }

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
body.modules-page { padding-top: 124px; }
.page-hero { position: relative; max-width: 1200px; margin: 20px auto 56px; padding: 56px clamp(24px, 6vw, 76px); border: 1px solid var(--border-color); border-radius: 32px; overflow: hidden; background: linear-gradient(125deg, rgba(255,255,255,.75), rgba(255,255,255,.3)); box-shadow: 0 24px 80px rgba(43,42,85,.1); }
.page-hero::before { content: ''; position: absolute; width: 300px; height: 300px; right: -80px; top: -150px; border-radius: 50%; background: var(--crimson); opacity: .35; filter: blur(4px); animation: orbitGlow 8s ease-in-out infinite alternate; }
.page-eyebrow { position: relative; color: var(--crimson-light); font-size: .76rem; letter-spacing: .18em; text-transform: uppercase; font-weight: 700; margin-bottom: 14px; }
.page-hero h1 { position: relative; font-size: clamp(2.4rem, 6vw, 4.4rem); line-height: 1.05; letter-spacing: -.055em; max-width: 760px; }
.page-hero p { position: relative; max-width: 680px; margin-top: 18px; color: var(--text-muted); line-height: 1.7; font-size: 1.03rem; }
.page-meta { position: relative; display: flex; flex-wrap: wrap; gap: 10px; margin-top: 26px; }
.page-meta span { padding: 9px 14px; border: 1px solid var(--border-color); border-radius: 999px; background: rgba(255,255,255,.55); font-size: .82rem; }
.modules-page .section-title { display: none; }
.modules-page .modules-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; align-items: start; }
.modules-page .module-block { position: relative; border-radius: 25px; border: 1px solid var(--border-color); background: rgba(255,255,255,.58); box-shadow: 0 14px 40px rgba(43,42,85,.07); transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease; }
.modules-page .module-block:hover { transform: translateY(-5px); box-shadow: 0 24px 54px rgba(43,42,85,.13); border-color: var(--crimson); }
.modules-page .module-block-head .module-index { display: inline-flex; align-items: center; justify-content: center; min-width: 82px; padding: 8px 12px; border-radius: 999px; background: var(--crimson); color: var(--ink); }
.modules-page .atelier-block { border-radius: 18px; background: rgba(255,255,255,.48); }
.modules-page .seance-card { border-radius: 14px; transition: transform .25s ease, background .25s ease; }
.modules-page .seance-card:hover { transform: translateY(-3px); background: white; }
.motion-ready .reveal { opacity: 0; transform: translateY(24px); }
.motion-ready .reveal.active { animation: riseIn .65s cubic-bezier(.2,.75,.25,1) both; }
@keyframes riseIn { to { opacity: 1; transform: translateY(0); } }
@keyframes orbitGlow { to { transform: translate(-36px, 36px) scale(1.12); } }
@media(max-width:700px) { body.modules-page { padding-top: 100px; } .page-hero { margin: 12px 16px 36px; padding: 38px 24px; border-radius: 24px; } .modules-page .modules-list { grid-template-columns: 1fr; } .modules-page .module-block { padding: 20px; } }
@media(prefers-reduced-motion:reduce) { .motion-ready .reveal.active { animation: none; opacity: 1; transform: none; } .page-hero::before { animation: none; } }
</style>
</head>
<body class="modules-page">
<header><div class="nav-container"><a class="nav-logo" href="/">Yasmina Aouladhaj</a><nav class="nav-links"><a href="/">Accueil</a><a href="/modules.php">Modules</a><a href="/projets.php">Projets</a></nav></div></header><!-- Modules & Ateliers Section -->
<main><section class="page-hero"><div class="page-eyebrow">Parcours de formation · Full Stack</div><h1>Modules & ateliers</h1><p>Les étapes de ma formation, les compétences travaillées et les ateliers réalisés, réunis dans un parcours clair.</p><div class="page-meta"><span>07 modules</span><span>Développement web</span><span>Projets pratiques</span></div></section>
<section id="modules" class="container">
    <div class="section-title reveal">
        <h2>Modules & Ateliers</h2>
        <p>Les 7 modules de ma formation, avec le détail des ateliers et séances réalisés</p>
    </div>
    <div class="modules-list">

        <!-- ================= MODULE 1 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 1</span>
                <h3>Préparer un projet web</h3>
                <span class="module-duration">45h</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 1"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <div class="module-sub">Conception = Plan</div>
            <p class="module-desc">Poser les bases d’un projet web avant d’écrire la moindre ligne de code : analyser le besoin, cadrer le périmètre et choisir la bonne stack.</p>
            <div class="module-details"><div class="module-details-inner">

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">UML</span>
                    <span class="atelier-titre">Application de gestion d'une société immobilière : cas d'utilisation, classes et séquences</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 1</h4>
                        <a href="Untitled.mdj">Voir exercice 1</a>
                        <a href="diagramme.mdj">Voir exercice 2</a>
                        <a href="les 5 diagrammes.pdf">les 5 diagrammes</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">FIGMA</span>
                    <span class="atelier-titre">Maquettage, wireframes et prototypage avec Figma</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 2</h4>
                        <a href="https://www.figma.com/design/eiKXZOcHahiGXCbwnF3Lkg/Untitled?node-id=0-1&p=f&m=draw">Voir exercice 1</a>
                        <a href="https://www.figma.com/design/mjI3Qbk04FZco0US6LhViG/Untitled?node-id=0-1&p=f&m=draw">Voir exercice 2</a>
                        <a href="https://www.figma.com/design/Cpfx6ZxTT3m3TyJHB6fF5U/Untitled?node-id=0-1&p=f&t=mPR31LV2vIbfvexV-0">Voir exercice 3</a>
                    </div>
                    <div class="seance-card">
                        <h4>Séance creativ de moi</h4>
                        <a href="https://www.figma.com/design/i6u5fa17ClAUn64O4nzBtD/Untitled?node-id=0-1&p=f&t=aJYYezUcLiRIBsZ1-0">Voir le design</a>
                    </div>
                </div>
            </div>
            </div></div>
        </div>

        <!-- ================= MODULE 2 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 2</span>
                <h3>Gestion de projet</h3>
                <span class="module-duration">12h</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 2"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <div class="module-sub">Méthodologie Agile</div>
            <p class="module-desc">Organiser le travail d’équipe avec les méthodes Agile : découper le projet en tâches claires et suivre son avancement sprint après sprint.</p>
            <div class="module-details"><div class="module-details-inner">

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Gestion de projet : méthodes classiques</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 1</h4>
                        <a href="/images/exercice1.jpeg">Voir exercice 1</a>
                        <a href="/images/exercice1logicial.jpeg">Voir exercice 1</a>
                    </div>
                    <div class="seance-card">
                        <h4>Séance 2</h4>
                        <a href="/images/Exercice2.jpeg">Voir exercice 2</a>
                        <a href="/images/exercice2logicial.jpeg">Voir exercice 2</a>
                    </div>
                    <div class="seance-card">
                        <h4>Séance 3</h4>
                        <a href="/images/WhatsApp Image 2026-09-30 at 10.51.24 (1).jpeg">Voir exercice 3</a>
                        <a href="/images/exercice3logicial.png">Voir exercice 3</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Gestion de projet : Agile Scrum</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 4</h4>
                        <a href="Atwlier2agile.pdf">Voir exercice 1</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Les bases de Git</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 5</h4>
                        <a href="Atelier3_Git_corrige_v2.pdf">Voir exercice 1</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">GitHub</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 6</h4>
                        <a href="Acheto_Etapes.pdf">Voir exercice 1</a>
                        <a href="https://acheto-6yzg7meac-norahamioui761-pixels-projects.vercel.app/?_vercel_share=OHNuxfYoX8pNYG9RuSYRH49ORGpGM4wv">Voir Github</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 5</span>
                    <span class="atelier-titre">Git (exemple EFM)</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 7</h4>
                        <a href="Atelier5_Git_corrige_v1.pdf">Voir exercice 1</a>
                        <a href="https://github.com/aouladhajyassmina-arch/travaille-colaboratif">Voir Github</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 6</span>
                    <span class="atelier-titre">GitHub : prérequis du Sprint 3 (Acheto)</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 8</h4>
                        <a href="https://atelier6-stagiaires.vercel.app">Voir exercice</a>
                        <a href="https://github.com/aouladhajyassmina-arch/atelier6-stagiaires">Voir Github</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 7</span>
                    <span class="atelier-titre">SonarQube dans une pipeline CI/CD GitLab</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 9</h4>
                        <a href="/Atelier7.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Modélisation et gestion des données avec MongoDB</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 3</h4>
                        <a href="RapportAtelier3modul3nosql.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            </div></div>
        </div>

        <!-- ================= MODULE 3 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 3</span>
                <h3>Gestion des données</h3>
                <span class="module-duration">18h</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 3"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <p class="module-desc">Découvrir la gestion des données avec SQL et NoSQL, et pratiquer les principaux concepts sur des bases de données relationnelles et documentaires.</p>
            <div class="module-details"><div class="module-details-inner">

            <div class="module-sub">Partie 1 — SQL</div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">SQL complet : requêtes, calculs, optimisation et sécurité</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 1</h4>
                        <a href="RapportAtelier1modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Procédures et fonctions stockées en MySQL</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 2</h4>
                        <a href="RapportAtelier2modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Gestion d'un centre de formation avec procédures et fonctions stockées</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 3</h4>
                        <a href="RapportAtelier3modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">Les curseurs en MySQL</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 4</h4>
                        <a href="RapportAtelier4modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 5</span>
                    <span class="atelier-titre">MySQL : gestion des dossiers fonciers</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 5</h4>
                        <a href="RapportAtelier5modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 6</span>
                    <span class="atelier-titre">Les triggers (déclencheurs) en MySQL</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 6</h4>
                        <a href="RapportAtelier6modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 7</span>
                    <span class="atelier-titre">Programmation avancée en SQL : procédures, fonctions et triggers</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 7</h4>
                        <a href="RapportAtelier7modul3.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="module-sub">Partie 2 — NoSQL (MongoDB)</div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Prise en main de MongoDB et opérations CRUD</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 1</h4>
                        <span>Créer une base et une collection, puis insérer, consulter, modifier et supprimer des documents.</span>
                        <a href="RapportAtelier1modul3nosql.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Requêtes, filtres et agrégations avec MongoDB</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 2</h4>
                        <span>Filtrer et trier les documents, appliquer des opérateurs et réaliser des agrégations simples.</span>
                        <a href="RapportAtelier2modul3nosql.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
             <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Prise en main de MongoDB</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 3</h4>
                        <span>Manipulation des tableaux (Arrays) avec MongoDB.</span>
                        <a href="RapportAtelier3modul3nosql.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">Prise en main de MongoDB</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 4</h4>
                        <span>Requêtes avancées et agrégations dans un système de vente avec MongoDB</span>
                        <a href="RapportAtelier4modul3nosql.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
             <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 5</span>
                    <span class="atelier-titre">Prise en main de MongoDB</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 5</h4>
                        <span>Index textuel, vues, gestion des utilisateurs et import / export avec MongoDB</span>
                        <a href="Atelier5_MongoDB_Rapport.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 6</span>
                    <span class="atelier-titre">Prise en main de MongoDB</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 6</h4>
                        <span>Application graphique Python avec MongoDB Atlas : back-office des stagiaires du centre de formation</span>
                        <a href="RapportAtelier6modul3nosql.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 7</span>
                    <span class="atelier-titre">EFM</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 7</h4>
                       
                        <a href="efm.pdf" target="_blank">Voir EFM</a>
                    </div>
                </div>
            </div>
            </div></div>
        </div>

        <!-- ================= MODULE 4 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 4</span>
                <h3>Développement front-end avec React</h3>
                <span class="module-duration">24h</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 4"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <p class="module-desc">Développer des interfaces front-end interactives avec React et les connecter à des API REST.</p>
            <div class="module-details"><div class="module-details-inner">

            <section class="react-part">
            <button class="react-part-head" type="button" aria-expanded="false" aria-label="Afficher les ateliers JavaScript">
                <span class="module-sub">Partie 1 — Rappel JavaScript</span>
                <span class="react-part-hint">3 ateliers</span>
                <span class="react-part-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </button>
            <div class="react-part-panel"><div class="react-part-panel-inner">
            <p class="module-desc">Revoir les fondamentaux de JavaScript nécessaires pour développer des interfaces front-end interactives.</p>

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Exercices de révision JavaScript</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 1</h4>
                        <a href="RapportAtelier1JavaScript.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Jeu pierre, papier, ciseaux</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 2</h4>
                        <a href="pierre-feuille-ciseaux.html" target="_blank">Voir le jeu</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Al-Qur'ān Al-Karīm : JavaScript, API et application Web</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Application Web</h4>
                        <a href="quran.html" target="_blank">Voir l’application</a>
                    </div>
                </div>
            </div>
            </div></div>
            </section>

            <section class="react-part">
            <button class="react-part-head" type="button" aria-expanded="false" aria-label="Afficher les ateliers React">
                <span class="module-sub">Partie 2 — React JS</span>
                <span class="react-part-hint">5 ateliers</span>
                <span class="react-part-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </button>
            <div class="react-part-panel"><div class="react-part-panel-inner">
            <p class="module-desc">Construire des interfaces réutilisables avec des composants, des props, un état et des hooks, puis les connecter à des API REST.</p>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Présentation de React</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 1</h4>
                        <a href="Rapport_Atelier1_React_FruityApp.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Utilisation des props en React</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 2</h4>
                        <a href="Rapport_Atelier2_React_CarteProfils.pdf" target="_blank">Voir le rapport</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Les hooks en React : useState</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 3</h4>
                        <a href="https://atelier3-49be23.gitlab.io/" target="_blank" rel="noopener noreferrer">Voir le site</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">Atelier React</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 4</h4>
                        <a href="https://atelier4-e68348.gitlab.io/" target="_blank" rel="noopener noreferrer">Voir GitLab</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 5</span>
                    <span class="atelier-titre">Utilisation du hook useEffect et appels API avec Axios</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 5</h4>
                        <a href="https://worldquest-rho.vercel.app/" target="_blank" rel="noopener noreferrer">Voir le site</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 6</span>
                    <span class="atelier-titre">Construire l'application PlanifyToDo</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance 6</h4>
                        <a href="https://planifytodo-f749e8.gitlab.io/" target="_blank" rel="noopener noreferrer">Voir le site</a>
                    </div>
                </div>
            </div>
            </div></div>
            </section>
            </div></div>
        </div>
        <!-- ================= MODULE 5 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 5</span>
                <h3>Développement Back-End</h3>
                <span class="module-duration">24h</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 5"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <div class="module-sub">Laravel</div>
            <p class="module-desc">Développer la logique serveur, la base de données et les API d’une application avec Laravel, du modèle jusqu’à la route.</p>
            <div class="module-details"><div class="module-details-inner">

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Introduction à Laravel (MVC)</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 1</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Authentification et middleware</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 2</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Routing, contrôleurs et Eloquent</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 3</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">Construction d’une API RESTful</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 4</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            </div></div>
        </div>

        <!-- ================= MODULE 6 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 6</span>
                <h3>Application Cloud</h3>
                <span class="module-duration">15h</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 6"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <div class="module-sub">Déploiement &amp; Cloud</div>
            <p class="module-desc">Déployer une application dans le cloud : conteneurisation, hébergement et automatisation de la mise en production.</p>
            <div class="module-details"><div class="module-details-inner">

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Conteneurisation avec Docker</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 1</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Déploiement sur un service cloud</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 2</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Intégration et déploiement continus</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 3</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">Sécurité des applications</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 4</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            </div></div>
        </div>

        <!-- ================= MODULE 7 ================= -->
        <div class="module-block reveal">
            <div class="module-block-head">
                <span class="module-index">Module 7</span>
                <h3>Projet de fin de formation</h3>
                <span class="module-duration">—</span>
                <button class="module-toggle" type="button" aria-expanded="false" aria-label="Afficher le contenu du module 7"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <div class="module-sub">Mise en pratique</div>
            <p class="module-desc">Mobiliser l’ensemble des compétences acquises pour concevoir, développer et présenter une application complète, du cahier des charges à la soutenance.</p>
            <div class="module-details"><div class="module-details-inner">

            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 1</span>
                    <span class="atelier-titre">Rédaction du cahier des charges final</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 1</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 2</span>
                    <span class="atelier-titre">Développement de l’application</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 2</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 3</span>
                    <span class="atelier-titre">Tests et recette</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 3</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            <div class="atelier-block">
                <div class="atelier-head">
                    <span class="atelier-pill">Atelier 4</span>
                    <span class="atelier-titre">Soutenance devant jury</span>
                </div>
                <div class="seances-row">
                    <div class="seance-card">
                        <h4>Séance atelier 4</h4>
                        <a href="#">Voir exercice 1</a>
                    </div>
                </div>
            </div>
            </div></div>
        </div>

    </div>
</section>



<script>
document.documentElement.classList.add('motion-ready');
const revealObserver = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('active'); revealObserver.unobserve(entry.target); } }), { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
document.querySelectorAll('.module-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const module = button.closest('.module-block');
        const detailWindow = window.open('', '_blank');
        if (!detailWindow) return;

        const moduleCopy = module.cloneNode(true);
        const title = moduleCopy.querySelector('h3')?.textContent.trim() || 'Détail du module';
        moduleCopy.classList.remove('reveal', 'active');
        moduleCopy.classList.add('is-open');
        moduleCopy.querySelector('.module-toggle')?.remove();
        moduleCopy.querySelectorAll('.react-part').forEach(part => part.classList.add('is-open'));
        moduleCopy.querySelectorAll('a[href]').forEach(link => {
            link.href = new URL(link.getAttribute('href'), window.location.href).href;
        });

        const styles = [...document.querySelectorAll('style')].map(style => style.outerHTML).join('');
        const styleLinks = [...document.querySelectorAll('link[rel="stylesheet"]')].map(link => `<link rel="stylesheet" href="${link.href}">`).join('');
        detailWindow.document.open();
        detailWindow.document.write(`<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>${title} — Modules</title>${styleLinks}${styles}<style>.module-detail-wrap{max-width:1000px;margin:0 auto;padding:140px 24px 64px}.module-detail-wrap .module-block{transform:none!important}.module-detail-back{position:fixed;z-index:10;top:22px;left:24px;padding:11px 16px;border-radius:999px;background:#fff;color:var(--ink);text-decoration:none;box-shadow:0 8px 24px rgba(43,42,85,.12)}@media(max-width:700px){.module-detail-wrap{padding:100px 16px 40px}.module-detail-back{top:12px;left:16px}}</style></head><body class="modules-page"><a class="module-detail-back" href="/modules.php">← Retour aux modules</a><main class="module-detail-wrap"></main></body></html>`);
        detailWindow.document.querySelector('main').append(moduleCopy);
        detailWindow.document.close();
    });
});
document.querySelectorAll('.react-part-head').forEach(button => {
    button.addEventListener('click', () => {
        const part = button.closest('.react-part');
        const isOpen = part.classList.toggle('is-open');
        button.setAttribute('aria-expanded', String(isOpen));
        const partName = button.querySelector('.module-sub')?.textContent.trim() || 'la partie';
        button.setAttribute('aria-label', `${isOpen ? 'Masquer' : 'Afficher'} ${partName}`);
    });
});
</script>
</main>
</body>
</html>

