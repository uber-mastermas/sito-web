<?php
$titolo = 'Il Territorio';
$descrizione = "Girifalco, sulle colline dell'Istmo di Catanzaro: la terra, il Ducato, la Duchessa e l'origine del nome di Olio della Duchessa.";
$pagina = 'territorio.php';
include 'partials/header.php';
?>

  <div class="contenitore testata">
    <ol class="briciole">
      <li><a href="./">Home</a></li>
      <li aria-current="page">Il Territorio</li>
    </ol>
    <p class="occhiello">Dove nasce</p>
    <h1>Il Territorio</h1>
    <p class="testo-grande">Ci sono luoghi che portano il proprio carattere nella terra, nella luce, nel paesaggio.</p>
  </div>

  <div class="banner copre">
    <?= foto('img/pagine/territorio/uliveti-sentiero-dall-alto.webp', 'Uliveti e campagna visti dall\'alto', 1920, 1440, 'Panoramica di Girifalco dall\'alto o da lontano', ['subito' => true]) ?>
  </div>

  <div class="contenitore">

    <section class="capitolo" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">L'istmo</p>
          <h2>Tra due mari</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">L'Olio della Duchessa nasce a Girifalco, in Calabria, sulle colline dell'Istmo di Catanzaro, alle pendici del Monte Covello.</p>
          <p>Una terra sospesa tra il Mar Tirreno e il Mar Ionio, dove l'esposizione solare e la ventilazione naturale contribuiscono a creare condizioni favorevoli alla coltivazione dell'olivo.</p>
          <p>In uno dei punti più stretti della penisola italiana, il paesaggio si apre verso entrambi i mari, regalando al territorio una straordinaria identità geografica e paesaggistica.</p>
          <p class="frase">Due mari, una sola terra.<br>Ed è qui che maturano le nostre olive.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="girifalco" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">460 metri</p>
          <h2>Girifalco</h2>
        </div>
        <div class="capitolo-testo">
          <p>A circa 460 metri di altitudine, Girifalco occupa una posizione privilegiata nel cuore della Calabria.</p>
          <p>Le colline e i terrazzamenti che circondano il paese raccontano una vocazione agricola antica, fatta di stagioni, coltivazioni e lavoro paziente.</p>
          <p class="frase">Qui l'ulivo non è soltanto parte del paesaggio.<br>È parte della storia.</p>
        </div>
      </div>
    </section>

    <div class="coppia" data-appare>
      <?= foto('img/pagine/territorio/girifalco/fontana-del-diavolo-girifalco-verticale.webp', 'La fontana barocca in pietra nella piazza di Girifalco', 1434, 1920, 'Girifalco') ?>
      <?= foto('img/pagine/territorio/girifalco/girifalco-centro-storico-dall-alto.webp', 'I tetti del centro storico di Girifalco, con gli uliveti sulle colline intorno', 1920, 1072, 'Girifalco dall\'alto') ?>
    </div>

    <section class="capitolo" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">La terra</p>
          <h2>La terra dell'olivo</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Prima ancora di diventare un olio, tutto comincia dalla terra.</p>
          <p>Tra il Tirreno e lo Ionio, l'esposizione solare, la ventilazione naturale e le caratteristiche del terreno contribuiscono a creare condizioni favorevoli alla coltivazione dell'olivo.</p>
          <p>È in questo contesto che cresce la Carolea, una delle cultivar più rappresentative della tradizione olearia calabrese, espressione autentica della biodiversità e dell'identità agricola di questa terra.</p>
          <p>Abbiamo scelto di custodirne l'identità attraverso un olio extravergine monocultivar, rispettando i ritmi della natura e preservando le peculiarità della materia prima.</p>
        </div>
      </div>
    </section>
  </div>

  <div class="foto-larga" data-appare>
    <div class="copre">
      <?= foto('img/pagine/territorio/sentiero-uliveto-alba.webp', "Un sentiero tra gli ulivi nella luce dell'alba", 1920, 1456, 'Dettaglio paesaggio, luce del mattino o del tramonto', ['mobile' => 'img/pagine/territorio/sentiero-uliveto-alba-verticale.webp']) ?>
    </div>
  </div>

  <div class="contenitore">
    <section class="capitolo" id="ducato" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">La storia</p>
          <h2>Il Ducato di Girifalco</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Girifalco conserva anche un'altra storia.</p>
          <p>Il paese fu legato per secoli al Ducato di Girifalco e alla famiglia Caracciolo, importante famiglia nobiliare del Regno di Napoli.</p>
          <p>Ancora oggi questa memoria vive nei luoghi del paese, a cominciare dal Palazzo Ducale.</p>
        </div>
      </div>
    </section>

    <div class="foto-sola larga" data-appare>
      <?= foto('img/pagine/territorio/palazzo-ducale-girifalco-portale.webp', 'Il portale in pietra del Palazzo Ducale di Girifalco, con la statua sulla facciata', 1920, 1072, 'Palazzo Ducale o centro storico', ['mobile' => 'img/pagine/territorio/palazzo-ducale-girifalco-portale-verticale.webp']) ?>
    </div>

    <section class="capitolo" id="duchessa" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Il Seicento</p>
          <h2>La Duchessa</h2>
        </div>
        <div class="capitolo-testo">
          <p>Nel Seicento il feudo fu retto dalla duchessa Virginia Ravaschieri. Il suo matrimonio con la famiglia Caracciolo legò per sempre Girifalco a questo casato. Sono passati secoli, ma alcune storie continuano a vivere nei luoghi e nei loro nomi. Il terreno su cui crescono i nostri ulivi porta ancora oggi un nome che appartiene alla storia di Girifalco: <em class="nome-storico">Orto della Duchessa</em>.</p>
          <p>È proprio da questo luogo che nasce <strong>L'Olio della Duchessa</strong>. Un nome che non è soltanto un omaggio alla storia del paese, ma racchiude un legame autentico con la terra da cui tutto ha origine.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="nome" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Un omaggio</p>
          <h2>Una storia che continua</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Ogni annata rinnova un legame secolare tra la terra, la sua storia e le generazioni che hanno scelto di custodirla.</p>
          <p>Olio della Duchessa nasce da questo patrimonio e lo interpreta attraverso una visione contemporanea, in cui tradizione, conoscenza e rispetto della natura si incontrano.</p>
          <p class="frase">Un'eredità da custodire.<br>Un'eccellenza da condividere.</p>
        </div>
      </div>
    </section>
  </div>

  <section class="fascia" data-appare>
    <div class="contenitore">
      <p class="frase">Una bottiglia può contenere un olio.<br>Ma può anche custodire una storia.</p>
      <div class="azioni">
        <a class="bottone" href="processo.php">Scopri il processo</a>
        <a class="bottone bottone-linea" href="azienda.php">L'Azienda</a>
      </div>
    </div>
  </section>

<?php include 'partials/footer.php'; ?>
