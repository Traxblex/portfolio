<!--
  PAGE « BTS SIO »
  Mise en page Bootstrap 5.3 + Bootstrap Icons (déjà chargés dans VIEW/layout/header.php), sans CSS ni JavaScript propre.
  Même principe que la page Veille : l'attribut style de la <section> remplace la couleur « primary » de Bootstrap
  par le bleu du site (#1387c1) et le fond des cartes par --surface-color.
-->
<title>BTS SIO - ALLAMA</title>
<main id="main">
  <section id="bts-sio" class="section" data-bs-theme="dark" aria-labelledby="bts-titre"
           style="--bs-primary-rgb: 19, 135, 193; --bs-link-color-rgb: 79, 176, 224; --bs-link-hover-color-rgb: 19, 135, 193; --bs-body-bg: var(--surface-color, #141f26);">
    <div class="container" data-aos="fade-up">

      <!-- ================= EN-TÊTE ================= -->
      <div class="section-title">
        <h2 id="bts-titre">BTS SIO</h2>
        <p>Services Informatiques aux Organisations</p>
      </div>

      <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
          <p class="mb-4">
            Le BTS SIO est un diplôme d'État de niveau Bac+2 qui se prépare en deux ans. Il forme des techniciens
            capables de gérer le parc informatique d'une organisation, d'en assurer la sécurité et, selon l'option,
            de développer ses applications (SLAM) ou d'administrer ses réseaux (SISR).
          </p>

          <div class="row row-cols-2 row-cols-md-4 g-3 text-center mb-4">
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-mortarboard fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">Bac+2</p>
                <p class="small opacity-75 mb-0">Niveau 5</p>
              </div>
            </div>
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-calendar-range fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">2 ans</p>
                <p class="small opacity-75 mb-0">de formation</p>
              </div>
            </div>
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-diagram-2 fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">2 options</p>
                <p class="small opacity-75 mb-0">SLAM ou SISR</p>
              </div>
            </div>
            <div class="col">
              <div class="bg-body rounded-3 p-3 h-100">
                <i class="bi bi-briefcase fs-3 text-primary" aria-hidden="true"></i>
                <p class="fw-bold mb-0 mt-1">Alternance</p>
                <p class="small opacity-75 mb-0">ou stages</p>
              </div>
            </div>
          </div>

          <div class="border-start border-4 border-primary bg-body rounded-end p-3">
            <p class="text-uppercase small fw-bold text-primary mb-1">Mon parcours</p>
            <p class="mb-0">
              Je prépare le BTS SIO option <strong>SLAM</strong> depuis 2025, en alternance chez
              <a href="index.php?page=entreprise">BNP Paribas</a>, dans une équipe DevOps.
            </p>
          </div>
        </div>
      </div>

      <!-- ================= LES DEUX OPTIONS ================= -->
      <h3 class="h4 mb-3"><i class="bi bi-signpost-split text-primary me-2" aria-hidden="true"></i>Les deux options</h3>
      <p class="small opacity-75 mb-4">La première année est en grande partie commune. L'option choisie oriente ensuite les cours et les projets.</p>

      <div class="row row-cols-1 row-cols-lg-2 g-4 mb-5">

        <div class="col" data-aos="fade-up" data-aos-delay="100">
          <article class="card h-100 border-primary shadow-sm">
            <img src="public/assets/img/bts_sio/sio_slam.avif" class="card-img-top object-fit-cover" style="height: 220px;" alt="Illustration de l'option SLAM">
            <div class="card-body d-flex flex-column gap-3">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge text-bg-primary fs-6">SLAM</span>
                <span class="badge rounded-pill border border-primary text-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Mon option</span>
              </div>
              <h4 class="card-title h5 fw-bold mb-0">Solutions Logicielles et Applications Métiers</h4>
              <p class="card-text mb-0">
                Concevoir, développer, tester et maintenir des applications web, mobiles ou bureautiques,
                ainsi que les bases de données qui les alimentent.
              </p>
              <div>
                <p class="small fw-semibold text-primary mb-2">Ce qu'on y apprend</p>
                <div class="d-flex flex-wrap gap-2">
                  <span class="badge bg-secondary-subtle text-body">PHP</span>
                  <span class="badge bg-secondary-subtle text-body">JavaScript</span>
                  <span class="badge bg-secondary-subtle text-body">SQL</span>
                  <span class="badge bg-secondary-subtle text-body">Programmation objet</span>
                  <span class="badge bg-secondary-subtle text-body">Modèle MVC</span>
                  <span class="badge bg-secondary-subtle text-body">Git</span>
                  <span class="badge bg-secondary-subtle text-body">Tests</span>
                  <span class="badge bg-secondary-subtle text-body">Sécurité du code</span>
                </div>
              </div>
              <div class="border-top border-secondary-subtle pt-3 mt-auto">
                <p class="small fw-semibold text-primary mb-2">Métiers visés</p>
                <p class="small mb-0">
                  Développeur d'applications · Développeur web · Analyste programmeur ·
                  Administrateur de bases de données · Responsable des services applicatifs
                </p>
              </div>
            </div>
          </article>
        </div>

        <div class="col" data-aos="fade-up" data-aos-delay="200">
          <article class="card h-100 border-secondary-subtle shadow-sm">
            <img src="public/assets/img/bts_sio/administrateur-reseau.webp" class="card-img-top object-fit-cover" style="height: 220px;" alt="Illustration de l'option SISR">
            <div class="card-body d-flex flex-column gap-3">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge text-bg-secondary fs-6">SISR</span>
              </div>
              <h4 class="card-title h5 fw-bold mb-0">Solutions d'Infrastructure, Systèmes et Réseaux</h4>
              <p class="card-text mb-0">
                Installer, configurer et sécuriser les serveurs, les postes de travail et les équipements réseau
                d'une organisation, puis en assurer le bon fonctionnement.
              </p>
              <div>
                <p class="small fw-semibold text-primary mb-2">Ce qu'on y apprend</p>
                <div class="d-flex flex-wrap gap-2">
                  <span class="badge bg-secondary-subtle text-body">Windows Server</span>
                  <span class="badge bg-secondary-subtle text-body">Linux</span>
                  <span class="badge bg-secondary-subtle text-body">Routage et VLAN</span>
                  <span class="badge bg-secondary-subtle text-body">Virtualisation</span>
                  <span class="badge bg-secondary-subtle text-body">Pare-feu</span>
                  <span class="badge bg-secondary-subtle text-body">Supervision</span>
                  <span class="badge bg-secondary-subtle text-body">Sauvegardes</span>
                </div>
              </div>
              <div class="border-top border-secondary-subtle pt-3 mt-auto">
                <p class="small fw-semibold text-primary mb-2">Métiers visés</p>
                <p class="small mb-0">
                  Administrateur systèmes et réseaux · Technicien d'infrastructure · Gestionnaire de parc informatique ·
                  Pilote d'exploitation · Technicien support
                </p>
              </div>
            </div>
          </article>
        </div>

      </div>

      <!-- ================= ENSEIGNEMENTS ================= -->
      <h3 class="h4 mb-3"><i class="bi bi-journal-bookmark text-primary me-2" aria-hidden="true"></i>Les enseignements</h3>
      <div class="row g-4 mb-5">

        <div class="col-lg-7">
          <div class="bg-body rounded-3 p-4 h-100">
            <p class="text-uppercase small fw-bold text-primary mb-3">Trois blocs de compétences professionnelles</p>
            <ol class="list-unstyled d-flex flex-column gap-3 mb-0">
              <li class="d-flex gap-3">
                <span class="badge text-bg-primary align-self-start">1</span>
                <div>
                  <p class="fw-semibold mb-1">Support et mise à disposition de services informatiques</p>
                  <p class="small opacity-75 mb-0">Gérer le patrimoine informatique, répondre aux incidents et aux demandes, travailler en mode projet. Commun aux deux options.</p>
                </div>
              </li>
              <li class="d-flex gap-3">
                <span class="badge text-bg-primary align-self-start">2</span>
                <div>
                  <p class="fw-semibold mb-1">Conception et développement d'applications <span class="opacity-75 fw-normal">(SLAM)</span></p>
                  <p class="small opacity-75 mb-0">En SISR, ce bloc devient « Administration des systèmes et des réseaux ».</p>
                </div>
              </li>
              <li class="d-flex gap-3">
                <span class="badge text-bg-primary align-self-start">3</span>
                <div>
                  <p class="fw-semibold mb-1">Cybersécurité des services informatiques</p>
                  <p class="small opacity-75 mb-0">Protéger les données, sécuriser les équipements et, en SLAM, le code des applications.</p>
                </div>
              </li>
            </ol>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="bg-body rounded-3 p-4 h-100">
            <p class="text-uppercase small fw-bold text-primary mb-3">Enseignements généraux</p>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><i class="bi bi-chat-quote text-primary me-2" aria-hidden="true"></i>Culture générale et expression</li>
              <li><i class="bi bi-translate text-primary me-2" aria-hidden="true"></i>Anglais</li>
              <li><i class="bi bi-calculator text-primary me-2" aria-hidden="true"></i>Mathématiques pour l'informatique</li>
              <li><i class="bi bi-bank text-primary me-2" aria-hidden="true"></i>Culture économique, juridique et managériale (CEJM)</li>
            </ul>
          </div>
        </div>

      </div>

      <!-- ================= ÉPREUVES PROFESSIONNELLES ================= -->
      <h3 class="h4 mb-3"><i class="bi bi-clipboard-check text-primary me-2" aria-hidden="true"></i>Les épreuves professionnelles</h3>
      <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">

        <div class="col">
          <div class="card h-100 border-primary-subtle">
            <div class="card-body">
              <span class="badge rounded-pill text-bg-primary mb-2">E4 · Oral</span>
              <h4 class="h6 fw-bold">Support et mise à disposition de services informatiques</h4>
              <p class="small mb-0">Présentation de mes réalisations professionnelles à partir de ce portfolio.</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100 border-primary-subtle">
            <div class="card-body">
              <span class="badge rounded-pill text-bg-primary mb-2">E5 · Pratique</span>
              <h4 class="h6 fw-bold">Conception et développement d'applications</h4>
              <p class="small mb-0">Épreuve propre à l'option : je présente et fais évoluer une application que j'ai développée.</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100 border-primary-subtle">
            <div class="card-body">
              <span class="badge rounded-pill text-bg-primary mb-2">E6 · Écrit</span>
              <h4 class="h6 fw-bold">Cybersécurité des services informatiques</h4>
              <p class="small mb-0">Étude de cas sur la sécurité d'une organisation et de ses applications.</p>
            </div>
          </div>
        </div>

      </div>

      <!-- ================= ET APRÈS ================= -->
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="bg-body rounded-3 p-4">
            <div class="row g-4 align-items-center">
              <div class="col-md-7">
                <p class="text-uppercase small fw-bold text-primary mb-2">Et après le BTS ?</p>
                <p class="mb-0">
                  On peut entrer dans la vie active ou continuer ses études : licence professionnelle, BUT informatique
                  en 3<sup>e</sup> année, bachelor ou école d'ingénieur, souvent encore en alternance.
                </p>
              </div>
              <div class="col-md-5 d-flex flex-column flex-sm-row flex-md-column gap-2">
                <a href="index.php?page=projet" class="btn btn-primary"><i class="bi bi-code-slash me-2" aria-hidden="true"></i>Voir mes projets</a>
                <a href="index.php?page=certificat" class="btn btn-outline-primary"><i class="bi bi-award me-2" aria-hidden="true"></i>Mes certifications</a>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</main>
