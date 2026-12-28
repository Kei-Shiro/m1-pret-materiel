  <main class="container py-4 py-md-5">
    <div class="p-4 p-md-5 mb-4 bg-body-tertiary rounded-3">
      <h1 class="display-6"><?= e(NOM_APPLICATION) ?></h1>
      <p class="lead mb-0">Vidéoprojecteurs, micros, casques : vérifiez ce qui est libre avant de passer au bureau.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-2 g-3">
      <div class="col">
        <section class="card h-100">
          <div class="card-body">
            <h2 class="h5 card-title">Inventaire</h2>
            <p class="card-text">L'état de chaque équipement : disponible, prêté ou en panne.</p>
            <a class="btn btn-outline-primary" href="<?= e(url('/equipements')) ?>">Consulter</a>
          </div>
        </section>
      </div>
      <div class="col">
        <section class="card h-100">
          <div class="card-body">
            <h2 class="h5 card-title">Emprunter</h2>
            <p class="card-text">Réservez un équipement disponible pour une date de sortie et de retour.</p>
            <a class="btn btn-primary" href="<?= e(url('/prets/nouveau')) ?>">Faire une demande</a>
          </div>
        </section>
      </div>
    </div>
  </main>
