<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Undangan Digital Pernikahan Elegan dengan RSVP | NISKALA</title>
  <meta name="description" content="Buat undangan pernikahan digital di NISKALA: RSVP, galeri foto, musik, countdown, dan Google Maps dalam satu link. Beragam template tersedia.">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="{{ url('/') }}">
  <meta name="theme-color" content="#0F241E">
  <link rel="icon" href="{{ asset('storage/favicon.png') }}">

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="NISKALA">
  <meta property="og:title" content="Undangan Digital Pernikahan Elegan dengan RSVP | NISKALA">
  <meta property="og:description" content="RSVP, galeri, musik, countdown, dan peta lokasi dalam satu tautan undangan.">
  <meta property="og:url" content="{{ url('/') }}">
  <meta property="og:image" content="{{ asset('storage/og-cover.jpg') }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Undangan Digital Pernikahan Elegan dengan RSVP | NISKALA">
  <meta name="twitter:description" content="RSVP, galeri, musik, countdown, dan peta lokasi dalam satu tautan undangan.">
  <meta name="twitter:image" content="{{ asset('storage/og-cover.jpg') }}">

  <!-- Structured data -->
  <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [{
          "@@type": "Organization",
          "name": "NISKALA",
          "url": "{{ url('/') }}",
          "logo": "{{ asset('storage/logo.png') }}",
          "email": "hello@niskala.id"
        },
        {
          "@@type": "WebSite",
          "name": "NISKALA",
          "url": "{{ url('/') }}",
          "inLanguage": "id-ID"
        },
        {
          "@@type": "FAQPage",
          "mainEntity": [{
              "@@type": "Question",
              "name": "Apa itu undangan digital NISKALA?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "NISKALA adalah layanan pembuatan undangan pernikahan dan acara digital yang dilengkapi RSVP, galeri foto dan video, musik, hitung mundur, serta peta lokasi dalam satu tautan yang siap dibagikan."
              }
            },
            {
              "@@type": "Question",
              "name": "Apa saja fitur undangan digital NISKALA?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Tersedia 14 fitur, antara lain halaman loading, cover, data tamu, musik otomatis, hitung mundur, kutipan, detail acara, formulir RSVP dan ucapan, galeri foto dan video, Google Maps, informasi rekening atau hadiah, our story, pilihan bahasa, dan ragam template."
              }
            },
            {
              "@@type": "Question",
              "name": "Apakah undangan bisa menampilkan nama tamu secara personal?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Bisa. Fitur data tamu memungkinkan kamu mengelola daftar nama tamu dan membuat tautan personal sehingga setiap undangan tampil dengan nama penerimanya."
              }
            },
            {
              "@@type": "Question",
              "name": "Bahasa apa saja yang tersedia?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Undangan dapat disesuaikan ke beberapa bahasa, seperti Indonesia, Inggris, dan Jawa, sesuai kebutuhan tamu."
              }
            },
            {
              "@@type": "Question",
              "name": "Bagaimana cara memesan undangan digital di NISKALA?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Masuk atau daftar akun di situs NISKALA, lalu pilih menu Pesan untuk memilih template dan memulai pesanan undanganmu."
              }
            }
          ]
        }
      ]
    }
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Manrope:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --emerald-950: #0F241E;
      --emerald-900: #152F27;
      --emerald-800: #1F3B32;
      --emerald-700: #2C5045;
      --emerald-600: #3B6B5C;
      --gold-300: #E7D2A0;
      --gold-500: #C6A15B;
      --gold-700: #9C7C3F;
      --maroon-700: #6B2430;
      --maroon-600: #8A2F3D;
      --paper: #F3ECE1;
      --paper-dim: #E9DFCE;
      --white: #FFFDF8;
      --ink: #201E19;
      --ink-soft: #544F45;
      --shadow: 0 20px 60px -20px rgba(15, 36, 30, 0.35);
      --ease: cubic-bezier(.22, 1, .36, 1);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }

      * {
        animation-duration: 0.001ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.001ms !important;
      }
    }

    body {
      margin: 0;
      font-family: 'Manrope', sans-serif;
      background: var(--paper);
      color: var(--ink);
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    h1,
    h2,
    h3,
    .display {
      font-family: 'Fraunces', serif;
      font-weight: 500;
      letter-spacing: -0.01em;
      margin: 0;
    }

    .eyebrow {
      font-family: 'Space Mono', monospace;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--gold-700);
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    img {
      max-width: 100%;
      display: block;
    }

    button {
      font-family: inherit;
      cursor: pointer;
    }

    .container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 32px;
    }

    section {
      position: relative;
    }

    ::selection {
      background: var(--gold-300);
      color: var(--emerald-950);
    }

    .hscroll::-webkit-scrollbar {
      height: 6px;
    }

    .hscroll::-webkit-scrollbar-thumb {
      background: var(--gold-500);
      border-radius: 10px;
    }

    .hscroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .feat-track,
    .port-track {
      -webkit-overflow-scrolling: touch;
    }

    /* NAVBAR */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      padding: 22px 0;
      transition: all .4s var(--ease);
      background: transparent;
    }

    .navbar.scrolled {
      padding: 14px 0;
      background: rgba(15, 36, 30, 0.92);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 30px -12px rgba(0, 0, 0, 0.4);
    }

    .nav-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: 'Fraunces', serif;
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--white);
      letter-spacing: 0.01em;
    }

    .logo svg {
      width: 34px;
      height: 34px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 38px;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .logo img {
      height: 44px;
      width: auto;
      object-fit: contain;
    }

    .footer-brand .logo img {
      height: 52px;
      width: auto;
    }

    .nav-links a {
      color: var(--paper);
      font-size: 0.92rem;
      font-weight: 600;
      opacity: 0.85;
      position: relative;
      padding-bottom: 4px;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0;
      height: 1px;
      background: var(--gold-500);
      transition: width .3s var(--ease);
    }

    .nav-links a:hover {
      opacity: 1;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    .nav-cta {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 12px 26px;
      font-size: 0.86rem;
      font-weight: 700;
      border-radius: 999px;
      border: 1px solid transparent;
      transition: all .3s var(--ease);
      white-space: nowrap;
    }

    .btn-outline {
      border-color: rgba(230, 210, 160, 0.55);
      color: var(--paper);
      background: transparent;
    }

    .btn-outline:hover {
      background: var(--gold-500);
      border-color: var(--gold-500);
      color: var(--emerald-950);
    }

    .btn-solid {
      background: var(--gold-500);
      color: var(--emerald-950);
    }

    .btn-solid:hover {
      background: var(--gold-300);
    }

    .btn-line {
      border-color: var(--emerald-800);
      color: var(--emerald-800);
    }

    .btn-line:hover {
      background: var(--emerald-800);
      color: var(--white);
    }

    .burger {
      display: none;
      background: none;
      border: none;
      color: var(--white);
      padding: 10px;
      margin: -10px;
      align-items: center;
      justify-content: center;
    }

    /* HERO */
    .hero {
      background: radial-gradient(120% 90% at 80% -10%, var(--emerald-700), var(--emerald-950) 60%);
      min-height: 100svh;
      display: flex;
      align-items: center;
      padding: 140px 0 90px;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle at 15% 20%, rgba(198, 161, 91, 0.10), transparent 40%), radial-gradient(circle at 85% 80%, rgba(198, 161, 91, 0.08), transparent 45%);
      pointer-events: none;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.05fr 0.95fr;
      gap: 60px;
      align-items: center;
      position: relative;
      z-index: 2;
    }

    .hero-eyebrow {
      color: var(--gold-300);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .hero-eyebrow::before {
      content: '';
      width: 26px;
      height: 1px;
      background: var(--gold-500);
      display: inline-block;
    }

    .hero h1 {
      color: var(--white);
      font-size: clamp(2.4rem, 4.2vw, 3.7rem);
      line-height: 1.08;
      margin-top: 18px;
    }

    .hero h1 em {
      font-style: italic;
      color: var(--gold-300);
      font-weight: 400;
    }

    .hero p.lead {
      color: rgba(243, 236, 225, 0.78);
      font-size: 1.08rem;
      line-height: 1.7;
      max-width: 480px;
      margin-top: 22px;
    }

    .hero-actions {
      display: flex;
      gap: 16px;
      margin-top: 38px;
      flex-wrap: wrap;
    }

    .hero-actions .btn {
      flex: 0 0 auto;
    }

    .hero-stats {
      display: flex;
      gap: 40px;
      margin-top: 56px;
      border-top: 1px solid rgba(231, 210, 160, 0.18);
      padding-top: 26px;
      flex-wrap: wrap;
      row-gap: 20px;
    }

    .hero-stats div strong {
      display: block;
      font-family: 'Fraunces', serif;
      font-size: 1.7rem;
      color: var(--gold-300);
      font-weight: 600;
    }

    .hero-stats div span {
      font-size: 0.78rem;
      color: rgba(243, 236, 225, 0.65);
    }

    /* Envelope */
    .envelope-stage {
      --env-h: 230px;
      position: relative;
      height: calc(var(--env-h) * 2.26);
      display: flex;
      align-items: center;
      justify-content: center;
      perspective: 1600px;
      overflow: visible;
    }

    .envelope {
      position: relative;
      width: 340px;
      height: var(--env-h);
      transform-style: preserve-3d;
    }

    .env-back {
      position: absolute;
      inset: 0;
      background: linear-gradient(160deg, var(--paper-dim), var(--paper));
      border-radius: 6px;
      box-shadow: var(--shadow);
    }

    .env-card{
      position:absolute;
      left:20px; right:20px;
      top:calc(var(--env-h) * -0.652);
      height:calc(var(--env-h) * 0.913);
      background:var(--white);
      border-radius:4px;
      box-shadow:0 30px 50px -20px rgba(0,0,0,0.45);
      display:flex; flex-direction:column; align-items:center; justify-content:center;
      text-align:center;
      padding:18px;
      transform:translateY(calc(var(--env-h) * 0.652));
      opacity:0;
      z-index:8;
      transition:transform 1.1s var(--ease) .5s, opacity 1s var(--ease) .5s;
    }
    .env-card .monogram{
      width:44px; height:44px; border-radius:50%;
      border:1px solid var(--gold-500);
      display:flex; align-items:center; justify-content:center;
      font-family:'Fraunces', serif; font-style:italic; color:var(--gold-700); font-size:1.1rem;
      margin-bottom:10px;
      flex-shrink:0;
    }
    .env-card .names{font-family:'Fraunces', serif; font-size:1.3rem; color:var(--ink);}
    .env-card .date-line{font-family:'Space Mono', monospace; font-size:0.7rem; letter-spacing:0.12em; color:var(--ink-soft); margin-top:8px;}

    .envelope-stage.opened .env-card {
      transform: translateY(-8px);
      opacity: 1;
    }

    .env-flap {
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      height: calc(var(--env-h) * 0.522);
      display: block;
      width: 100%;
      transform-origin: top center;
      transform-style: preserve-3d;
      transition: transform .95s var(--ease);
      z-index: 5;
      overflow: visible;
    }

    .env-flap polygon {
      filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.25));
    }

    .envelope-stage.opened .env-flap {
      transform: rotateX(-180deg);
    }

    .envelope-stage.opened .env-card {
      z-index: 8;
    }

    .env-seal {
      position: absolute;
      left: 50%;
      top: calc(var(--env-h) * 0.278);
      transform: translate(-50%, -50%);
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 30%, var(--maroon-600), var(--maroon-700));
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
      z-index: 6;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Fraunces', serif;
      font-style: italic;
      color: var(--gold-300);
      font-size: 0.95rem;
      transition: opacity .4s ease, transform .4s ease;
    }

    .envelope-stage.opened .env-seal {
      opacity: 0;
      transform: translate(-50%, -50%) scale(0.4);
    }

    .env-shadow {
      position: absolute;
      bottom: -30px;
      left: 10%;
      right: 10%;
      height: 30px;
      background: radial-gradient(ellipse, rgba(0, 0, 0, 0.35), transparent 70%);
      filter: blur(4px);
    }

    /* SECTION HEAD */
    .section-head {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
      margin-bottom: 48px;
    }

    .section-head h2 {
      font-size: clamp(1.9rem, 3vw, 2.6rem);
    }

    .section-head p {
      color: var(--ink-soft);
      max-width: 420px;
      margin-top: 10px;
      line-height: 1.6;
    }

    .arrow-btn {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 1px solid rgba(231, 210, 160, 0.35);
      background: transparent;
      color: var(--gold-300);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all .3s var(--ease);
    }

    .arrow-btn:hover {
      background: var(--gold-500);
      color: var(--emerald-950);
      border-color: var(--gold-500);
    }

    /* FEATURES */
    .features {
      padding: 110px 0;
      background: var(--paper);
    }

    .feat-carousel-wrap {
      position: relative;
    }

    .feat-track {
      display: flex;
      gap: 26px;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      padding: 8px 4px 30px;
      scrollbar-width: thin;
    }

    .feat-card {
      scroll-snap-align: start;
      min-width: 280px;
      max-width: 280px;
      background: var(--white);
      border: 1px solid var(--paper-dim);
      border-radius: 18px;
      padding: 32px 26px;
      display: flex;
      flex-direction: column;
      gap: 18px;
      transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease);
    }

    .feat-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow);
      border-color: var(--gold-500);
    }

    .feat-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: var(--emerald-950);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold-300);
    }

    .feat-icon svg {
      width: 24px;
      height: 24px;
    }

    .feat-card h3 {
      font-family: 'Fraunces', serif;
      font-size: 1.15rem;
      font-weight: 600;
      color: var(--ink);
    }

    .feat-card p {
      font-size: 0.88rem;
      line-height: 1.6;
      color: var(--ink-soft);
      margin: 0;
    }

    .feat-num {
      font-family: 'Space Mono', monospace;
      font-size: 0.7rem;
      color: var(--gold-700);
      letter-spacing: 0.1em;
    }

    .feat-controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
    }

    .feat-controls .arrow-btn {
      border-color: var(--emerald-800);
      color: var(--emerald-800);
    }

    .feat-controls .arrow-btn:hover {
      background: var(--emerald-800);
      color: var(--white);
    }

    .feat-hint {
      font-size: 0.8rem;
      color: var(--ink-soft);
      font-family: 'Space Mono', monospace;
    }

    /* PORTFOLIO */
    .portfolio {
      background: var(--emerald-900);
      padding: 110px 0;
    }

    .portfolio .section-head h2 { color: var(--paper); }
    .portfolio .section-head p  { color: rgba(243, 236, 225, 0.65); }

    .port-track {
      display: flex;
      gap: 24px;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      padding: 16px 4px 24px;
      scrollbar-width: thin;
      scrollbar-color: var(--gold-500) transparent;
    }

    .port-card {
      scroll-snap-align: start;
      flex: 0 0 auto;
      min-width: 250px;
      max-width: 250px;
      aspect-ratio: 9 / 16;
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      background: linear-gradient(160deg, var(--emerald-700), var(--emerald-950));
      border: 1px solid rgba(231, 210, 160, 0.18);
      box-shadow: 0 30px 60px -25px rgba(0, 0, 0, 0.6);
      transition: transform .4s var(--ease), border-color .4s var(--ease), box-shadow .4s var(--ease);
    }

    .port-card:hover {
      transform: translateY(-8px);
      border-color: var(--gold-500);
      box-shadow: 0 40px 70px -25px rgba(0, 0, 0, 0.75);
    }

    .port-media {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: top center;
      transition: transform .8s var(--ease);
    }

    .port-card:hover .port-media { transform: scale(1.06); }

    /* gradasi agar teks selalu terbaca */
    .port-card::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, transparent 50%, rgba(15, 36, 30, 0.94) 100%);
      pointer-events: none;
    }

    .port-info {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 2;
      padding: 22px;
      color: var(--white);
    }

    .port-info .cat {
      display: block;
      font-family: 'Space Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold-300);
    }

    .port-info h3 {
      font-family: 'Fraunces', serif;
      font-style: italic;
      font-size: 1.45rem;
      font-weight: 500;
      line-height: 1.15;
      margin-top: 8px;
    }

    .portfolio-cta {
      text-align: center;
      margin-top: 40px;
    }

    /* FAQ */
    .faq {
      padding: 110px 0;
      background: var(--paper);
    }

    .faq-list {
      max-width: 820px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .faq-item {
      background: var(--white);
      border: 1px solid var(--paper-dim);
      border-radius: 14px;
      padding: 0 24px;
      transition: border-color .3s var(--ease);
    }

    .faq-item[open] {
      border-color: var(--gold-500);
    }

    .faq-item summary {
      cursor: pointer;
      list-style: none;
      padding: 20px 0;
      font-family: 'Fraunces', serif;
      font-size: 1.1rem;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
    }

    .faq-item summary::-webkit-details-marker {
      display: none;
    }

    .faq-item summary::after {
      content: '+';
      font-family: 'Space Mono', monospace;
      color: var(--gold-700);
      font-size: 1.3rem;
      flex-shrink: 0;
    }

    .faq-item[open] summary::after {
      content: '–';
    }

    .faq-item p {
      margin: 0 0 22px;
      color: var(--ink-soft);
      line-height: 1.7;
      font-size: 0.92rem;
    }

    /* FOOTER */
    footer {
      background: var(--emerald-950);
      color: var(--paper);
      padding: 80px 0 30px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.3fr 1fr 1fr 1fr;
      gap: 50px;
    }

    .footer-brand .logo {
      margin-bottom: 16px;
    }

    .footer-brand p {
      color: rgba(243, 236, 225, 0.6);
      font-size: 0.9rem;
      line-height: 1.7;
      max-width: 280px;
    }

    .social-row {
      display: flex;
      gap: 12px;
      margin-top: 22px;
    }

    .social-row a {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1px solid rgba(231, 210, 160, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold-300);
      transition: all .3s var(--ease);
    }

    .social-row a:hover {
      background: var(--gold-500);
      color: var(--emerald-950);
      border-color: var(--gold-500);
    }

    .social-row svg {
      width: 16px;
      height: 16px;
    }

    .foot-col h2 {
      font-family: 'Space Mono', monospace;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--gold-300);
      margin-bottom: 20px;
    }

    .foot-col ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .foot-col a,
    .foot-col li {
      color: rgba(243, 236, 225, 0.75);
      font-size: 0.9rem;
    }

    .foot-col a:hover {
      color: var(--gold-300);
    }

    .foot-bottom {
      margin-top: 70px;
      padding-top: 26px;
      border-top: 1px solid rgba(231, 210, 160, 0.15);
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 14px;
      font-size: 0.8rem;
      color: rgba(243, 236, 225, 0.5);
    }

    .foot-bottom a {
      color: rgba(243, 236, 225, 0.6);
    }

    .foot-bottom a:hover {
      color: var(--gold-300);
    }

    /* RESPONSIVE */
    @media (max-width:920px) {
      .container {
        padding: 0 24px;
      }

      .hero-grid {
        grid-template-columns: 1fr;
        text-align: left;
        gap: 36px;
      }

      .envelope-stage {
        --env-h: 190px;
        order: -1;
        margin-bottom: 4px;
      }

      .hero {
        padding: 120px 0 70px;
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr;
        gap: 36px 24px;
      }

      .features,
      .portfolio,
      .faq {
        padding: 70px 0 80px;
      }

      footer {
        padding: 60px 0 26px;
      }
    }

    @media (max-width:720px) {
      .container {
        padding: 0 20px;
      }

      .nav-links {
        position: fixed;
        top: 0;
        right: 0;
        height: 100dvh;
        width: 80%;
        max-width: 320px;
        background: var(--emerald-950);
        flex-direction: column;
        align-items: flex-start;
        padding: 100px 28px 40px;
        transform: translateX(100%);
        transition: transform .4s var(--ease);
        gap: 26px;
        overflow-y: auto;
      }

      .nav-links.open {
        transform: translateX(0);
      }

      .nav-links a {
        font-size: 1rem;
      }

      .burger {
        display: flex;
      }

      .nav-overlay {
        position: fixed;
        inset: 0;
        z-index: 90;
        background: rgba(15, 36, 30, 0.55);
        opacity: 0;
        pointer-events: none;
        transition: opacity .35s var(--ease);
      }

      .nav-overlay.open {
        opacity: 1;
        pointer-events: auto;
      }

      .nav-cta {
        gap: 10px;
      }

      .nav-cta .btn-outline {
        padding: 10px 18px;
        font-size: 0.8rem;
      }

      .footer-grid {
        grid-template-columns: 1fr;
        gap: 34px;
      }

      .hero {
        padding: 110px 0 60px;
      }

      .hero-grid {
        gap: 36px;
      }

      .envelope-stage {
        --env-h: 160px;
        margin-bottom: 0;
      }

      .envelope {
        width: min(78vw, 280px);
      }

      .env-card {
        left: 14px;
        right: 14px;
      }

      .hero-actions {
        gap: 12px;
      }

      .hero-actions .btn {
        flex: 1 1 auto;
        text-align: center;
      }

      .hero-stats {
        gap: 26px;
        margin-top: 40px;
      }

      .section-head {
        margin-bottom: 32px;
        gap: 16px;
      }

      .section-head h2 {
        font-size: 1.7rem;
      }

      .features,
      .portfolio,
      .faq {
        padding: 56px 0 64px;
      }

      .arrow-btn {
        width: 42px;
        height: 42px;
      }

      .feat-card {
        min-width: 250px;
        max-width: 250px;
        padding: 26px 22px;
      }

      .feat-track {
        gap: 18px;
      }

      .port-card {
        min-width: 190px;
        max-width: 190px;
      }

      .port-track {
        gap: 16px;
      }

      .foot-bottom {
        flex-direction: column;
        gap: 8px;
      }

      footer {
        padding: 50px 0 24px;
      }
    }

    @media (max-width:480px) {
      .container {
        padding: 0 16px;
      }

      .logo {
        font-size: 1.25rem;
      }

      .logo img {
        height: 34px;
      }

      .logo svg {
        width: 28px;
        height: 28px;
      }

      .hero h1 {
        font-size: clamp(1.9rem, 7.5vw, 2.5rem);
      }

      .hero p.lead {
        font-size: 0.98rem;
      }

      .hero-eyebrow {
        font-size: 0.66rem;
      }

      .hero-stats {
        gap: 18px 26px;
      }

      .hero-stats div strong {
        font-size: 1.4rem;
      }

      .envelope-stage {
        --env-h: 135px;
      }

      .envelope {
        width: min(80vw, 240px);
      }

      .feat-card {
        min-width: 78vw;
        max-width: 78vw;
      }

      .port-card {
        min-width: 60vw;
        max-width: 60vw;
      }

      .btn {
        padding: 11px 20px;
        font-size: 0.82rem;
      }

      .section-head p {
        font-size: 0.9rem;
      }

      .faq-item {
        padding: 0 18px;
      }

      .faq-item summary {
        font-size: 1rem;
      }
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar" id="navbar" aria-label="Navigasi utama">
    <div class="container nav-inner">
      <a href="#top" class="logo" aria-label="NISKALA — beranda">
        <img src="{{ asset('storage/logo.png') }}" alt="NISKALA – Undangan Digital Pernikahan" width="200" height="84">
      </a>
      <ul class="nav-links" id="navLinks">
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#template">Template</a></li>
        <li><a href="#faq">FAQ</a></li>
        <li><a href="#footer">Kontak</a></li>
      </ul>
      <div class="nav-cta">
        @auth
        @if (Auth::user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Dashboard</a>
        @else
        <a href="{{ route('ProductCustIndex') }}" class="btn btn-outline">Pesan</a>
        @endif
        @else
        <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
        @endauth
        <button class="burger" id="burgerBtn" aria-label="Buka menu" aria-controls="navLinks" aria-expanded="false">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <path d="M3 6h18M3 12h18M3 18h18" stroke-linecap="round" />
          </svg>
        </button>
      </div>
    </div>
  </nav>
  <div class="nav-overlay" id="navOverlay"></div>

  <main>
    <!-- HERO -->
    <header class="hero" id="top">
      <div class="container hero-grid">
        <div>
          <div class="eyebrow hero-eyebrow">Undangan Digital Untuk Momen Berharga</div>
          <h1>Undangan Digital Pernikahan,<br><em>Kabar Nyata</em> dalam Wujud Maya.</h1>
          <p class="lead">NISKALA membantu kamu merangkai undangan pernikahan dan acara digital yang personal — lengkap dengan RSVP, galeri, musik, hingga peta lokasi, dalam satu tautan yang siap dibagikan.</p>
          <div class="hero-actions">
            <a href="#template" class="btn btn-outline">Lihat Template</a>
            <a href="#fitur" class="btn btn-outline">Jelajahi Fitur</a>
          </div>
        </div>
        <div class="envelope-stage" id="envelopeStage" aria-hidden="true">
          <div class="env-shadow"></div>
          <div class="envelope">
            <div class="env-back"></div>

            <div class="env-card">
              <div class="monogram">N</div>
              <div class="names">NISKALA</div>
              <div class="date-line">12 · 10 · 2026 — SERANG</div>
            </div>


            <svg class="env-flap" viewBox="0 0 100 78" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="flapGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#2C5045" />
                  <stop offset="100%" stop-color="#1F3B32" />
                </linearGradient>
              </defs>
              <polygon points="0,0 100,0 50,78" fill="url(#flapGradient)" stroke="#C6A15B" stroke-width="1.4" vector-effect="non-scaling-stroke" />
            </svg>
            <div class="env-seal">N</div>
          </div>
        </div>
      </div>
    </header>

    <!-- FEATURES -->
    <section class="features" id="fitur" aria-labelledby="fitur-title">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Fitur Lengkap</div>
            <h2 id="fitur-title">Semua yang dibutuhkan, dalam satu undangan pernikahan digital.</h2>
            <p>Geser untuk menjelajahi 14 fitur yang membuat undangan digitalmu terasa personal dan fungsional.</p>
          </div>
          <span class="feat-hint">← geser atau gunakan panah →</span>
        </div>

        <div class="feat-carousel-wrap">
          <div class="feat-track" id="featTrack">

            <article class="feat-card"><span class="feat-num">01</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <rect x="4" y="5" width="16" height="14" rx="2" />
                  <path d="M4 7l8 6 8-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg></div>
              <h3>Halaman Cover</h3>
              <p>Sampul depan dengan nama pasangan dan tanggal acara sebagai gerbang pembuka undangan.</p>
            </article>

            <article class="feat-card"><span class="feat-num">02</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <circle cx="9" cy="8" r="3" />
                  <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" stroke-linecap="round" />
                  <path d="M16 5.5c1.5.4 2.5 1.7 2.5 3.2S17.5 11.4 16 11.8" stroke-linecap="round" />
                  <path d="M19 14c1.8.6 3 2.3 3 4.2" stroke-linecap="round" />
                </svg></div>
              <h3>Data Tamu</h3>
              <p>Kelola daftar nama tamu dan tautan personal agar tiap undangan tampil dengan nama penerima.</p>
            </article>

            <article class="feat-card"><span class="feat-num">03</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path d="M9 18V6l10-2v12" stroke-linecap="round" stroke-linejoin="round" />
                  <circle cx="6.5" cy="18.5" r="2.5" />
                  <circle cx="16.5" cy="16.5" r="2.5" />
                </svg></div>
              <h3>Musik Auto Play</h3>
              <p>Lagu favorit terputar otomatis saat undangan dibuka, menghidupkan suasana yang sesuai tema.</p>
            </article>

            <article class="feat-card"><span class="feat-num">04</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <circle cx="12" cy="13" r="7" />
                  <path d="M12 9v4l2.5 2" stroke-linecap="round" />
                  <path d="M9 2h6M12 2v3" stroke-linecap="round" />
                </svg></div>
              <h3>Hitung Mundur Acara</h3>
              <p>Countdown real-time menuju hari bahagia, menumbuhkan antisipasi bagi para tamu undangan.</p>
            </article>

            <article class="feat-card"><span class="feat-num">05</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path d="M7 8c-2 0-3 1.5-3 3.5S5 15 7 15" stroke-linecap="round" />
                  <path d="M17 8c-2 0-3 1.5-3 3.5S15 15 17 15" stroke-linecap="round" />
                </svg></div>
              <h3>Kutipan / Quotes</h3>
              <p>Sisipkan kutipan cinta, ayat, atau puisi pilihan yang menggambarkan makna hari spesial kalian.</p>
            </article>

            <article class="feat-card"><span class="feat-num">06</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 8h.01M11 12h1v5h1" stroke-linecap="round" stroke-linejoin="round" />
                </svg></div>
              <h3>Informasi Detail Acara</h3>
              <p>Jadwal akad, resepsi, dresscode, hingga protokol acara tersaji rapi dan mudah dibaca tamu.</p>
            </article>

            <article class="feat-card"><span class="feat-num">07</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path d="M4 4h16v16H4z" />
                  <path d="M8 9h8M8 13h8M8 17h5" stroke-linecap="round" />
                  <path d="M16 3v4M8 3v4" stroke-linecap="round" />
                </svg></div>
              <h3>Formulir RSVP</h3>
              <p>Tamu dapat mengonfirmasi kehadiran dan jumlah tamu langsung dari halaman undangan.</p>
            </article>

            <article class="feat-card"><span class="feat-num">08</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path d="M21 11.5a8.4 8.4 0 01-8.9 8.4 8.5 8.5 0 01-3.5-.8L3 20l1-4.4A8.4 8.4 0 013.6 11 8.5 8.5 0 0112 3a8.5 8.5 0 019 8.5z" stroke-linejoin="round" />
                </svg></div>
              <h3>Formulir Ucapan</h3>
              <p>Kolom doa dan ucapan dari tamu tersimpan otomatis dan dapat ditampilkan sebagai kenangan.</p>
            </article>

            <article class="feat-card"><span class="feat-num">09</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <rect x="3" y="5" width="18" height="14" rx="2" />
                  <circle cx="9" cy="10" r="1.6" />
                  <path d="M3 16l5-4 4 3 3-2 6 5" stroke-linecap="round" stroke-linejoin="round" />
                </svg></div>
              <h3>Galeri Foto &amp; Video</h3>
              <p>Rangkaian momen prewedding ditampilkan dalam galeri interaktif yang bisa diputar dan diperbesar.</p>
            </article>

            <article class="feat-card"><span class="feat-num">10</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z" stroke-linejoin="round" />
                  <circle cx="12" cy="9.5" r="2.3" />
                </svg></div>
              <h3>Koneksi Google Maps</h3>
              <p>Titik lokasi acara terhubung langsung ke Google Maps agar tamu tak tersesat menuju venue.</p>
            </article>

            <article class="feat-card"><span class="feat-num">11</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <rect x="3" y="7" width="18" height="12" rx="2" />
                  <path d="M3 10h18" />
                  <path d="M7 15h4" stroke-linecap="round" />
                  <path d="M8 7V5.5A1.5 1.5 0 019.5 4h5A1.5 1.5 0 0116 5.5V7" />
                </svg></div>
              <h3>Informasi Rekening / Hadiah</h3>
              <p>Nomor rekening dan alamat kado tersaji sopan bagi tamu yang ingin memberi tanda kasih.</p>
            </article>

            <article class="feat-card"><span class="feat-num">12</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path d="M4 19V6a2 2 0 012-2h9l5 5v10a1 1 0 01-1 1H6a2 2 0 01-2-2z" stroke-linejoin="round" />
                  <path d="M8 13h8M8 17h5" stroke-linecap="round" />
                </svg></div>
              <h3>Our Story</h3>
              <p>Rangkaian kisah perjalanan cinta ditampilkan sebagai linimasa yang hangat dan personal.</p>
            </article>

            <article class="feat-card"><span class="feat-num">13</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M3 12h18M12 3c2.5 2.5 2.5 15 0 18M12 3c-2.5 2.5-2.5 15 0 18" />
                </svg></div>
              <h3>Penyesuaian Bahasa</h3>
              <p>Pilih bahasa undangan — Indonesia, Inggris, Jawa, dan lainnya — sesuai kebutuhan tamu.</p>
            </article>

            <article class="feat-card"><span class="feat-num">14</span>
              <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <rect x="3" y="3" width="7" height="7" rx="1.2" />
                  <rect x="14" y="3" width="7" height="7" rx="1.2" />
                  <rect x="3" y="14" width="7" height="7" rx="1.2" />
                  <rect x="14" y="14" width="7" height="7" rx="1.2" />
                </svg></div>
              <h3>Ragam Template</h3>
              <p>Puluhan pilihan desain yang terus bertambah, dari klasik hingga kontemporer, siap dikustomisasi.</p>
            </article>

          </div>
          <div class="feat-controls">
            <span class="eyebrow" style="color:var(--ink-soft);">14 fitur tersedia</span>
            <div style="display:flex;gap:14px;">
              <button class="arrow-btn" id="featPrev" aria-label="Sebelumnya">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                  <path d="M15 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <button class="arrow-btn" id="featNext" aria-label="Berikutnya">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                  <path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

     <!-- ============ PORTFOLIO ============ -->
    <section class="portfolio" id="template">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">template</div>
              <h2>Koleksi Template Undangan Digital Pernikahan Elegan dari NISKALA</h2>
              <p>Temukan berbagai pilihan template undangan pernikahan digital dengan desain eksklusif, mulai dari gaya modern elegan hingga sentuhan tradisional, yang dirancang untuk mengabadikan setiap momen istimewa Anda.</p>
          </div>
        </div>

        @php
          $portfolio = [
            ['Emerald Classic',  'sHtZrnMzfpgfoYjyUpiArWJzodfUlmvK4zeRJOhp.png', '#2C5045'],
            ['Burgundy Classic', 'eveNPOn2vLIted8flGxkyAzoIZDHePVsrkpMzrDD.png', '#8A2F3D'],
            ['Serene Botanica',  '4aOiawoPYBTQ7udvIfyUAjrByRShT1JfuAOM1gTa.png', '#3B6B5C'],
            ['Dear Love',        '9Bm8J7GxAEalfGITtUgl2UtYZtm587b14HehcXB0.png', '#9C7C3F'],
            ['Aurellia',         'TB9IX1Xtw3q5fcaqkIWunoJWzUAiYnwI9gbhquL4.png', '#5a02c7'],
          ];
        @endphp

        <div class="port-track hscroll" id="portTrack" tabindex="0" aria-label="Galeri template undangan">
          @foreach ($portfolio as [$nama, $file, $warna])
            <article class="port-card" style="background:linear-gradient(160deg, {{ $warna }}, #0F241E);">
              <img class="port-media"
                  src="{{ asset('storage/product-photo/' . $file) }}"
                  alt="Template undangan digital {{ $nama }}"
                  loading="lazy" decoding="async">
              <div class="port-info">
                <span class="cat">Template</span>
                <h3>{{ $nama }}</h3>
              </div>
            </article>
          @endforeach
        </div>

        <div class="portfolio-cta">
          <a href="{{ route('login') }}" class="btn btn-solid">Lihat Semua template</a>
        </div>
      </div>
    </section>

    <!-- FAQ (teks harus sama dengan FAQPage JSON-LD di <head>) -->
    <section class="faq" id="faq" aria-labelledby="faq-title">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">FAQ</div>
            <h2 id="faq-title">Pertanyaan seputar undangan digital.</h2>
          </div>
        </div>
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>Apa itu undangan digital NISKALA?</summary>
            <p>NISKALA adalah layanan pembuatan undangan pernikahan dan acara digital yang dilengkapi RSVP, galeri foto dan video, musik, hitung mundur, serta peta lokasi dalam satu tautan yang siap dibagikan.</p>
          </details>
          <details class="faq-item">
            <summary>Apa saja fitur undangan digital NISKALA?</summary>
            <p>Tersedia 14 fitur, antara lain cover, data tamu, musik otomatis, hitung mundur, kutipan, detail acara, formulir RSVP dan ucapan, galeri foto dan video, Google Maps, informasi rekening atau hadiah, our story, pilihan bahasa, dan ragam template.</p>
          </details>
          <details class="faq-item">
            <summary>Apakah undangan bisa menampilkan nama tamu secara personal?</summary>
            <p>Bisa. Fitur data tamu memungkinkan kamu mengelola daftar nama tamu dan membuat tautan personal sehingga setiap undangan tampil dengan nama penerimanya.</p>
          </details>
          <details class="faq-item">
            <summary>Bahasa apa saja yang tersedia?</summary>
            <p>Undangan dapat disesuaikan ke beberapa bahasa, seperti Indonesia, Inggris, dan Jawa, sesuai kebutuhan tamu.</p>
          </details>
          <details class="faq-item">
            <summary>Bagaimana cara memesan undangan digital di NISKALA?</summary>
            <p>Masuk atau daftar akun di situs NISKALA, lalu pilih menu Pesan untuk memilih template dan memulai pesanan undanganmu.</p>
          </details>
        </div>
      </div>
    </section>
  </main>

 

  <!-- FOOTER -->
  <footer id="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="#top" class="logo" aria-label="NISKALA — kembali ke atas">
            <img src="{{ asset('storage/logo.png') }}" alt="NISKALA – Undangan Digital Pernikahan" width="220" height="92" loading="lazy">
          </a>
          <p>Merangkai undangan digital yang personal, elegan, dan mudah dibagikan — untuk momen yang hanya terjadi sekali seumur hidup.</p>
          <div class="social-row">
            <a href="https://www.instagram.com/niskala.undangan" aria-label="Instagram NISKALA" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <rect x="3" y="3" width="18" height="18" rx="5" />
                <circle cx="12" cy="12" r="4" />
                <circle cx="17.2" cy="6.8" r="1" />
              </svg></a>
            <a href="http://tiktok.com/@niskala.undangan" aria-label="TikTok NISKALA" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path d="M14 4v10.5a3.5 3.5 0 11-3-3.46" stroke-linecap="round" />
                <path d="M14 4c.4 2.2 2 4 4.5 4.2" stroke-linecap="round" />
              </svg></a>
            <a href="#" aria-label="WhatsApp NISKALA" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path d="M7 17l-3 1 1-3a7.5 7.5 0 113 3z" stroke-linejoin="round" />
              </svg></a>
            <a href="#" aria-label="YouTube NISKALA" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <rect x="3" y="6" width="18" height="12" rx="3" />
                <path d="M11 10l4 2-4 2z" fill="currentColor" stroke="none" />
              </svg></a>
          </div>
        </div>

        <div class="foot-col">
          <h2>Navigasi</h2>
          <ul>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#">Blog</a></li>
          </ul>
        </div>

        <div class="foot-col">
          <h2>Kontak</h2>
          <ul>
            <li><a href="mailto:niskala0019@gmail.com">niskala0019@gmail.com</a></li>
            <li>+62 859 1028 68989</li>
            <li>+62 881 1191 665</li>
          </ul>
        </div>

        <div class="foot-col">
          <h2>Legal</h2>
          <ul>
            <li><a href="#">Syarat &amp; Ketentuan</a></li>
            <li><a href="#">Kebijakan Privasi</a></li>
            <li><a href="#">Kebijakan Refund</a></li>
          </ul>
        </div>
      </div>

      <div class="foot-bottom">
        <span>© 2026 NISKALA Undangan Digital. Seluruh hak cipta dilindungi.</span>
        <span>Dibuat dengan hangat untuk cerita-cerita bahagia.</span>
      </div>
    </div>
  </footer>

  <script>
    (function() {
      var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      /* Navbar scroll state */
      var navbar = document.getElementById('navbar');
      window.addEventListener('scroll', function() {
        if (window.scrollY > 40) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      }, {
        passive: true
      });

      /* Mobile menu */
      var burger = document.getElementById('burgerBtn');
      var navLinks = document.getElementById('navLinks');
      var navOverlay = document.getElementById('navOverlay');

      function closeMenu() {
        navLinks.classList.remove('open');
        navOverlay.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }

      function openMenu() {
        navLinks.classList.add('open');
        navOverlay.classList.add('open');
        burger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
      }
      burger.addEventListener('click', function() {
        if (navLinks.classList.contains('open')) {
          closeMenu();
        } else {
          openMenu();
        }
      });
      navOverlay.addEventListener('click', closeMenu);
      navLinks.querySelectorAll('a').forEach(function(a) {
        a.addEventListener('click', closeMenu);
      });
      window.addEventListener('resize', function() {
        if (window.innerWidth > 720) {
          closeMenu();
        }
      });

      /* Envelope opening animation */
      var stage = document.getElementById('envelopeStage');
      setTimeout(function() {
        stage.classList.add('opened');
      }, reduceMotion ? 50 : 700);

      /* Feature carousel */
      var featTrack = document.getElementById('featTrack');

      function featScroll(dir) {
        var card = featTrack.querySelector('.feat-card');
        var amount = (card.offsetWidth + 26) * 2 * dir;
        featTrack.scrollBy({
          left: amount,
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
      }
      document.getElementById('featPrev').addEventListener('click', function() {
        featScroll(-1);
      });
      document.getElementById('featNext').addEventListener('click', function() {
        featScroll(1);
      });

      /* Portfolio carousel (wheel -> horizontal, tanpa menahan scroll halaman) */
      var portTrack = document.getElementById('portTrack');
      portTrack.addEventListener('wheel', function(e) {
        if (Math.abs(e.deltaY) <= Math.abs(e.deltaX)) return;
        var max = portTrack.scrollWidth - portTrack.clientWidth;
        var atStart = portTrack.scrollLeft <= 0 && e.deltaY < 0;
        var atEnd = portTrack.scrollLeft >= max - 1 && e.deltaY > 0;
        if (atStart || atEnd) return; // lepas ke scroll halaman
        e.preventDefault();
        portTrack.scrollLeft += e.deltaY;
      }, { passive: false });
    })();
  </script>
</body>

</html>