<?php
$titolo = 'Il Prodotto';
$descrizione = "Olio extravergine di oliva monocultivar Carolea da Girifalco: identità della cultivar, profilo sensoriale, analisi, conservazione. Annata 2026/2027, bottiglia da 500 ml.";
$pagina = 'prodotto.php';
include 'partials/header.php';
?>

  <div class="contenitore testata">
    <ol class="briciole">
      <li><a href="./">Home</a></li>
      <li aria-current="page">Il Prodotto</li>
    </ol>
    <div class="scheda">
      <div class="scheda-bottiglia">
        <?= foto('img/pagine/prodotto/bottiglia-olio-duchessa-500ml.webp', "Bottiglia di Olio della Duchessa, 500 ml", 586, 1600, 'Bottiglia isolata, luce naturale', ['subito' => true]) ?>
      </div>
      <div>
        <p class="occhiello">Il Prodotto</p>
        <h1>Olio extravergine di oliva</h1>
        <p class="sottotitolo">Monocultivar Carolea</p>
        <p class="luogo">Girifalco · Calabria · Italia</p>
        <p class="testo-grande">Olio della Duchessa nasce esclusivamente da olive Carolea, coltivate nei nostri uliveti sulle colline di Girifalco.</p>
        <p>La scelta di una produzione monocultivar nasce dal desiderio di preservare l'identità varietale e di esprimere, attraverso l'olio, le peculiarità del territorio di origine.</p>
      </div>
    </div>
  </div>

  <div class="contenitore">

    <section class="capitolo" id="carolea" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">La Carolea</p>
          <h2>L'identità di una cultivar</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Tra le cultivar più rappresentative del patrimonio olivicolo calabrese, la Carolea è profondamente legata alla storia agricola della regione.</p>
          <p>Le sue caratteristiche varietali, insieme alle condizioni pedoclimatiche del territorio e alle scelte produttive, concorrono a definire la personalità del nostro olio.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="carattere" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Il profilo sensoriale</p>
          <h2>Equilibrio e personalità</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Il profilo organolettico di Olio della Duchessa esprime l'identità della Carolea attraverso l'equilibrio tra fruttato, amaro e piccante.</p>
          <p>Nell'annata 2026/2027 il panel di assaggio ha rilevato un fruttato medio, con note amare e piccanti di pari intensità, in equilibrio con il fruttato.</p>
          <p>Un olio dalla personalità riconoscibile, capace di valorizzare gli ingredienti senza alterarne l'identità.</p>
        </div>
      </div>
    </section>

    <div class="coppia pari" data-appare>
      <?= foto('img/pagine/prodotto/assaggio-olio-bicchiere-blu.webp', "L'assaggio dell'olio nel bicchiere blu da degustazione", 1006, 1563, 'Assaggio') ?>
      <?= foto('img/pagine/prodotto/olio-versato-bicchieri-degustazione.webp', "L'olio versato dalla bottiglia nei bicchieri da degustazione", 1792, 2400, 'Olio che scende, versamento in primo piano') ?>
    </div>

    <section class="capitolo" id="dati" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">I dati analitici</p>
          <h2>La qualità attraverso la conoscenza</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Conoscere un olio extravergine di oliva significa andare oltre le sue caratteristiche sensoriali, approfondendone la composizione e i parametri qualitativi.</p>
          <p>Per questo sottoponiamo il nostro olio ad analisi di laboratorio, volte a caratterizzarne il profilo chimico-fisico e fenolico e a verificarne la qualità.</p>
        </div>
      </div>
      <div class="analisi">
        <div class="analisi-voce">
          <h3>Caratteristiche chimico-fisiche</h3>
          <p>Acidità libera <strong>0,20 %</strong><br><span>limite per l'extravergine 0,80 %</span></p>
          <p>Perossidi <strong>8,0 meq O₂/kg</strong><br><span>limite 20</span></p>
        </div>
        <div class="analisi-voce">
          <h3>Profilo fenolico</h3>
          <p>Polifenoli totali <strong>446 mg/kg</strong><br><span>espressi come tirosolo</span></p>
          <p>Oleocantale <strong>143 mg/kg</strong></p>
          <p>Oleaceina <strong>137 mg/kg</strong></p>
        </div>
        <div class="analisi-voce">
          <h3>Controllo multiresiduale</h3>
          <p><strong>Nessun residuo rilevato</strong><br><span>su oltre 500 sostanze ricercate</span></p>
        </div>
        <div class="analisi-voce">
          <h3>Panel test</h3>
          <p>Difetti <strong>0</strong></p>
          <p>Fruttato <strong>3,4</strong> · Amaro <strong>3,9</strong> · Piccante <strong>3,8</strong><br><span>valori mediani</span></p>
        </div>
      </div>
      <p class="nota-analisi">I dati riportati si riferiscono alla specifica annata e al campione analizzato.</p>
    </section>
  </div>

  <div class="foto-larga" data-appare>
    <div class="copre alta">
      <?= foto('img/pagine/prodotto/bottiglia-tavola-pane-pomodori-pesce.webp', "Una bottiglia di Olio della Duchessa sulla tavola, con pane, pomodori e pesce", 1920, 1072, 'A tavola: alta gastronomia, foto reale', ['classe' => 'pos-basso']) ?>
    </div>
  </div>

  <div class="contenitore">
    <section class="capitolo" id="tavola" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">A tavola</p>
          <h2>La cultura della qualità</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">La cultura mediterranea ci insegna che l'eccellenza nasce spesso dalla semplicità e dalla qualità delle materie prime.</p>
          <p>Olio della Duchessa è pensato per essere protagonista di una cucina consapevole, capace di coniugare gusto, piacere sensoriale e attenzione al valore nutrizionale degli alimenti.</p>
          <p>A crudo, accompagna ed esalta la naturale identità degli ingredienti: dalle verdure di stagione ai legumi, dal pane artigianale alle più raffinate preparazioni di pesce.</p>
          <p>Un ingrediente prezioso tanto nella semplicità della cucina quotidiana quanto nelle interpretazioni dell'alta gastronomia.</p>
          <p class="frase">Perché mangiare bene significa anche scegliere bene.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="rituale" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">L'assaggio</p>
          <h2>Il rituale quotidiano</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Imparare a degustare un olio extravergine significa imparare a riconoscerne il valore.</p>
          <p>Il profumo, il fruttato, le note amare e piccanti raccontano la sua origine, la varietà delle olive e la complessità della sua composizione.</p>
          <p>L'assaggio diventa così un momento di conoscenza e di piacere, un piccolo rituale attraverso cui riscoprire uno degli alimenti più preziosi della nostra tradizione mediterranea.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="conservazione" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">La conservazione</p>
          <h2>Preservarne il valore</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Per preservare le caratteristiche organolettiche e nutrizionali dell'olio, è importante proteggerlo dalla luce, dal calore e dall'esposizione all'ossigeno.</p>
          <p>Conservare la bottiglia in un luogo fresco e asciutto, lontano dalla luce diretta e dalle fonti di calore, avendo cura di richiuderla dopo ogni utilizzo.</p>
          <p>La decantazione naturale e l'assenza di filtrazione possono determinare la formazione di un leggero deposito sul fondo della bottiglia.</p>
          <p>Per apprezzarne al meglio le caratteristiche, consigliamo di consumare l'olio preferibilmente entro la data indicata in etichetta.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="annata" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Annata 2026/2027</p>
          <h2>L'espressione di una stagione</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Ogni annata custodisce le peculiarità del proprio raccolto, espressione delle condizioni naturali che hanno accompagnato la maturazione delle olive.</p>
          <p class="frase">Una produzione limitata, che rinnova ogni anno la propria identità.</p>
        </div>
      </div>
    </section>
  </div>

  <div class="foto-larga" data-appare>
    <div class="copre alta">
      <?= foto('img/pagine/prodotto/bottiglia-tavolo-ristorante.webp', "Una bottiglia di Olio della Duchessa su un tavolo apparecchiato di un ristorante", 1920, 1072, 'Bottiglia in un contesto elegante', ['classe' => 'in-alto']) ?>
    </div>
  </div>

  <section class="presentazione" id="bottiglia" data-appare>
    <div class="contenitore presentazione-griglia">
      <div class="presentazione-foto">
        <?= foto('img/pagine/prodotto/bottiglia-olio-duchessa-500ml.webp', 'Bottiglia di Olio della Duchessa, 500 ml', 586, 1600, 'Bottiglia 500 ml, foto professionale') ?>
      </div>
      <div class="presentazione-testo">
        <h2 class="marchio">Olio della Duchessa</h2>
        <ul class="presentazione-voci">
          <li>Monocultivar Carolea</li>
          <li>Olio extravergine di oliva</li>
          <li>100% italiano</li>
          <li>Annata 2026/2027</li>
          <li>500 ml</li>
        </ul>
        <div class="azioni">
          <a class="bottone" href="contatti.php#acquista">Acquista</a>
        </div>
      </div>
    </div>
  </section>

<?php include 'partials/footer.php'; ?>
