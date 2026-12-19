<?php /* FOOTER COMUNE — contatti, social e dati legali: i dati si cambiano in partials/config.php */ ?>
</main>

<footer class="site-footer">
  <div class="contenitore">
    <div class="footer-griglia">

      <div class="footer-marchio">
        <a class="logo logo-chiaro" href="./">
          <img src="img/logo/logo-duchessa-chiaro.svg" width="263" height="351" alt="">
          <span>Olio della<br>Duchessa</span>
        </a>
        <p class="motto"><?= e($SITO['motto']) ?></p>
        <p><?= e($SITO['luogo']) ?></p>
        <p class="azienda-dati"><?= e($SITO['ragione']) ?><br><?= e($SITO['sede']) ?><?php if ($SITO['piva'] !== ''): ?><br>P.IVA <?= e($SITO['piva']) ?><?php endif; ?></p>
      </div>

      <div class="footer-colonna">
        <h2>Contatti</h2>
        <ul>
          <li><?php if ($SITO['email'] !== ''): ?><a href="mailto:<?= e($SITO['email']) ?>"><?= e($SITO['email']) ?></a><?php else: ?>Email: <?= dato('email') ?><?php endif; ?></li>
          <?php if ($SITO['telefono'] !== ''): ?><li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $SITO['telefono'])) ?>"><?= e($SITO['telefono']) ?></a></li><?php endif; ?>
        </ul>
      </div>

      <div class="footer-colonna">
        <h2>Seguici</h2>
        <ul>
          <li><?php if ($SITO['instagram'] !== ''): ?><a href="<?= e($SITO['instagram']) ?>" rel="noopener" target="_blank">Instagram<br><small class="handle">@olio_delladuchessa</small></a><?php else: ?>Instagram: <?= dato('instagram') ?><?php endif; ?></li>
        </ul>
      </div>

      <div class="footer-colonna footer-acquista">
        <h2>E se questa storia arrivasse fino a te?</h2>
        <a class="bottone bottone-chiaro" href="contatti.php#acquista">Acquista</a>
      </div>

    </div>
    <div class="footer-fondo">
      <span>© <?= date('Y') ?> <?= e($SITO['ragione']) ?><?= $SITO['piva'] !== '' ? ' · P.IVA ' . e($SITO['piva']) : '' ?></span>
      <span><a href="privacy.php">Privacy</a> · <a href="cookie.php">Cookie</a> · <a href="note-legali.php">Note legali</a> · Girifalco (CZ)</span>
    </div>
  </div>
</footer>

<div class="banner-privacy" role="dialog" aria-live="polite" aria-label="Informativa privacy" hidden>
  <p>Questo sito non usa cookie di profilazione. La mappa nella pagina Contatti è fornita da OpenStreetMap, un servizio esterno. <a href="privacy.php">Leggi l'informativa privacy</a>.</p>
  <div class="banner-privacy-azioni">
    <button class="bottone" type="button" data-privacy="accetto">Ho capito e accetto</button>
    <button class="bottone bottone-linea" type="button" data-privacy="rifiuto">Non accetto</button>
  </div>
</div>

<a class="torna-su" href="#contenuto" aria-label="Torna all'inizio della pagina">
  <svg viewBox="0 0 48 30" width="22" height="14" aria-hidden="true"><polyline points="4,26 24,6 44,26" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
</a>
</body>
</html>
