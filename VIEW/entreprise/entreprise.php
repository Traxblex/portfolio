<!--
  PAGE « ENTREPRISE D'ALTERNANCE »
  Mise en page Bootstrap 5.3 + Bootstrap Icons (déjà chargés dans VIEW/layout/header.php), sans CSS ni JavaScript propre.
  Même principe que les pages Veille et BTS SIO : l'attribut style de la <section> remplace la couleur « primary »
  de Bootstrap par le bleu du site (#1387c1) et le fond des cartes par --surface-color.
  Les chiffres du groupe sont arrondis : vérifie-les sur group.bnpparibas avant ta soutenance.
-->
<title>ENTREPRISE - ALLAMA</title>
<main id="main">
  <section id="entreprise" class="section" data-bs-theme="dark" aria-labelledby="entreprise-titre"
           style="--bs-primary-rgb: 19, 135, 193; --bs-link-color-rgb: 79, 176, 224; --bs-link-hover-color-rgb: 19, 135, 193; --bs-body-bg: var(--surface-color, #141f26);">
    <div class="container" data-aos="fade-up">

      <!-- ================= EN-TÊTE ================= -->
      <div class="section-title">
        <h2 id="entreprise-titre">Mon entreprise d'alternance</h2>
        <p>BNP Paribas · Montreuil</p>
      </div>

      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-4 text-center" data-aos="zoom-in" data-aos-delay="150">
          <div class="bg-white rounded-4 p-4 d-inline-block">
            <img src="public/assets/img/entreprise/bnpp_logo.webp" alt="Logo de BNP Paribas" class="img-fluid" style="max-height: 160px;">
          </div>
        </div>

        <div class="col-lg-8">
          <p class="mb-4">
            BNP Paribas est un groupe bancaire international dont le siège est à Paris. Il est présent dans plus de
            60 pays et compte plus de 170 000 collaborateurs. Ses équipes informatiques construisent et font tourner
            les applications utilisées par la banque et par ses clients.
          </p>

          <div class="row row-cols-2 row-cols-md-4 g-3 text-center mb-4">
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-person-badge fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">DevOps</p>
                <p class="small opacity-75 mb-0">Alternant</p>
              </div>
            </div>
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-calendar-range fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">2025</p>
                <p class="small opacity-75 mb-0">à aujourd'hui</p>
              </div>
            </div>
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-geo-alt fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">Montreuil</p>
                <p class="small opacity-75 mb-0">Seine-Saint-Denis</p>
              </div>
            </div>
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-bank fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">Banque</p>
                <p class="small opacity-75 mb-0">et finance</p>
              </div>
            </div>
          </div>

          <div class="border-start border-4 border-primary bg-body rounded-end p-3">
            <p class="text-uppercase small fw-bold text-primary mb-1">Mon rôle</p>
            <p class="mb-0">
              J'y prépare mon <a href="index.php?page=bts_sio">BTS SIO SLAM</a> en alternance. Au sein d'une équipe DevOps,
              j'aide à automatiser les déploiements et à surveiller le bon fonctionnement des applications.
            </p>
          </div>
        </div>
      </div>

      <!-- ================= LE GROUPE ================= -->
      <h3 class="h4 mb-3"><i class="bi bi-buildings text-primary me-2" aria-hidden="true"></i>Le groupe en bref</h3>
      <p class="small opacity-75 mb-4">BNP Paribas s'organise autour de trois grands pôles d'activité.</p>
      <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">

        <div class="col" data-aos="fade-up" data-aos-delay="100">
          <div class="card h-100 border-primary-subtle">
            <div class="card-body">
              <i class="bi bi-people fs-3 text-primary" aria-hidden="true"></i>
              <h4 class="h6 fw-bold mt-2">Banque des particuliers et des entreprises</h4>
              <p class="small mb-0">Les agences, les comptes, les crédits et les services de paiement du quotidien.</p>
            </div>
          </div>
        </div>

        <div class="col" data-aos="fade-up" data-aos-delay="200">
          <div class="card h-100 border-primary-subtle">
            <div class="card-body">
              <i class="bi bi-graph-up-arrow fs-3 text-primary" aria-hidden="true"></i>
              <h4 class="h6 fw-bold mt-2">Banque de financement et d'investissement</h4>
              <p class="small mb-0">Le financement des grandes entreprises et des institutions, et les opérations sur les marchés.</p>
            </div>
          </div>
        </div>

        <div class="col" data-aos="fade-up" data-aos-delay="300">
          <div class="card h-100 border-primary-subtle">
            <div class="card-body">
              <i class="bi bi-shield-check fs-3 text-primary" aria-hidden="true"></i>
              <h4 class="h6 fw-bold mt-2">Investissement et protection</h4>
              <p class="small mb-0">L'assurance, la gestion d'actifs et la gestion de patrimoine.</p>
            </div>
          </div>
        </div>

      </div>

      <!-- ================= MISSIONS ================= -->
      <!-- À ADAPTER : précise chaque mission avec un exemple concret que tu as réalisé. -->
      <h3 class="h4 mb-3"><i class="bi bi-list-check text-primary me-2" aria-hidden="true"></i>Mes missions</h3>
      <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">

        <div class="col">
          <article class="card h-100 border-primary-subtle shadow-sm">
            <div class="card-body d-flex flex-column gap-2">
              <span class="badge rounded-pill text-bg-primary align-self-start"><i class="bi bi-gear-wide-connected me-1" aria-hidden="true"></i>Automatisation</span>
              <h4 class="card-title h6 fw-bold mb-0">Automatiser les tâches avec Ansible</h4>
              <p class="card-text small mb-0">
                Écrire des scripts (playbooks) qui installent et configurent les serveurs de la même façon à chaque fois,
                au lieu de répéter les manipulations à la main.
              </p>
            </div>
          </article>
        </div>

        <div class="col">
          <article class="card h-100 border-primary-subtle shadow-sm">
            <div class="card-body d-flex flex-column gap-2">
              <span class="badge rounded-pill text-bg-primary align-self-start"><i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>CI/CD</span>
              <h4 class="card-title h6 fw-bold mb-0">Construire des pipelines GitLab</h4>
              <p class="card-text small mb-0">
                Mettre en place des chaînes qui testent et déploient le code automatiquement à chaque modification
                poussée sur le dépôt.
              </p>
            </div>
          </article>
        </div>

        <div class="col">
          <article class="card h-100 border-primary-subtle shadow-sm">
            <div class="card-body d-flex flex-column gap-2">
              <span class="badge rounded-pill text-bg-primary align-self-start"><i class="bi bi-activity me-1" aria-hidden="true"></i>Supervision</span>
              <h4 class="card-title h6 fw-bold mb-0">Surveiller les applications avec Dynatrace</h4>
              <p class="card-text small mb-0">
                Suivre les performances et les erreurs des applications pour repérer un problème avant qu'il ne gêne
                les utilisateurs.
              </p>
            </div>
          </article>
        </div>

      </div>

      <!-- ================= PARCOURS + OUTILS ================= -->
      <div class="row g-4 mb-5">

        <div class="col-lg-7">
          <div class="bg-body rounded-3 p-4 h-100">
            <p class="text-uppercase small fw-bold text-primary mb-3">Mon parcours chez BNP Paribas</p>
            <ol class="list-unstyled d-flex flex-column gap-3 mb-0">
              <li class="d-flex gap-3">
                <i class="bi bi-circle-fill text-primary small mt-1" aria-hidden="true"></i>
                <div>
                  <p class="fw-semibold mb-1">2023 – 2025 · Stages en développement web</p>
                  <p class="small opacity-75 mb-0">Premiers pas dans l'équipe : un système de suivi de commandes et un trombinoscope en HTML/CSS.</p>
                </div>
              </li>
              <li class="d-flex gap-3">
                <i class="bi bi-circle-fill text-primary small mt-1" aria-hidden="true"></i>
                <div>
                  <p class="fw-semibold mb-1">2025 – aujourd'hui · Alternance DevOps</p>
                  <p class="small opacity-75 mb-0">Automatisation, intégration et déploiement continus, supervision des applications.</p>
                </div>
              </li>
            </ol>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="bg-body rounded-3 p-4 h-100">
            <p class="text-uppercase small fw-bold text-primary mb-3">Outils que j'utilise</p>
            <div class="d-flex flex-wrap gap-2 mb-4">
              <span class="badge bg-secondary-subtle text-body fs-6 fw-normal">Ansible</span>
              <span class="badge bg-secondary-subtle text-body fs-6 fw-normal">GitLab CI/CD</span>
              <span class="badge bg-secondary-subtle text-body fs-6 fw-normal">Git</span>
              <span class="badge bg-secondary-subtle text-body fs-6 fw-normal">Dynatrace</span>
            </div>
            <p class="text-uppercase small fw-bold text-primary mb-2">Ce que l'alternance m'apporte</p>
            <p class="small mb-0">
              Travailler en équipe sur de vrais projets, respecter les règles de sécurité d'une banque et
              documenter ce que je fais pour que d'autres puissent le reprendre.
            </p>
          </div>
        </div>

      </div>

      <!-- ================= LIENS ================= -->
      <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
        <a href="index.php?page=projet" class="btn btn-primary"><i class="bi bi-code-slash me-2" aria-hidden="true"></i>Voir mes projets</a>
        <a href="index.php?page=cv" class="btn btn-outline-primary"><i class="bi bi-file-earmark-person me-2" aria-hidden="true"></i>Voir mon CV</a>
      </div>

    </div>
  </section>
</main>
