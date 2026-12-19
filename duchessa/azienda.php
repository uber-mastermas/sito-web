<?php
$titolo = "L'Azienda";
$descrizione = "Chi c'è dietro Olio della Duchessa: una piccola produzione a Girifalco, seguita direttamente dall'ulivo alla bottiglia.";
$pagina = 'azienda.php';
include 'partials/header.php';
?>

  <div class="contenitore testata">
    <ol class="briciole">
      <li><a href="./">Home</a></li>
      <li aria-current="page">L'Azienda</li>
    </ol>
    <p class="occhiello">Chi siamo</p>
    <h1>Una storia che comincia dagli ulivi</h1>
    <p class="testo-grande">L'Olio della Duchessa nasce da un legame: quello con una terra, con gli ulivi e con un modo preciso di intendere il lavoro agricolo.</p>
  </div>

  <div class="banner copre">
    <?= foto('img/pagine/azienda/uliveto-ulivi-secolari.webp', "Gli uliveti dell'azienda a Girifalco", 1920, 1456, "Vista d'insieme degli ulivi dell'azienda", ['subito' => true]) ?>
  </div>

  <div class="contenitore">

    <section class="capitolo" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Le persone</p>
          <h2>Seguire ogni passaggio</h2>
        </div>
        <div class="capitolo-testo">
          <p>Crediamo che la qualità cominci dalla conoscenza.</p>
          <p class="frase">Conoscere la pianta.<br>Conoscere la terra.<br>Conoscere il momento giusto.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="idea" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Il progetto</p>
          <h2>La nostra idea</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Da generazioni, la famiglia Tolone coltiva i propri ulivi e produce olio extravergine di oliva, destinandolo esclusivamente al consumo familiare. Un patrimonio custodito nel tempo, fatto di terra, dedizione e tradizioni tramandate.</p>
          <p>Olio della Duchessa nasce dall'intuizione di Martina Tolone, medico, che ha scelto di guardare a questo patrimonio di famiglia attraverso una prospettiva nuova.</p>
          <p>La consapevolezza, maturata attraverso la medicina, del ruolo dei polifenoli e dell'importanza della qualità degli alimenti l'ha portata a voler conoscere il proprio olio oltre il gusto e le caratteristiche organolettiche, approfondendone la composizione attraverso analisi scientifiche.</p>
          <p>Da questa intuizione, divenuta presto un progetto condiviso tra fratelli, nasce il desiderio di rendere accessibile anche ad altri ciò che fino a quel momento era rimasto un privilegio di famiglia.</p>
          <p>Non semplicemente un olio extravergine di oliva, ma un alimento di cui conoscere il sapore, l'origine e il valore nutrizionale.</p>
          <p>Una filosofia che coniuga tradizione olearia e conoscenza scientifica, nella consapevolezza che prendersi cura di ciò che portiamo in tavola rappresenti una scelta quotidiana di benessere, con uno sguardo rivolto alla salute nel tempo e alla longevità.</p>
          <p>È da questa visione che nasce il nostro concetto di Oilgevity.</p>
          <p class="frase">The art of living well.</p>
        </div>
      </div>
    </section>

    <div class="coppia inversa" data-appare>
      <?= foto('img/pagine/azienda/olive-cadute-sulla-terra-quadrata.webp', "Olive mature cadute sulla terra dell'uliveto, tra le foglie", 1792, 1792, 'Dettaglio della terra') ?>
      <?= foto('img/pagine/azienda/mano-olive-mature-ramo.webp', 'Una mano coglie le olive mature dal ramo', 1475, 1920, 'Mani al lavoro') ?>
    </div>

    <section class="capitolo" id="uliveti" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">I nostri ulivi</p>
          <h2>Gli uliveti</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">I nostri ulivi vivono sulle colline di Girifalco.</p>
          <p>Sono loro il punto di partenza di tutto.</p>
          <p>Durante l'anno li accompagniamo nel loro naturale ciclo vegetativo, aspettando il momento in cui le olive raggiungono il giusto equilibrio per essere raccolte.</p>
          <p>Poi arriva il tempo più importante: la raccolta.</p>
          <p class="frase">Un momento breve, intenso, quasi rituale.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="approccio" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Il nostro approccio</p>
          <h2>Il nostro modo di lavorare</h2>
        </div>
        <div class="capitolo-testo">
          <p>Vogliamo mantenere un rapporto diretto con la pianta e con il prodotto.</p>
          <p>Per noi il tempo fa parte della qualità.</p>
          <p>Meno tempo passa tra la raccolta e la molitura, più possiamo preservare le caratteristiche delle olive appena raccolte.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" id="percorso" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">Il nostro percorso</p>
          <h2>Un olio che segue la natura</h2>
        </div>
        <div class="capitolo-testo">
          <p>Il nostro modo di coltivare guarda a un rapporto sempre più rispettoso con la terra.</p>
          <p>Il percorso verso la certificazione biologica nasce proprio da questa visione.</p>
          <p>È un cammino che stiamo intraprendendo con attenzione e consapevolezza.</p>
          <p class="frase">Non un'etichetta da aggiungere.<br>Ma una direzione.</p>
        </div>
      </div>
    </section>

    <section class="capitolo" data-appare>
      <div class="capitolo-griglia">
        <div class="capitolo-titolo">
          <p class="occhiello">La dimensione</p>
          <h2>Una produzione limitata, per scelta.</h2>
        </div>
        <div class="capitolo-testo">
          <p class="testo-grande">Abbiamo scelto di produrre poco, per poterci prendere cura di ogni singolo ulivo, conoscerlo e rispettarne i ritmi naturali.</p>
          <p>Non utilizziamo concimi né trattamenti fitosanitari e non forziamo la produttività delle nostre piante. Lasciamo che siano il sole, il vento e la terra, in una posizione geografica particolarmente favorevole, a creare le condizioni ideali per la maturazione delle nostre olive.</p>
          <p>La natura ci offre una materia prima preziosa. Il nostro compito è preservarne il valore.</p>
          <p>Per questo curiamo con estrema attenzione ogni fase del processo produttivo, dalla raccolta all'estrazione, fino alla conservazione, con l'obiettivo di preservare le caratteristiche organolettiche e nutrizionali che la natura ci ha donato.</p>
          <p class="frase">Non inseguiamo la quantità, ma la qualità.</p>
          <p class="spazio-sopra">Perché la vera eccellenza nasce anche dalla capacità di rispettare ciò che la natura sa già fare.</p>
        </div>
      </div>
    </section>
  </div>

  <section class="fascia" data-appare>
    <div class="contenitore">
      <div class="azioni">
        <a class="bottone" href="processo.php">Scopri il processo</a>
      </div>
    </div>
  </section>

<?php include 'partials/footer.php'; ?>
