<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pop Code</title>
    <link
      rel="shortcut icon"
      href="/public/assets/logo-pop-code.png"
      type="image/x-icon"
    />

    <!-- Css globale -->
    <link rel="stylesheet" href="../css/main.css" />

    <!-- Css de la page -->
    <link rel="stylesheet" href="../css/jeu.css" />

    <!-- Font "Space Grotesk" -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap"
      rel="stylesheet"
    />

    <!-- Font "Ubuntu" -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Font "Space Mono" -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <dialog class="saisie" aria-label="Saisie d’un langage" id="languageDialog">
    <form method="dialog">
      <button class="saisie__close" aria-label="Fermer">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 1l22 22M23 1L1 23"/></svg>
      </button>
    </form>
    <input class="saisie__input" type="text" aria-label="Nom du langage" autocomplete="off" autocapitalize="off" spellcheck="false" id="languageInput">
    <p class="saisie__hint">Tape un nom de langage de programmation</p>
  </dialog>
    <main class="scene">
      <div class="zoom">
            <img class="media" src="../assets/room.jpg" alt="test1">
        </div>
    </main>

    <header>
      <div class="panel score">
        <span class="vertical-label">Score</span>
        <div>
          <p class="score__count"><strong>14</strong> <span>/ 27</span></p>
          <div class="score__lives" role="img" aria-label="3 vies">
            <i></i><i></i><i></i>
          </div>
        </div>
      </div>

      <div class="header__actions">
        <button type="button" class="panel btn">
          <svg
            width="13"
            height="15"
            viewBox="0 0 13 15"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M6.14027 14.287C5.28779 14.287 4.48902 14.1253 3.74398 13.802C2.99893 13.4787 2.35032 13.041 1.79814 12.4888C1.24597 11.9366 0.808226 11.288 0.484916 10.5429C0.161607 9.79789 -4.75645e-05 9.00073 -4.75645e-05 8.15146H1.51662C1.51662 9.43813 1.96542 10.5296 2.863 11.4259C3.76058 12.3222 4.85272 12.7703 6.13941 12.7703C7.4261 12.7703 8.51758 12.3218 9.41386 11.4247C10.3101 10.5277 10.7583 9.43526 10.7583 8.14747C10.7583 6.86079 10.3098 5.76932 9.41271 4.87304C8.51567 3.97677 7.42325 3.52863 6.13546 3.52863H6.03148L7.03293 4.53008L6.05575 5.54059L3.28546 2.7703L6.05575 3.8147e-06L7.03293 1.0145L6.03546 2.01196H6.13546C6.98814 2.01196 7.78682 2.17362 8.5315 2.49692C9.27617 2.82023 9.92526 3.25798 10.4788 3.81015C11.0323 4.36232 11.4707 5.01035 11.794 5.75423C12.1173 6.49811 12.2789 7.29594 12.2789 8.14771C12.2789 8.99948 12.1173 9.79789 11.794 10.5429C11.4707 11.288 11.0329 11.9366 10.4808 12.4888C9.92858 13.041 9.28024 13.4787 8.53574 13.802C7.79124 14.1253 6.99275 14.287 6.14027 14.287Z"
              fill="#F8ACFF"
            />
          </svg>

          Recommencer
        </button>
        <button type="button" class="logo">Pop<br />Code</button>
      </div>
    </header>

    <div class="panel zoom_old">
      <span class="vertical-label">Zoom</span>
      <button type="button" aria-label="Zoomer">+</button>
      <input
        type="range"
        min="0"
        max="100"
        value="45"
        aria-label="Niveau de zoom"
      />
      <button type="button" aria-label="Dézoomer">−</button>
    </div>

    <!-- <div class="zoomControls">
            <div class="zoomControl">-</div>
            <div class="zoomBar">
                <div class="zoomInitialBar"></div>
                <div class="zoomProgress"></div>
            </div>
            <div class="zoomControl">+</div>
            <div class="zoomText">Zoom</div>
        </div> -->

    <footer>
      <button type="button" class="panel btn">
        <svg class="icon-secondary" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M7 4h10l5 8-5 8H7l-5-8z" />
        </svg>
        Langages trouvés
      </button>

      <p class="panel hint">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path
            d="M3 5h18v14H3zM7 9h.01M12 9h.01M17 9h.01M7 12h.01M12 12h.01M17 12h.01M8 16h8"
          />
        </svg>
        Tapes le nom d’un langage de programmation directement sur ton clavier
      </p>

      <div class="footer__end">
        <button type="button" class="panel btn">
          <svg class="icon-primary" viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M4 4h12l4 4v12H4zM8 4v5h7V4M9 17a3 3 0 1 0 6 0a3 3 0 1 0-6 0"
            />
          </svg>
          Sauvegarde
        </button>
        <a href="#" class="legal">Mentions légales</a>
      </div>
    </footer>
    <script src="../js/zoom.js"></script>
    <script src="../js/jeu.js"></script>
  </body>
</html>
