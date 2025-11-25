<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Queue — Mockup</title>
    <style>
        /* added red accent to the palette */
        :root{--bg:#0f172a;--card:#0b1220;--muted:#94a3b8;--accent:#7c3aed;--accent-red:#ef4444}
        *{box-sizing:border-box;font-family:Inter,ui-sans-serif,system-ui,Segoe UI,Helvetica,Arial}
        body{margin:0;background:linear-gradient(180deg,#071029 0%,#071733 100%);color:#e6eef8}
        .container{max-width:1100px;margin:32px auto;padding:24px}
        header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
        .brand{display:flex;gap:12px;align-items:center}
        /* logo now uses a red -> purple gradient for stronger accent */
        .logo{width:48px;height:48px;background:linear-gradient(135deg,var(--accent-red),#7c3aed);border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:700}
        h1{font-size:20px;margin:0}
        .layout{display:grid;grid-template-columns:1fr 360px;gap:20px}
        .card{background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.03);padding:16px;border-radius:12px}
        .now-playing{display:flex;gap:14px;align-items:center}
        /* album art gets a subtle red tint */
        .art{width:84px;height:84px;background:linear-gradient(135deg,var(--accent-red),#334155);border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:700}
        .track-info{line-height:1}
        .track-title{font-size:16px;font-weight:600}
        .track-meta{color:var(--muted);font-size:13px}
        .queue-list{margin-top:12px;display:flex;flex-direction:column;gap:10px}
        .queue-item{display:flex;gap:12px;align-items:center;padding:10px;border-radius:8px;background:linear-gradient(180deg,rgba(255,255,255,0.01),transparent)}
        /* position badges receive a faint red background */
        .pos{width:34px;height:34px;border-radius:8px;background:rgba(239,68,68,0.08);display:flex;align-items:center;justify-content:center;font-weight:600;color:#fff}
        .meta{flex:1;min-width:0}
        .meta .title{font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .meta .sub{color:var(--muted);font-size:13px}
        /* durations use a warm/red tint */
        .duration{color:#fecaca;font-size:13px}
        form .field{display:flex;flex-direction:column;margin-bottom:10px}
        label{font-size:13px;color:var(--muted);margin-bottom:6px}
        input[type=text], select{padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.03);background:transparent;color:inherit}
        /* primary buttons use the red accent */
        button{background:var(--accent-red);border:none;color:white;padding:10px 12px;border-radius:8px;font-weight:600;cursor:pointer}
        /* secondary buttons keep a subtle red-tinted border */
        button.secondary{background:transparent;border:1px solid rgba(239,68,68,0.12);color:var(--muted)}
        .hint{color:var(--muted);font-size:12px;margin-top:8px}
        @media(max-width:920px){.layout{grid-template-columns:1fr}.container{padding:16px}}
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">
                <div class="logo">🎵</div>
                <div>
                    <h1>TreppFM — Järjekord</h1>
                    <div class="hint">Visual mockup only — no backend connected</div>
                </div>
            </div>
           
        </header>

        <div class="layout">
            <main>
                <section class="card">
                    <div class="now-playing">
                        <div class="art">🎵</div>
                        <div class="track-info">
                            <div class="track-title">Praegu — "Rahvalaul"</div>
                            <div class="track-meta">Kermo Murel • Requested by: Jaan</div>
                            <div class="hint">Elapsed 1:23 / 2:32</div>
                        </div>
                    </div>

                    <hr style="opacity:.06;margin:12px 0;border:none;height:1px;background:rgba(255,255,255,0.03)">

                    <h3 style="margin:0 0 10px 0">Järjekord</h3>
                    <div class="queue-list">
                        <!-- Sample items -->
                        <div class="queue-item">
                            <div class="pos">1</div>
                            <div class="meta">
                                <div class="title">Öösel autoroolis</div>
                                <div class="sub">DND — requested by: Karl</div>
                            </div>
                            <div class="duration">4:02</div>
                        </div>

                        <div class="queue-item">
                            <div class="pos">2</div>
                            <div class="meta">
                                <div class="title">The Nights</div>
                                <div class="sub">Avicii — requested by: Mark</div>
                            </div>
                            <div class="duration">3:45</div>
                        </div>

                        <div class="queue-item">
                            <div class="pos">3</div>
                            <div class="meta">
                                <div class="title">On & On</div>
                                <div class="sub">Cartoon — requested by: Harry</div>
                            </div>
                            <div class="duration">3:17</div>
                        </div>

                        <!-- placeholder for more -->
                        <div class="queue-item" style="opacity:.7">
                            <div class="pos">4</div>
                            <div class="meta">
                                <div class="title">...</div>
                                <div class="sub">Rohkem laule järjekorras</div>
                            </div>
                            <div class="duration">—</div>
                        </div>
                    </div>
                </section>

                
            </main>

            <aside>
                <div class="card">
                    <h3 style="margin-top:0">Lisa laul</h3>
                    <p class="hint">Vali oma soovilaul.</p>

                    <form>
                        <div class="field">
                            <label for="title">Laulu pealkiri</label>
                            <input id="title" type="text" placeholder="nt. Blinding Lights" />
                        </div>

                       

                        <div class="field">
                            <label for="requester">Soovija nimi</label>
                            <input id="requester" type="text" placeholder="Sinu nimi" />
                        </div>

                        

                        <div style="display:flex;gap:8px;margin-top:6px">
                            <button type="button" disabled title="Mockup: disabled">Lisa järjekorda</button>
                        </div>
                    </form>
                </div>

                
            </aside>
        </div>
    </div>
    <!-- Page footer -->
    <footer class="bg-gray-800 text-white py-6">
        <div class="container mx-auto px-4 flex flex-col sm:flex-row items-center justify-between">
            <p class="text-sm">&copy; {{ date('Y') }} TreppFM. Kõik õigused kaitstud. Veebilahendus loodud ❤️'ga Harry poolt.</p>

            <div class="flex space-x-4 mt-4 sm:mt-0">
                <a href="https://www.instagram.com/treppbaar/" target="_blank" class="text-white hover:text-pink-500">
                    <i class="fab fa-instagram text-2xl"></i>
                </a>
                <a href="https://www.facebook.com/Treppbaar" target="_blank" class="text-white hover:text-blue-500">
                    <i class="fab fa-facebook text-2xl"></i>
                </a>
            </div>
        </div>
    </footer>

</body>
</html>

