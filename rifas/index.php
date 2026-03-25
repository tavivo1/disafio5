<?php
// Recebe os dados do formulário via POST
$campanha   = isset($_POST['campanha'])   ? htmlspecialchars(trim($_POST['campanha']))   : '';
$premio     = isset($_POST['premio'])     ? htmlspecialchars(trim($_POST['premio']))     : '';
$valor      = isset($_POST['valor'])      ? htmlspecialchars(trim($_POST['valor']))      : '';
$quantidade = isset($_POST['quantidade']) ? (int) $_POST['quantidade']                  : 0;
$gerou      = ($campanha && $premio && $valor && $quantidade > 0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gerador de Rifas</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Serif+4:ital,wght@0,300;0,400;0,600;1,400&display=swap" rel="stylesheet" />

  <style>
    /* ─── Variáveis ─────────────────────────────── */
    :root {
      --wine:    #6B1E2E;
      --gold:    #C9923A;
      --cream:   #FAF3E8;
      --paper:   #FFF8EE;
      --dark:    #1A0A10;
      --gray:    #7A6B62;
      --border:  #D4B896;
      --ticket-w: 340px;
    }

    /* ─── Reset / Base ──────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Source Serif 4', Georgia, serif;
      background: var(--cream);
      min-height: 100vh;
      color: var(--dark);
      background-image:
        radial-gradient(ellipse 80% 60% at 50% -10%, #e8c9a033 0%, transparent 70%);
    }

    /* ─── Header ────────────────────────────────── */
    header {
      background: var(--wine);
      color: var(--cream);
      text-align: center;
      padding: 2.5rem 1rem 2rem;
      position: relative;
      overflow: hidden;
    }
    header::before {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(
        -45deg,
        transparent, transparent 8px,
        rgba(255,255,255,0.03) 8px, rgba(255,255,255,0.03) 9px
      );
    }
    header h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 5vw, 3.2rem);
      font-weight: 900;
      letter-spacing: .04em;
      position: relative;
    }
    header p {
      margin-top: .5rem;
      color: #e8c9a0;
      font-size: .95rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      position: relative;
    }
    .header-ornament {
      color: var(--gold);
      font-size: 1.4rem;
      display: block;
      margin-top: .4rem;
      letter-spacing: .3em;
      position: relative;
    }

    /* ─── Formulário ────────────────────────────── */
    .form-wrap {
      max-width: 640px;
      margin: 3rem auto;
      padding: 0 1rem;
    }
    .form-card {
      background: var(--paper);
      border: 1px solid var(--border);
      border-radius: 4px;
      padding: 2.5rem 2.5rem 2rem;
      box-shadow: 0 8px 40px rgba(107,30,46,.10), 0 2px 8px rgba(0,0,0,.06);
      position: relative;
    }
    .form-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--wine), var(--gold), var(--wine));
    }
    .form-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.4rem;
      color: var(--wine);
      margin-bottom: 1.8rem;
      padding-bottom: .8rem;
      border-bottom: 1px dashed var(--border);
    }
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.2rem;
    }
    @media (max-width: 520px) { .form-row { grid-template-columns: 1fr; } }
    .form-group {
      display: flex;
      flex-direction: column;
      gap: .4rem;
      margin-bottom: 1.2rem;
    }
    .form-group.full { grid-column: 1 / -1; }
    label {
      font-size: .82rem;
      font-weight: 600;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--gray);
    }
    input[type="text"],
    input[type="number"] {
      border: 1.5px solid var(--border);
      border-radius: 3px;
      padding: .65rem .9rem;
      font-family: inherit;
      font-size: 1rem;
      color: var(--dark);
      background: #fff;
      outline: none;
      transition: border-color .2s;
    }
    input:focus { border-color: var(--wine); }

    .btn-gerar {
      display: block;
      width: 100%;
      margin-top: 1rem;
      padding: .85rem 1.5rem;
      background: var(--wine);
      color: #fff;
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: .1em;
      border: none;
      border-radius: 3px;
      cursor: pointer;
      transition: background .2s, transform .1s;
    }
    .btn-gerar:hover  { background: #891e38; }
    .btn-gerar:active { transform: scale(.98); }

    /* ─── Área de Bilhetes ──────────────────────── */
    .tickets-section {
      max-width: 1200px;
      margin: 0 auto 4rem;
      padding: 0 1.5rem;
    }
    .tickets-header {
      text-align: center;
      margin-bottom: 2.5rem;
    }
    .tickets-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      color: var(--wine);
    }
    .tickets-header .meta {
      color: var(--gray);
      margin-top: .5rem;
      font-size: .95rem;
    }
    .tickets-header .meta strong { color: var(--dark); }

    /* ─── Grid de Bilhetes ──────────────────────── */
    .tickets-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(var(--ticket-w), 1fr));
      gap: 1.2rem;
    }

    /* ─── Bilhete individual ────────────────────── */
    .ticket {
      background: var(--paper);
      border: 1.5px solid var(--border);
      border-radius: 4px;
      display: flex;
      overflow: hidden;
      box-shadow: 2px 3px 12px rgba(107,30,46,.08);
      position: relative;
      page-break-inside: avoid;
      break-inside: avoid;
    }

    /* Talão lateral numerado */
    .ticket-stub {
      background: var(--wine);
      color: #fff;
      writing-mode: vertical-rl;
      text-orientation: mixed;
      transform: rotate(180deg);
      display: flex;
      align-items: center;
      justify-content: center;
      width: 46px;
      flex-shrink: 0;
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: .1em;
      border-right: 2px dashed rgba(255,255,255,.35);
      position: relative;
    }
    .ticket-stub::after {
      content: '';
      position: absolute;
      bottom: -1px; left: -1px; right: -1px;
      height: 1px;
      background: var(--border);
    }

    /* Corpo principal do bilhete */
    .ticket-body {
      flex: 1;
      padding: .85rem 1rem .8rem 1.1rem;
      display: flex;
      flex-direction: column;
      gap: .35rem;
    }
    .ticket-campaign {
      font-family: 'Playfair Display', serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--wine);
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .ticket-prize-label {
      font-size: .68rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--gray);
      font-weight: 600;
    }
    .ticket-prize {
      font-size: .92rem;
      color: var(--dark);
      font-style: italic;
      line-height: 1.3;
    }
    .ticket-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: .4rem;
      padding-top: .5rem;
      border-top: 1px dashed var(--border);
    }
    .ticket-value {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--gold);
    }
    .ticket-number {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 900;
      color: var(--wine);
      letter-spacing: .06em;
    }

    /* ─── Botão Imprimir ────────────────────────── */
    .print-bar {
      text-align: center;
      margin: 2rem 0 3rem;
    }
    .btn-print {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      padding: .9rem 2.2rem;
      background: var(--gold);
      color: #fff;
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: .08em;
      border: none;
      border-radius: 3px;
      cursor: pointer;
      box-shadow: 0 4px 18px rgba(201,146,58,.35);
      transition: background .2s, transform .15s, box-shadow .2s;
    }
    .btn-print:hover  { background: #b07c28; box-shadow: 0 6px 24px rgba(201,146,58,.4); }
    .btn-print:active { transform: scale(.97); }
    .btn-print svg { width: 20px; height: 20px; fill: currentColor; }

    /* ─── Ornamentos decorativos ────────────────── */
    .divider {
      text-align: center;
      color: var(--gold);
      font-size: 1.3rem;
      letter-spacing: .5em;
      margin: 2rem 0;
      opacity: .6;
    }

    /* ─── Impressão ─────────────────────────────── */
    @media print {
      header, .form-wrap, .print-bar, .tickets-header { display: none !important; }
      body { background: #fff; }
      .tickets-section { margin: 0; padding: 0; }
      .tickets-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: .6rem;
        padding: 1cm;
      }
      .ticket { box-shadow: none; border: 1px solid #ccc; }
    }
  </style>
</head>
<body>

  <header>
    <h1>🎟 Gerador de Rifas</h1>
    <p>Crie bilhetes numerados de forma rápida e profissional</p>
    <span class="header-ornament">✦ ✦ ✦</span>
  </header>

  <!-- ── FORMULÁRIO ───────────────────────────────────────── -->
  <div class="form-wrap">
    <div class="form-card">
      <h2>Configurar sua Rifa</h2>
      <form method="POST" action="">

        <div class="form-group">
          <label for="campanha">Título / Nome da Campanha</label>
          <input type="text" id="campanha" name="campanha"
                 placeholder="Ex: Rifa Solidária 2025"
                 value="<?= $campanha ?>" required />
        </div>

        <div class="form-group">
          <label for="premio">Prêmio(s) da Rifa</label>
          <input type="text" id="premio" name="premio"
                 placeholder="Ex: Smart TV 55'' + Notebook"
                 value="<?= $premio ?>" required />
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="valor">Valor por Bilhete (R$)</label>
            <input type="text" id="valor" name="valor"
                   placeholder="Ex: 10,00"
                   value="<?= $valor ?>" required />
          </div>
          <div class="form-group">
            <label for="quantidade">Quantidade de Bilhetes</label>
            <input type="number" id="quantidade" name="quantidade"
                   min="1" max="999" placeholder="Ex: 100"
                   value="<?= $quantidade ?: '' ?>" required />
          </div>
        </div>

        <button type="submit" class="btn-gerar">✦ Gerar Bilhetes</button>
      </form>
    </div>
  </div>

  <!-- ── BILHETES ─────────────────────────────────────────── -->
  <?php if ($gerou): ?>

    <div class="tickets-section">

      <div class="tickets-header">
        <h2><?= $campanha ?></h2>
        <p class="meta">
          <strong><?= $quantidade ?></strong> bilhetes gerados &nbsp;·&nbsp;
          Prêmio: <strong><?= $premio ?></strong> &nbsp;·&nbsp;
          Valor: <strong>R$ <?= $valor ?></strong>
        </p>
      </div>

      <div class="print-bar">
        <button class="btn-print" onclick="window.print()">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3
                     11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1
                     1zm-1-9H6v4h12V3z"/>
          </svg>
          Imprimir Bilhetes
        </button>
      </div>

      <div class="divider">✦ ✦ ✦</div>

      <div class="tickets-grid">
        <?php for ($i = 1; $i <= $quantidade; $i++):
          $numero = str_pad($i, 3, "0", STR_PAD_LEFT);
        ?>
        <div class="ticket">
          <div class="ticket-stub"><?= $numero ?></div>
          <div class="ticket-body">
            <div class="ticket-campaign"><?= $campanha ?></div>
            <div class="ticket-prize-label">Prêmio</div>
            <div class="ticket-prize"><?= $premio ?></div>
            <div class="ticket-footer">
              <span class="ticket-value">R$ <?= $valor ?></span>
              <span class="ticket-number"><?= $numero ?></span>
            </div>
          </div>
        </div>
        <?php endfor; ?>
      </div>

      <div class="divider">✦ ✦ ✦</div>

      <div class="print-bar">
        <button class="btn-print" onclick="window.print()">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3
                     11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1
                     1zm-1-9H6v4h12V3z"/>
          </svg>
          Imprimir Bilhetes
        </button>
      </div>

    </div>

  <?php endif; ?>

</body>
</html>