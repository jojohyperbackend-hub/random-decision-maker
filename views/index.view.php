<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Random Decision Maker</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=VT323&family=Overpass+Mono:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            sun:  '#FDEB9E',
            mint: '#7AE2CF',
            teal: '#077A7D',
            deep: '#06202B',
          },
          fontFamily: {
            pixel: ['VT323', 'monospace'],
            mono:  ['Overpass Mono', 'monospace'],
          },
          boxShadow: {
            brutal:       '5px 5px 0px #06202B',
            'brutal-sm':  '3px 3px 0px #06202B',
            'brutal-lg':  '8px 8px 0px #06202B',
            'brutal-teal':'5px 5px 0px #077A7D',
          }
        }
      }
    }
  </script>

  <style>
    :root {
      --col-sun:  #FDEB9E;
      --col-mint: #7AE2CF;
      --col-teal: #077A7D;
      --col-deep: #06202B;
      --border-brutal: 3px solid #06202B;
      --shadow-brutal: 5px 5px 0px #06202B;
    }

    * { box-sizing: border-box; }

    body {
      background-color: var(--col-sun);
      background-image:
        repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(6,32,43,0.08) 39px, rgba(6,32,43,0.08) 40px),
        repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(6,32,43,0.08) 39px, rgba(6,32,43,0.08) 40px);
      font-family: 'Overpass Mono', monospace;
      color: var(--col-deep);
      min-height: 100vh;
    }

    h1, h2, h3, .font-pixel { font-family: 'VT323', monospace; }

    /* ── Glass card ── */
    .glass-card {
      background: rgba(253,235,158,0.35);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 3px solid var(--col-deep);
      border-radius: 8px;
      box-shadow: var(--shadow-brutal);
    }
    .glass-card-alt {
      background: rgba(7,122,125,0.15);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 3px solid var(--col-deep);
      border-radius: 8px;
      box-shadow: var(--shadow-brutal);
    }

    /* ── Buttons ── */
    .btn-primary {
      background: var(--col-teal);
      color: var(--col-sun);
      border: 3px solid var(--col-deep);
      border-radius: 4px;
      box-shadow: 5px 5px 0px var(--col-deep);
      font-family: 'VT323', monospace;
      font-size: 1.6875rem;
      padding: 6px 24px;
      letter-spacing: 0.05em;
      cursor: pointer;
      transition: transform 0.1s, box-shadow 0.1s, background 0.1s, color 0.1s;
      line-height: 1.2;
    }
    .btn-primary:hover {
      background: var(--col-mint);
      color: var(--col-deep);
      transform: translate(-2px, -2px);
      box-shadow: 7px 7px 0px var(--col-deep);
    }
    .btn-primary:active { transform: translate(0,0); box-shadow: 3px 3px 0px var(--col-deep); }
    .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

    .btn-secondary {
      background: transparent;
      color: var(--col-deep);
      border: 3px solid var(--col-deep);
      border-radius: 4px;
      box-shadow: 3px 3px 0px var(--col-deep);
      font-family: 'VT323', monospace;
      font-size: 1.3rem;
      padding: 4px 16px;
      cursor: pointer;
      transition: transform 0.1s, box-shadow 0.1s, background 0.1s;
      line-height: 1.2;
    }
    .btn-secondary:hover {
      background: var(--col-mint);
      transform: translate(-2px, -2px);
      box-shadow: 5px 5px 0px var(--col-deep);
    }
    .btn-secondary:active { transform: translate(0,0); box-shadow: 2px 2px 0px var(--col-deep); }

    .btn-danger {
      background: var(--col-deep);
      color: var(--col-sun);
      border: 3px solid var(--col-deep);
      border-radius: 4px;
      box-shadow: 3px 3px 0px var(--col-teal);
      font-family: 'VT323', monospace;
      font-size: 1.3rem;
      padding: 4px 16px;
      cursor: pointer;
      transition: transform 0.1s, box-shadow 0.1s, background 0.1s, color 0.1s;
      line-height: 1.2;
    }
    .btn-danger:hover {
      background: var(--col-sun);
      color: var(--col-deep);
      transform: translate(-2px, -2px);
      box-shadow: 5px 5px 0px var(--col-teal);
    }
    .btn-danger:active { transform: translate(0,0); }

    /* ── Input ── */
    .brutal-input {
      background: rgba(253,235,158,0.6);
      backdrop-filter: blur(4px);
      border: 3px solid var(--col-deep);
      border-radius: 4px;
      font-family: 'Overpass Mono', monospace;
      font-size: 1rem;
      color: var(--col-deep);
      padding: 8px 12px;
      width: 100%;
      box-shadow: inset 2px 2px 0px rgba(6,32,43,0.15);
      outline: none;
      transition: border-color 0.1s, box-shadow 0.1s;
    }
    .brutal-input:focus {
      border-color: var(--col-teal);
      box-shadow: 3px 3px 0px var(--col-teal);
    }
    .brutal-input::placeholder { color: rgba(6,32,43,0.4); }

    select.brutal-input { cursor: pointer; }

    /* ── Badge ── */
    .badge {
      background: var(--col-deep);
      color: var(--col-mint);
      font-family: 'Overpass Mono', monospace;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      padding: 2px 8px;
      border-radius: 4px;
      text-transform: uppercase;
      display: inline-block;
    }
    .badge-teal {
      background: var(--col-teal);
      color: var(--col-sun);
    }

    /* ── Dice ── */
    .dice-face {
      width: 80px;
      height: 80px;
      background: var(--col-mint);
      border: 3px solid var(--col-deep);
      border-radius: 8px;
      box-shadow: 5px 5px 0px var(--col-deep);
      font-family: 'VT323', monospace;
      font-size: 2.5rem;
      color: var(--col-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      user-select: none;
    }

    @keyframes diceRoll {
      0%   { transform: rotate(0deg)   scale(1); }
      25%  { transform: rotate(180deg) scale(1.1); }
      50%  { transform: rotate(360deg) scale(0.9); }
      75%  { transform: rotate(540deg) scale(1.1); }
      100% { transform: rotate(720deg) scale(1); }
    }
    .dice-rolling { animation: diceRoll 0.8s ease-in-out; }

    /* ── Result reveal ── */
    @keyframes revealResult {
      0%   { opacity: 0; transform: translateY(12px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .result-reveal { animation: revealResult 0.4s ease-out forwards; }

    /* ── Option tag ── */
    .option-tag {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(253,235,158,0.7);
      border: 2px solid var(--col-deep);
      border-radius: 4px;
      padding: 4px 8px;
      font-size: 0.875rem;
      box-shadow: 2px 2px 0px var(--col-deep);
    }
    .option-tag button {
      background: none;
      border: none;
      cursor: pointer;
      color: var(--col-deep);
      font-size: 1rem;
      line-height: 1;
      padding: 0;
      opacity: 0.5;
      transition: opacity 0.1s;
    }
    .option-tag button:hover { opacity: 1; }

    /* ── Fate log row ── */
    .fate-row {
      border-bottom: 2px solid rgba(6,32,43,0.15);
      padding: 10px 0;
      transition: background 0.1s;
    }
    .fate-row:last-child { border-bottom: none; }

    /* ── Divider ── */
    .brutal-divider {
      border: none;
      border-top: 3px solid var(--col-deep);
      margin: 0;
    }

    /* ── Toast ── */
    #toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 999;
      transition: opacity 0.3s, transform 0.3s;
    }
    #toast.hidden { opacity: 0; pointer-events: none; transform: translateY(8px); }
    .toast-box {
      background: var(--col-deep);
      color: var(--col-mint);
      font-family: 'VT323', monospace;
      font-size: 1.2rem;
      border: 3px solid var(--col-teal);
      border-radius: 4px;
      box-shadow: 4px 4px 0px var(--col-teal);
      padding: 10px 20px;
      min-width: 200px;
    }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: var(--col-sun); }
    ::-webkit-scrollbar-thumb { background: var(--col-teal); border: 2px solid var(--col-deep); border-radius: 4px; }
  </style>
</head>
<body class="p-4 md:p-8">

  <!-- ══ HEADER ══════════════════════════════════════════════════════════════ -->
  <header class="mb-6">
    <div class="glass-card px-6 py-4 flex items-center justify-between flex-wrap gap-3">
      <div>
        <h1 class="font-pixel text-deep" style="font-size:3.5rem; line-height:1;">
          ⚔ RANDOM DECISION MAKER
        </h1>
        <p class="text-xs font-mono text-teal tracking-widest uppercase mt-1">
          FATE ENGINE v1.0 — DnD RNG ORACLE
        </p>
      </div>
      <div class="badge badge-teal text-sm px-3 py-1">
        The dice decide all
      </div>
    </div>
  </header>

  <!-- ══ MAIN GRID ════════════════════════════════════════════════════════════ -->
  <main class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">

    <!-- ── LEFT: INPUT PANEL (col-span-3) ────────────────────────────────── -->
    <section class="glass-card p-6 md:col-span-3 flex flex-col gap-5">
      <div class="flex items-center justify-between">
        <h2 class="font-pixel text-deep" style="font-size:2.1875rem; line-height:1;">
          OPTIONS
        </h2>
        <span id="option-counter" class="badge">0 / 10</span>
      </div>
      <hr class="brutal-divider">

      <!-- Input tambah opsi -->
      <div class="flex gap-2">
        <input
          id="option-input"
          type="text"
          class="brutal-input"
          placeholder="Tulis opsi lalu tekan Enter..."
          maxlength="100"
          autocomplete="off"
        >
        <button class="btn-secondary px-3" onclick="addOption()" title="Tambah opsi">+</button>
      </div>

      <!-- Tags opsi -->
      <div id="option-tags" class="flex flex-wrap gap-2 min-h-[36px]">
        <span id="option-empty-hint" class="text-xs font-mono opacity-40 self-center">
          Belum ada opsi. Minimal 2 untuk roll.
        </span>
      </div>

      <hr class="brutal-divider">

      <!-- Dice type + deck name -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-mono text-teal uppercase tracking-widest mb-2">
            JENIS DADU
          </label>
          <select id="dice-type" class="brutal-input">
            <option value="d20">⚄ D20 — Standard</option>
            <option value="d6">⚀ D6 — Classic</option>
            <option value="d100">⚅ D100 — Fate</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-mono text-teal uppercase tracking-widest mb-2">
            NAMA DECK <span class="opacity-50 normal-case">(opsional)</span>
          </label>
          <input
            id="deck-name-input"
            type="text"
            class="brutal-input"
            placeholder="one-time"
            maxlength="100"
            autocomplete="off"
          >
        </div>
      </div>

      <!-- Actions -->
      <div class="flex flex-wrap gap-3 mt-auto pt-2">
        <button class="btn-primary flex-1" onclick="doRoll()" id="btn-roll">
          ⚄ ROLL THE DICE
        </button>
        <button class="btn-secondary" onclick="saveDeck()" title="Simpan sebagai Deck">
          SAVE DECK
        </button>
        <button class="btn-secondary" onclick="clearOptions()" title="Bersihkan semua opsi">
          CLEAR
        </button>
      </div>
    </section>

    <!-- ── RIGHT: DICE + RESULT PANEL (col-span-2) ───────────────────────── -->
    <section class="glass-card-alt p-6 md:col-span-2 flex flex-col items-center justify-center gap-5 min-h-[300px]">

      <!-- Dice visual -->
      <div class="text-center">
        <div id="dice-el" class="dice-face mx-auto mb-2" onclick="doRoll()">
          ?
        </div>
        <span id="dice-type-label" class="badge">D20</span>
      </div>

      <!-- Result area -->
      <div id="result-area" class="text-center w-full">
        <p class="text-xs font-mono text-teal uppercase tracking-widest mb-2 opacity-60">
          WAITING FOR ROLL...
        </p>
        <div id="chosen-option" class="font-pixel text-deep" style="font-size:2.1875rem; line-height:1.1; min-height:2.5rem; word-break:break-word;">
          ———
        </div>
        <p id="flavor-text" class="text-xs font-mono text-deep opacity-60 mt-3 italic leading-relaxed min-h-[2.5rem]"></p>
      </div>

      <!-- Re-roll button (hidden by default) -->
      <button id="btn-reroll" class="btn-secondary w-full hidden" onclick="doReRoll()">
        ↺ RE-ROLL
      </button>

    </section>
  </main>

  <!-- ══ DECK MANAGER ══════════════════════════════════════════════════════ -->
  <section class="glass-card p-6 mb-4">
    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
      <h2 class="font-pixel text-deep" style="font-size:2.1875rem; line-height:1;">
        DECK MANAGER
      </h2>
      <span class="text-xs font-mono text-teal uppercase tracking-widest opacity-70">
        <?= count($deckNames) ?> DECK TERSIMPAN
      </span>
    </div>
    <hr class="brutal-divider mb-4">

    <?php if (empty($deckNames)): ?>
      <p class="text-xs font-mono opacity-40 text-center py-4">
        Belum ada deck tersimpan. Buat opsi lalu klik SAVE DECK.
      </p>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="deck-list">
        <?php foreach ($deckNames as $deck): ?>
          <div class="flex items-center justify-between gap-2 p-3 rounded" style="border: 2px solid var(--col-deep); background: rgba(253,235,158,0.5); box-shadow: 3px 3px 0px var(--col-deep);">
            <span class="font-mono text-sm font-medium truncate" title="<?= htmlspecialchars($deck) ?>">
              <?= htmlspecialchars($deck) ?>
            </span>
            <div class="flex gap-2 flex-shrink-0">
              <button class="btn-secondary" style="font-size:1rem; padding: 2px 10px;"
                data-deck="<?= htmlspecialchars($deck) ?>" onclick="loadDeck(this.dataset.deck)">
                LOAD
              </button>
              <button class="btn-danger" style="font-size:1rem; padding: 2px 10px;"
                data-deck="<?= htmlspecialchars($deck) ?>" onclick="confirmDeleteDeck(this.dataset.deck)">
                HAPUS
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- ══ FATE LOG ═══════════════════════════════════════════════════════════ -->
  <section class="glass-card p-6">
    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
      <h2 class="font-pixel text-deep" style="font-size:2.1875rem; line-height:1;">
        FATE LOG
      </h2>
      <!-- Filter by deck -->
      <div class="flex items-center gap-2">
        <label class="text-xs font-mono text-teal uppercase tracking-widest">FILTER:</label>
        <select id="history-filter" class="brutal-input" style="width:auto; padding: 4px 10px; font-size:0.8125rem;" onchange="filterHistory()">
          <option value="">— SEMUA —</option>
          <?php foreach ($deckNames as $deck): ?>
            <option value="<?= htmlspecialchars($deck) ?>"><?= htmlspecialchars($deck) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <hr class="brutal-divider mb-2">

    <div id="fate-log">
      <?php if (empty($history)): ?>
        <p class="text-xs font-mono opacity-40 text-center py-6">
          Belum ada roll. Coba roll pertamamu.
        </p>
      <?php else: ?>
        <?php foreach ($history as $row): ?>
          <div class="fate-row">
            <div class="flex items-start justify-between gap-3 flex-wrap">
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap mb-1">
                  <span class="badge"><?= htmlspecialchars($row['dice_type']) ?></span>
                  <span class="badge badge-teal"><?= htmlspecialchars($row['deck_name']) ?></span>
                </div>
                <p class="font-pixel text-deep text-xl leading-tight truncate" title="<?= htmlspecialchars($row['chosen_option']) ?>">
                  <?= htmlspecialchars($row['chosen_option']) ?>
                </p>
                <p class="text-xs font-mono opacity-50 italic mt-1"><?= htmlspecialchars($row['flavor_text']) ?></p>
              </div>
              <div class="text-right flex-shrink-0">
                <div class="dice-face" style="width:44px; height:44px; font-size:1.3rem; box-shadow: 3px 3px 0px var(--col-deep);">
                  <?= (int)$row['roll_value'] ?>
                </div>
                <p class="text-xs font-mono opacity-40 mt-1 whitespace-nowrap">
                  <?= date('d/m H:i', strtotime($row['created_at'])) ?>
                </p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- ══ TOAST ══════════════════════════════════════════════════════════════ -->
  <div id="toast" class="hidden">
    <div class="toast-box" id="toast-msg"></div>
  </div>

  <!-- ══ CONFIRM MODAL ══════════════════════════════════════════════════════ -->
  <div id="modal-overlay" class="fixed inset-0 flex items-center justify-center z-50 hidden" style="background: rgba(6,32,43,0.6); backdrop-filter: blur(4px);">
    <div class="glass-card p-6 max-w-sm w-full mx-4">
      <h3 class="font-pixel text-deep mb-2" style="font-size:1.6875rem;">HAPUS DECK?</h3>
      <p class="text-sm font-mono mb-1 opacity-70">Deck yang akan dihapus:</p>
      <p class="font-mono font-semibold text-teal mb-4" id="modal-deck-name"></p>
      <p class="text-xs font-mono opacity-60 mb-5">Semua riwayat roll dari deck ini juga akan terhapus. Tindakan ini tidak bisa dibatalkan.</p>
      <div class="flex gap-3">
        <button class="btn-danger flex-1" onclick="executeDeckDelete()">YA, HAPUS</button>
        <button class="btn-secondary flex-1" onclick="closeModal()">BATAL</button>
      </div>
    </div>
  </div>

  <!-- ══ SCRIPT ═════════════════════════════════════════════════════════════ -->
  <script>
    // ── State ────────────────────────────────────────────────────────────────
    let options       = [];
    let lastOptions   = [];
    let lastDiceType  = 'd20';
    let pendingDelete = null;

    // ── Options ──────────────────────────────────────────────────────────────
    const optionInput   = document.getElementById('option-input');
    const optionTags    = document.getElementById('option-tags');
    const optionCounter = document.getElementById('option-counter');
    const optionHint    = document.getElementById('option-empty-hint');

    optionInput.addEventListener('keydown', e => {
      if (e.key === 'Enter') { e.preventDefault(); addOption(); }
    });

    function addOption() {
      const val = optionInput.value.trim();
      if (!val) return;
      if (options.length >= 10) { showToast('Maksimal 10 opsi.'); return; }
      if (options.includes(val)) { showToast('Opsi sudah ada.'); return; }
      options.push(val);
      optionInput.value = '';
      renderOptions();
      optionInput.focus();
    }

    function removeOption(idx) {
      options.splice(idx, 1);
      renderOptions();
    }

    function renderOptions() {
      optionHint.style.display = options.length === 0 ? 'inline' : 'none';
      optionCounter.textContent = `${options.length} / 10`;

      // rebuild tags
      const existing = optionTags.querySelectorAll('.option-tag');
      existing.forEach(el => el.remove());

      options.forEach((opt, i) => {
        const tag = document.createElement('div');
        tag.className = 'option-tag';
        tag.innerHTML = `<span class="truncate max-w-[160px]" title="${escHtml(opt)}">${escHtml(opt)}</span>
          <button onclick="removeOption(${i})" title="Hapus opsi">✕</button>`;
        optionTags.appendChild(tag);
      });
    }

    function clearOptions() {
      options = [];
      renderOptions();
      document.getElementById('deck-name-input').value = '';
    }

    // ── Roll ─────────────────────────────────────────────────────────────────
    async function doRoll() {
      if (options.length < 2) { showToast('Minimal 2 opsi untuk roll.'); return; }

      const diceType = document.getElementById('dice-type').value;
      const deckName = document.getElementById('deck-name-input').value.trim() || 'one-time';

      lastOptions  = [...options];
      lastDiceType = diceType;

      setRolling(true);

      try {
        const res = await fetch('?action=roll', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ options, dice_type: diceType, deck_name: deckName })
        });
        const json = await res.json();
        if (!json.success) { showToast(json.message); setRolling(false); return; }
        revealResult(json.data);
      } catch(e) {
        showToast('Koneksi gagal.');
      }

      setRolling(false);
    }

    async function doReRoll() {
      if (lastOptions.length < 2) return;

      options   = [...lastOptions];
      renderOptions();

      const deckName = document.getElementById('deck-name-input').value.trim() || 'one-time';
      setRolling(true);

      try {
        const res = await fetch('?action=roll', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ options: lastOptions, dice_type: lastDiceType, deck_name: deckName })
        });
        const json = await res.json();
        if (!json.success) { showToast(json.message); setRolling(false); return; }
        revealResult(json.data);
      } catch(e) {
        showToast('Koneksi gagal.');
      }

      setRolling(false);
    }

    function setRolling(state) {
      const diceEl  = document.getElementById('dice-el');
      const btnRoll = document.getElementById('btn-roll');

      if (state) {
        diceEl.classList.add('dice-rolling');
        diceEl.textContent = '?';
        btnRoll.disabled   = true;
        document.getElementById('btn-reroll').classList.add('hidden');
        document.getElementById('chosen-option').textContent = '———';
        document.getElementById('flavor-text').textContent   = '';
        document.querySelector('#result-area p').style.opacity = '0.6';
      } else {
        setTimeout(() => diceEl.classList.remove('dice-rolling'), 800);
        btnRoll.disabled = false;
      }
    }

    function revealResult(data) {
      const diceEl    = document.getElementById('dice-el');
      const chosenEl  = document.getElementById('chosen-option');
      const flavorEl  = document.getElementById('flavor-text');
      const labelEl   = document.getElementById('dice-type-label');
      const hintEl    = document.querySelector('#result-area p');

      setTimeout(() => {
        diceEl.textContent    = data.roll_value;
        labelEl.textContent   = data.dice_type.toUpperCase();
        hintEl.textContent    = 'THE DICE HAVE SPOKEN';
        hintEl.style.opacity  = '1';

        chosenEl.textContent  = data.chosen_option;
        chosenEl.classList.remove('result-reveal');
        void chosenEl.offsetWidth;
        chosenEl.classList.add('result-reveal');

        flavorEl.textContent  = `"${data.flavor_text}"`;

        document.getElementById('btn-reroll').classList.remove('hidden');
        appendFateLog(data);
      }, 850);
    }

    // ── Deck ─────────────────────────────────────────────────────────────────
    async function saveDeck() {
      const deckName = document.getElementById('deck-name-input').value.trim();
      if (!deckName || deckName === 'one-time') { showToast('Isi nama deck terlebih dahulu.'); return; }
      if (options.length < 2) { showToast('Minimal 2 opsi untuk menyimpan deck.'); return; }

      try {
        const res = await fetch('?action=saveDeck', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ deck_name: deckName, options })
        });
        const json = await res.json();
        showToast(json.success ? `Deck "${deckName}" disimpan!` : json.message);
        if (json.success) setTimeout(() => location.reload(), 1000);
      } catch(e) {
        showToast('Koneksi gagal.');
      }
    }

    async function loadDeck(deckName) {
      try {
        const res = await fetch(`?action=loadDeck&deck_name=${encodeURIComponent(deckName)}`);
        const json = await res.json();
        if (!json.success) { showToast(json.message); return; }
        options = json.data.options;
        document.getElementById('deck-name-input').value = deckName;
        renderOptions();
        showToast(`Deck "${deckName}" dimuat.`);
      } catch(e) {
        showToast('Koneksi gagal.');
      }
    }

    function confirmDeleteDeck(deckName) {
      pendingDelete = deckName;
      document.getElementById('modal-deck-name').textContent = deckName;
      document.getElementById('modal-overlay').classList.remove('hidden');
    }

    function closeModal() {
      document.getElementById('modal-overlay').classList.add('hidden');
    }

    async function executeDeckDelete() {
      if (!pendingDelete) return;
      const deckToDelete = pendingDelete;
      closeModal();

      try {
        const res = await fetch('?action=deleteDeck', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ deck_name: deckToDelete })
        });
        const json = await res.json();
        showToast(json.success ? json.data.message : json.message);
        if (json.success) setTimeout(() => location.reload(), 1000);
      } catch(e) {
        showToast('Koneksi gagal.');
      }
    }

    // ── History filter ────────────────────────────────────────────────────────
    async function filterHistory() {
      const deckName = document.getElementById('history-filter').value;
      const url = deckName ? `?action=history&deck_name=${encodeURIComponent(deckName)}` : '?action=history';

      try {
        const res  = await fetch(url);
        const json = await res.json();
        if (!json.success) return;
        renderFateLog(json.data.history);
      } catch(e) {
        showToast('Koneksi gagal.');
      }
    }

    function renderFateLog(rows) {
      const log = document.getElementById('fate-log');
      if (!rows.length) {
        log.innerHTML = `<p class="text-xs font-mono opacity-40 text-center py-6">Tidak ada riwayat untuk filter ini.</p>`;
        return;
      }
      log.innerHTML = rows.map(row => `
        <div class="fate-row">
          <div class="flex items-start justify-between gap-3 flex-wrap">
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap mb-1">
                <span class="badge">${escHtml(row.dice_type)}</span>
                <span class="badge badge-teal">${escHtml(row.deck_name)}</span>
              </div>
              <p class="font-pixel text-deep text-xl leading-tight truncate">${escHtml(row.chosen_option)}</p>
              <p class="text-xs font-mono opacity-50 italic mt-1">${escHtml(row.flavor_text)}</p>
            </div>
            <div class="text-right flex-shrink-0">
              <div class="dice-face" style="width:44px; height:44px; font-size:1.3rem; box-shadow: 3px 3px 0px var(--col-deep);">
                ${parseInt(row.roll_value)}
              </div>
              <p class="text-xs font-mono opacity-40 mt-1 whitespace-nowrap">${formatDate(row.created_at)}</p>
            </div>
          </div>
        </div>
      `).join('');
    }

    function appendFateLog(data) {
      const log = document.getElementById('fate-log');
      const emptyHint = log.querySelector('p.text-center');
      if (emptyHint) emptyHint.remove();

      const now = new Date();
      const timestamp = `${String(now.getDate()).padStart(2,'0')}/${String(now.getMonth()+1).padStart(2,'0')} ${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;

      const row = document.createElement('div');
      row.className = 'fate-row result-reveal';
      row.innerHTML = `
        <div class="flex items-start justify-between gap-3 flex-wrap">
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap mb-1">
              <span class="badge">${escHtml(data.dice_type)}</span>
              <span class="badge badge-teal">${escHtml(data.deck_name)}</span>
            </div>
            <p class="font-pixel text-deep text-xl leading-tight truncate">${escHtml(data.chosen_option)}</p>
            <p class="text-xs font-mono opacity-50 italic mt-1">${escHtml(data.flavor_text)}</p>
          </div>
          <div class="text-right flex-shrink-0">
            <div class="dice-face" style="width:44px; height:44px; font-size:1.3rem; box-shadow: 3px 3px 0px var(--col-deep);">
              ${data.roll_value}
            </div>
            <p class="text-xs font-mono opacity-40 mt-1 whitespace-nowrap">${timestamp}</p>
          </div>
        </div>`;

      log.insertBefore(row, log.firstChild);
    }

    // ── Dice type label sync ──────────────────────────────────────────────────
    document.getElementById('dice-type').addEventListener('change', function() {
      document.getElementById('dice-type-label').textContent = this.value.toUpperCase();
    });

    // ── Toast ─────────────────────────────────────────────────────────────────
    let toastTimer = null;
    function showToast(msg) {
      const toast   = document.getElementById('toast');
      const toastMsg = document.getElementById('toast-msg');
      toastMsg.textContent = msg;
      toast.classList.remove('hidden');
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
    }

    // ── Modal close on overlay click ──────────────────────────────────────────
    document.getElementById('modal-overlay').addEventListener('click', function(e) {
      if (e.target === this) closeModal();
    });

    // ── Helpers ───────────────────────────────────────────────────────────────
    function escHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatDate(str) {
      const d = new Date(str.replace(' ', 'T'));
      return `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')} ${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`;
    }
  </script>

</body>
</html>