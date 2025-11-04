<?php
// ------- Editable text -------
$groom  = "Hein Lin Htet";
$bride  = "Thin Thin Htet";

$reception_dt   = "13 Nov 2025 - 6:30 pm";
$reception_day  = "Thursday";
$reception_venue= "The Upper House";
$reception_addr = "107 North Bridge Road,<br/>#07, Lobby A";

$ceremony_dt    = "16 Nov 2025 - 6:00 am";
$ceremony_day   = "Sunday";
$ceremony_venue = "ChanMyay Yeiktha";
$ceremony_addr  = "7 Galistan Ave,<br/>Singapore";

$button_text    = "Leave Message";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Save The Date</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Cormorant+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --gold: #c7a144;
      --ink:  #2b2b2b;
      --bg1: #fffaf1;
      --bg2: #fde9c9;
      --shadow: 0 10px 30px rgba(0,0,0,.18);
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0}
    body{
      background: linear-gradient(to bottom, var(--bg1), var(--bg2));
      color:var(--ink);
      font-family:"Cormorant Garamond", serif;
      min-height:100svh; max-height:100svh;
      overflow:hidden;    
      display:flex; align-items:center; justify-content:center;
    }

    .stage{
      position:relative;
      width: min(96vw, 1200px);
      height: min(94svh, 94dvh);
      display:flex; align-items:center; justify-content:center;
      padding: clamp(8px, 2.4vh, 36px);
    }

    /* WREATH */
    .art{
      position:absolute;
      inset: clamp(10px, 1.4vh, 18px);
      background: url('img/wreath.png') center / contain no-repeat;
      pointer-events:none;
      z-index: 1;
    }

    /* MOBILE-ONLY: soft circular plate to improve text contrast inside wreath */
    .plate{
      position:absolute;
      left:50%;
      top:52%;
      transform: translate(-50%,-50%);
      width: min(88vw, 560px);
      aspect-ratio: 1 / 1;
      border-radius: 50%;
      background: radial-gradient(ellipse at center,
                  rgba(255,253,247,.96) 0%,
                  rgba(255,248,228,.92) 55%,
                  rgba(255,248,228,.85) 100%);
      box-shadow: 0 10px 30px rgba(0,0,0,.10), inset 0 0 0 1px rgba(201,171,110,.35);
      z-index: 2;
      opacity: 0;            /* hidden by default; shown on mobile */
      pointer-events:none;
    }

    .save{
      font-size: clamp(16px, 2.4vw, 20px);
      letter-spacing:.08em;
      margin-top: 60px;
      text-shadow: 0 1px 0 #fff6;
    }
    .divider{
      width: clamp(90px, 14vw, 140px);
      height:1px; background:#0005;
      margin: clamp(6px, .8vh, 12px) auto clamp(10px, 1.3vh, 18px);
      margin-bottom: 40px;
    }

    .card{
      position: relative;
      z-index: 3; /* above wreath/plate */
      width: min(70vw, 680px);      
      max-width: 88%;
      text-align: center;
      margin-top: -180px;
    }

    .names{
      font-family:"Great Vibes", cursive;
      font-weight:600;
      font-size: clamp(32px, 6.0vw, 40px);
      line-height:1.18;
      margin: 0 0 clamp(6px, 1.2vh, 12px);
      text-shadow: 0 1px 0 #fff, 0 2px 12px rgba(0,0,0,.08);
    }
    .names .between{
      font-family: inherit;
      font-weight: 600;
      font-size: clamp(22px, 4.2vw, 28px);
      line-height: 1.1;
      opacity: .95;
      letter-spacing: .02em;
      margin: .30em 0;
      text-shadow: 0 1px 0 #fff;
    }
    .names .between .heart{
      display:inline-block;
      transform: translateY(1px);
    }

    .grid{
      margin-top: clamp(6px, 1.2vh, 16px);
      display: grid;
      grid-template-columns: 1fr clamp(1px, .15vw, 1px) 1fr; 
      justify-content: center;        
      column-gap: clamp(6px, 1.2vw, 16px);
      row-gap: clamp(6px, 1vh, 12px);
      align-items: start;
      font-size: clamp(13px, 1.6vw, 16px);
      padding-inline: clamp(36px, 10vw, 160px); /* keeps inside the circle */
    }

    .vline{
      width: 1px;
      height: 70%;           
      margin: auto;
      background: #0002;   
    }
    .col h4{ margin:.15em 0 .35em; font-size: clamp(15px, 2.1vw, 20px); font-weight:700; text-shadow: 0 1px 0 #fff; }
    .meta{ opacity:.92; line-height:1.65; }

    .sub{
      text-transform: uppercase;
      font-weight: 700;
      font-size: clamp(11px, 1.4vw, 13px);
      letter-spacing: .16em;
      color: #6d5b2d;
      opacity: .9;
      margin-bottom: .25em;
      text-shadow: 0 1px 0 #fff;
    }

    .cta{
      position:absolute;
      right: clamp(10px, 2.6vw, 32px);
      bottom: clamp(10px, 2.6vw, 28px);
      z-index: 4;
    }
    .btn-gold{
      font-family:"Cormorant Garamond", serif; font-weight:600; letter-spacing:.02em;
      font-size: clamp(13px, 1.8vw, 18px);
      padding:.55em 1.1em; border-radius:14px; border:1px solid #d7c18a; color:#3b2c15;
      background: linear-gradient(#f6edd5, #ead7ac); text-decoration:none; display:inline-block;
      box-shadow: inset 0 1px 0 #fff7e4, 0 8px 20px rgba(0,0,0,.12);
      transition: transform .08s ease, box-shadow .2s ease, filter .2s ease;
    }
    .btn-gold:hover{ transform:translateY(-1px); filter:brightness(1.03); box-shadow: inset 0 1px 0 #fff7e4, 0 12px 26px rgba(0,0,0,.16); }

    /* ===== Mobile fixes ===== */
    @media (max-width: 640px){
      .art{ opacity:.75; }               /* soften wreath */
      .plate{ opacity: .96; }            /* show contrast plate */

      .card{ width: 92vw; margin-top: -40px; } /* bring content down a bit */

      .save{ margin-top: 26px; }

      .names{
        font-size: clamp(28px, 9vw, 36px);
        line-height: 1.14;
        text-shadow: 0 1px 0 #fff, 0 2px 12px rgba(0,0,0,.08);
      }
      .names .between{
        font-size: clamp(18px, 6.4vw, 22px);
        margin: .22em 0;
      }

      .grid{
        grid-template-columns: 1fr;         /* stack for readability */
        gap: clamp(8px, 1.2vh, 14px);
        padding-inline: clamp(12px, 6vw, 40px);
        font-size: clamp(14px, 4.2vw, 16px);
        text-align: center;
      }
      .vline{ display:none; }

      .col h4{ font-size: clamp(16px, 4.8vw, 18px); }
      .meta{ opacity: .98; }

      .cta{ right: 50%; transform: translateX(50%); bottom: 16px; }
      .btn-gold{ font-size: 16px; padding:.6em 1.2em; }
    }

    /* Modal styles */
    .modal-backdrop{
      position:fixed; inset:0; background: rgba(0,0,0,.45);
      display:none; align-items:center; justify-content:center;
      padding: 20px; z-index: 50;
    }
    .modal-backdrop.open{ display:flex; }
    .modal-card{
      width:min(560px, 96vw);
      max-height: 86svh;
      background: #fff8ef;
      border:1px solid #e9d7b0;
      border-radius: 18px;
      box-shadow: var(--shadow);
      overflow:hidden; display:flex; flex-direction:column;
      animation: pop .12s ease-out;
      font-family: "Cormorant Garamond", serif;
    }
    @keyframes pop{ from{ transform: scale(.98); opacity:.9 } to{ transform: scale(1); opacity:1 } }
    .modal-head{ padding:14px 18px; background: linear-gradient(#fff2db, #fde7c5); border-bottom:1px solid #ead7ac; display:flex; align-items:center; justify-content:space-between; }
    .modal-title{ font-weight:700; font-size: clamp(18px, 2.2vw, 24px); letter-spacing:.02em; }
    .modal-close{ appearance:none; border:0; background:transparent; font-size:22px; line-height:1; cursor:pointer; padding:6px; border-radius:8px; }
    .modal-close:hover{ background:#0000000e; }
    .modal-body{ padding:16px 18px; overflow:auto; }
    .field{ margin-bottom:14px; text-align:left; }
    label{ display:block; margin-bottom:6px; font-weight:600; }
    input[type="text"], textarea{
      width:100%; border:1px solid #d9c79c; background:#fffdf7;
      border-radius:12px; padding:10px 12px; font-size:16px; font-family:inherit;
      outline:none; transition: box-shadow .15s ease, border-color .15s ease;
    }
    textarea{ min-height:120px; resize:vertical; }
    input[type="text"]:focus, textarea:focus{ border-color:#cfae59; box-shadow:0 0 0 3px #cfae5922; }
    .checkline{ display:flex; align-items:center; gap:10px; margin-bottom:12px; }
    .checkline input{ width:18px; height:18px; }
    .modal-foot{ padding:14px 18px; border-top:1px solid #ead7ac; display:flex; gap:10px; justify-content:flex-end; background: #fff4df; }
    .btn{ padding:.55em 1.1em; border-radius:12px; border:1px solid #bfbfbf; background:#fff; cursor:pointer; font-size:16px; }
    .btn:hover{ background:#f7f7f7; }
    .btn-primary{ border-color:#d7c18a; color:#3b2c15; background: linear-gradient(#f6edd5, #ead7ac); box-shadow: inset 0 1px 0 #fff7e4, 0 6px 12px rgba(0,0,0,.08); }
    .btn-primary:hover{ filter:brightness(1.03); }
    body.modal-open{ overflow:hidden; }
  </style>
</head>
<body>

  <main class="stage">
    <!-- Wreath -->
    <div class="art" aria-hidden="true"></div>

    <!-- Mobile contrast plate (hidden on desktop, auto visible on small screens) -->
    <div class="plate" aria-hidden="true"></div>

    <!-- Foreground content -->
    <section class="card" aria-label="Invitation">
      <div class="save">Save The Date</div>
      <div class="divider"></div>

      <div class="names">
        <?= htmlspecialchars($groom) ?><br/>
        <div class="between">
          Harry <span class="heart" role="img" aria-label="loves">❤️</span> Kim
        </div>
        <?= htmlspecialchars($bride) ?>
      </div>

      <div class="grid">
        <div class="col">
          <div class="sub">Dinner</div>
          <div><?= htmlspecialchars($reception_dt) ?></div>
          <h4><?= htmlspecialchars($reception_day) ?></h4>
          <div class="meta">
            <?= htmlspecialchars($reception_venue) ?><br/>
            <?= $reception_addr ?>
          </div>
        </div>

        <div class="vline" role="presentation"></div>

        <div class="col">
          <div class="sub">Morning Alms Offering</div>
          <div><?= htmlspecialchars($ceremony_dt) ?></div>
          <h4><?= htmlspecialchars($ceremony_day) ?></h4>
          <div class="meta">
            <?= htmlspecialchars($ceremony_venue) ?><br/>
            <?= $ceremony_addr ?>
          </div>
        </div>
      </div>
    </section>

    <div class="cta">
      <a class="btn-gold" href="#" id="openModalBtn"><?= htmlspecialchars($button_text) ?></a>
    </div>
  </main>

  <!-- Modal -->
  <div class="modal-backdrop" id="backdrop" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-card" role="document">
      <div class="modal-head">
        <div class="modal-title" id="modalTitle">Congratulation Message</div>
        <button class="modal-close" id="closeModalBtn" aria-label="Close">&times;</button>
      </div>

      <form id="messageForm">
        <div class="modal-body">
          <div class="checkline">
            <input type="checkbox" id="isAnon" />
            <label for="isAnon" style="margin:0; font-weight:500;">Send as anonymous</label>
          </div>

          <div class="field" id="nameField">
            <label for="guestName">Your Name</label>
            <input type="text" id="guestName" name="name" placeholder="Enter your name"/>
          </div>

          <div class="field">
            <label for="guestMsg">Leave Message</label>
            <textarea id="guestMsg" name="message" placeholder="Write your congratulation message..."></textarea>
          </div>
        </div>

        <div class="modal-foot">
          <button type="button" class="btn" id="cancelBtn">Cancel</button>
          <button type="submit" class="btn btn-primary">Send Message</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const openBtn   = document.getElementById('openModalBtn');
    const closeBtn  = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const backdrop  = document.getElementById('backdrop');
    const nameField = document.getElementById('nameField');
    const isAnon    = document.getElementById('isAnon');
    const form      = document.getElementById('messageForm');
    const guestName = document.getElementById('guestName');
    const guestMsg  = document.getElementById('guestMsg');

    function openModal(){
      backdrop.classList.add('open');
      backdrop.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      setTimeout(() => guestMsg.focus(), 50);
    }
    function closeModal(){
      backdrop.classList.remove('open');
      backdrop.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
    }

    function updateAnon(){
      nameField.style.display = isAnon.checked ? 'none' : 'block';
    }
    isAnon.addEventListener('change', updateAnon);
    updateAnon();

    openBtn.addEventListener('click', (e)=>{ e.preventDefault(); openModal(); });
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e)=>{ if(e.target === backdrop) closeModal(); });
    document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape' && backdrop.classList.contains('open')) closeModal(); });

    form.addEventListener('submit', (e)=>{
      e.preventDefault();
      const data = {
        anonymous: isAnon.checked,
        name: isAnon.checked ? "" : (guestName.value || "").trim(),
        message: (guestMsg.value || "").trim()
      };

      if(!data.message){
        alert("Please write your message.");
        guestMsg.focus();
        return;
      }
      if(!data.anonymous && !data.name){
        alert("Please enter your name, or tick Anonymous.");
        guestName.focus();
        return;
      }

      alert("Thank you! Your message has been captured.\n\n" +
            (data.anonymous ? "(Anonymous)" : ("From: " + data.name)) +
            "\n\n" + data.message);

      form.reset(); updateAnon(); closeModal();
    });
  </script>
</body>
</html>
