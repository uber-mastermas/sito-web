<?php
$titolo = 'Il Processo';
$descrizione = "Dalla pianta alla bottiglia: raccolta, molitura, estrazione a freddo, decantazione naturale e imbottigliamento di Olio della Duchessa.";
$pagina = 'processo.php';
include 'partials/header.php';
?>

  <div class="contenitore testata">
    <ol class="briciole">
      <li><a href="./">Home</a></li>
      <li aria-current="page">Il Processo</li>
    </ol>
    <p class="occhiello">Dalla pianta alla bottiglia</p>
    <h1>Il Processo</h1>
    <p class="testo-grande">La qualità di un olio extravergine di oliva si costruisce ben prima della sua estrazione.</p>
    <p>Nasce dalla cura dell'ulivo, dalla scelta del momento della raccolta e dall'attenzione riservata a ogni successiva fase della lavorazione.</p>
    <p>Ogni passaggio contribuisce a preservare il valore originario della materia prima.</p>
  </div>

  <div class="contenitore">
    <ol class="passi">

      <li class="passo" id="raccolta" data-appare>
        <div class="passo-foto doppia">
          <?= foto('img/pagine/processo/mani-olive-cesto.webp', 'Mani che colgono le olive dal ramo sopra il cesto della raccolta', 1920, 1072, 'Il momento della raccolta, manuale o meccanica', ['subito' => true]) ?>
          <?= foto('img/pagine/processo/mani-raccolta-olive-reti.webp', 'Mani che colgono le olive sopra le reti, con le cassette della raccolta', 1200, 1600, 'Primo piano su olive e mani') ?>
        </div>
        <div>
          <span class="passo-numero" aria-hidden="true">01</span>
          <h2>La raccolta</h2>
          <h3>Il momento ottimale</h3>
          <p>La raccolta avviene nella seconda metà di ottobre, individuando il grado di maturazione più favorevole all'espressione delle caratteristiche organolettiche e nutrizionali della nostra Carolea.</p>
          <p>La raccolta coniuga manualità e tecnologia, nel rispetto dell'integrità del frutto e della pianta.</p>
        </div>
      </li>

      <li class="passo" id="molitura" data-appare>
        <div class="passo-foto impilata">
          <?= foto('img/pagine/processo/secchio-olive-raccolte.webp', 'Un secchio di olive appena raccolte, pronte per il frantoio', 1920, 1434, 'Olive raccolte') ?>
          <?= foto('img/pagine/processo/lavaggio-olive-frantoio.webp', 'Le olive appena arrivate al frantoio nella vasca di lavaggio', 1920, 1000, 'Arrivo delle olive al frantoio') ?>
        </div>
        <div>
          <span class="passo-numero" aria-hidden="true">02</span>
          <h2>La molitura</h2>
          <h3>Il valore del tempo</h3>
          <p>Dopo la raccolta, le olive vengono tempestivamente trasferite al frantoio.</p>
          <p>Ridurre l'intervallo tra la raccolta e la molitura è fondamentale per preservare la qualità della materia prima e limitare i processi di degradazione.</p>
          <p>La frangitura avviene mediante un frangitore a martelli, attraverso il quale si ottiene la pasta di olive destinata alle successive fasi di lavorazione.</p>
        </div>
      </li>

      <li class="passo" id="estrazione" data-appare>
        <div class="passo-foto doppia pari-mobile">
          <?= foto('img/pagine/processo/gramola-pasta-di-olive.webp', "La pasta di olive nella gramola, da cui affiora l'olio", 1920, 1920, 'Pasta di olive') ?>
          <?= foto('img/pagine/processo/olio-appena-estratto-frantoio.webp', "L'olio appena estratto a freddo che scende dal separatore del frantoio", 1920, 1434, 'Fase di estrazione a freddo') ?>
        </div>
        <div>
          <span class="passo-numero" aria-hidden="true">03</span>
          <h2>L'estrazione</h2>
          <h3>A freddo</h3>
          <p>L'olio viene estratto a freddo, a una temperatura inferiore ai 27&nbsp;°C.</p>
          <p>Il controllo della temperatura durante la lavorazione contribuisce a preservare il patrimonio aromatico e fenolico delle olive, valorizzando le caratteristiche distintive della cultivar Carolea.</p>
        </div>
      </li>

      <li class="passo" id="decantazione" data-appare>
        <div class="passo-foto">
          <?= foto('img/pagine/processo/silos-decantazione-acciaio.webp', "I silos in acciaio inox dove l'olio decanta prima dell'imbottigliamento", 1920, 1920, 'Silos di decantazione') ?>
        </div>
        <div>
          <span class="passo-numero" aria-hidden="true">04</span>
          <h2>La decantazione</h2>
          <h3>Il rispetto dei tempi naturali</h3>
          <p>Dopo l'estrazione, l'olio viene sottoposto a decantazione naturale all'interno di silos in acciaio inox, consentendo la progressiva sedimentazione delle particelle in sospensione.</p>
          <p>La permanenza nei silos è limitata al tempo necessario prima dell'imbottigliamento, riducendo al minimo il contatto con l'ossigeno per contenere i fenomeni ossidativi.</p>
        </div>
      </li>

      <li class="passo" id="imbottigliamento" data-appare>
        <div class="passo-foto passo-bottiglia">
          <?= foto('img/pagine/prodotto/bottiglia-olio-duchessa-500ml.webp', "La bottiglia di Olio della Duchessa", 581, 1600, 'Bottiglia') ?>
        </div>
        <div>
          <span class="passo-numero" aria-hidden="true">05</span>
          <h2>L'imbottigliamento</h2>
          <h3>Preservare la qualità</h3>
          <p>L'imbottigliamento rappresenta l'ultima fase di un processo produttivo attentamente seguito.</p>
          <p>La scelta del vetro scuro contribuisce a proteggere l'olio dall'esposizione alla luce e a preservarne le caratteristiche durante la conservazione.</p>
          <p>Ogni bottiglia racchiude il risultato di un'intera annata di lavoro.</p>
        </div>
      </li>
    </ol>

    <section class="capitolo" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">L'annata</p>
          <h2>L'identità di ogni raccolto</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Ogni annata è espressione di un equilibrio naturale irripetibile, determinato dall'andamento climatico e dalle condizioni di maturazione delle olive.</p>
          <p>Le naturali variazioni del profilo organolettico e della composizione dell'olio raccontano l'identità di ciascun raccolto.</p>
          <p>A rimanere costante è il rigore con cui seguiamo ogni fase della produzione.</p>
        </div>
      </div>
    </section>
  </div>

  <section class="fascia" data-appare>
    <div class="contenitore">
      <div class="azioni">
        <a class="bottone" href="prodotto.php">Scopri l'olio</a>
      </div>
    </div>
  </section>

<?php include 'partials/footer.php'; ?>
