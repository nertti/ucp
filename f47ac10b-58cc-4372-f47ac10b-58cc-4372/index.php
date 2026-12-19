<?php
require_once __DIR__ . '/core.php';
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
session_name('nwopt_sess');
session_start();
header('X-Robots-Tag: noindex, nofollow');
$c = cfg();
$authed = !empty($_SESSION['auth']);
if (empty($c['enabled'])) {
    http_response_code(503);
    echo 'Утилита отключена.';
    exit;
}
if ($c['ip_allow'] && !in_array($_SERVER['REMOTE_ADDR'], $c['ip_allow'], true)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}
$csrf = $authed ? $_SESSION['csrf'] : '';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Служебная утилита</title>
    <style>
        :root {
            --bg: #14171c;
            --card: #1d222a;
            --line: #2c3440;
            --tx: #dbe2ea;
            --mut: #8b96a5;
            --acc: #4da3ff;
            --ok: #3fbf7f;
            --warn: #e6b450;
            --err: #e06c75
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font: 14px/1.5 system-ui, Segoe UI, Roboto, sans-serif;
            background: var(--bg);
            color: var(--tx)
        }

        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 18px
        }

        h1 {
            font-size: 20px;
            margin: 0 0 4px
        }

        h2 {
            font-size: 16px;
            margin: 0 0 10px
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 14px
        }

        .mut {
            color: var(--mut)
        }

        .small {
            font-size: 12px
        }

        input,
        select,
        button {
            font: inherit
        }

        input[type=text],
        input[type=password],
        input[type=number],
        input[type=date],
        select {
            background: #12151a;
            border: 1px solid var(--line);
            color: var(--tx);
            border-radius: 6px;
            padding: 7px 9px
        }

        input[type=number] {
            width: 90px
        }

        button {
            background: var(--acc);
            border: 0;
            color: #0b1220;
            border-radius: 6px;
            padding: 8px 14px;
            cursor: pointer;
            font-weight: 600
        }

        button.sec {
            background: #2c3440;
            color: var(--tx)
        }

        button.warn {
            background: var(--warn)
        }

        button.dang {
            background: var(--err)
        }

        button:disabled {
            opacity: .45;
            cursor: default
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 14px;
            flex-wrap: wrap
        }

        .tabs button {
            background: #2c3440;
            color: var(--tx)
        }

        .tabs button.on {
            background: var(--acc);
            color: #0b1220
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 10px
        }

        label.chk {
            display: flex;
            gap: 8px;
            align-items: center
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin: 12px 0
        }

        .stat {
            background: #12151a;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px
        }

        .stat b {
            display: block;
            font-size: 18px
        }

        .bar {
            height: 10px;
            background: #12151a;
            border-radius: 6px;
            overflow: hidden;
            margin: 8px 0
        }

        .bar i {
            display: block;
            height: 100%;
            background: var(--ok);
            width: 0
        }

        pre.log {
            background: #0d1014;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px;
            height: 260px;
            overflow: auto;
            font: 12px/1.45 Consolas, monospace;
            white-space: pre-wrap
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px
        }

        td,
        th {
            border-bottom: 1px solid var(--line);
            padding: 5px 8px;
            text-align: left;
            word-break: break-all
        }

        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700
        }

        .badge.dry {
            background: var(--warn);
            color: #241a00
        }

        .badge.real {
            background: var(--err);
            color: #2b0000
        }

        .badge.st {
            background: #2c3440;
            color: var(--tx)
        }

        .row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin: 8px 0
        }

        .note {
            border-left: 3px solid var(--warn);
            padding: 8px 12px;
            background: #221d10;
            border-radius: 0 6px 6px 0;
            margin: 10px 0
        }

        .ok {
            color: var(--ok)
        }

        .err {
            color: var(--err)
        }

        .warn {
            color: var(--warn)
        }

        #login {
            max-width: 420px;
            margin: 12vh auto
        }

        .iblist {
            max-height: 220px;
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 8px
        }

        .iblist label {
            display: flex;
            gap: 8px;
            padding: 2px 4px
        }

        .hide {
            display: none
        }
    </style>
</head>

<body>
    <?php if (!$authed): ?>
        <div class="wrap">
            <div class="card" id="login">
                <h1>Вход</h1>
                <p class="mut small">Введите ключ доступа из config.php</p>
                <div class="row"><input type="password" id="key" style="flex:1" placeholder="Ключ доступа"><button id="btnLogin">Войти</button></div>
                <div id="loginErr" class="err small"></div>
            </div>
        </div>
        <script>
            document.getElementById('btnLogin').onclick = async () => {
                const r = await fetch('api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'login',
                        key: document.getElementById('key').value
                    })
                });
                const j = await r.json();
                if (j.ok) location.reload();
                else document.getElementById('loginErr').textContent = j.error;
            };
            document.getElementById('key').addEventListener('keydown', e => {
                if (e.key === 'Enter') document.getElementById('btnLogin').click();
            });
        </script>
    <?php else: ?>
        <div class="wrap">
            <div class="row" style="justify-content:space-between">
                <div>
                    <h1>Оптимизация изображений старых новостей</h1>
                    <div class="mut small" id="envLine">Загрузка…</div>
                </div>
                <div class="row"><span id="diskBadge" class="badge st"></span><button class="sec" id="btnLogout">Выйти</button></div>
            </div>



            <div class="note small">БД не изменяется — только чтение. Перед заменой/удалением каждый файл копируется в
                <code>backup/</code> с полной структурой сайта (<code>backup/upload/iblock/…</code>, <code>backup/upload/resize_cache/…</code>).
                Откат: перетащить папку <code>upload</code> из <code>backup/</code> в корень сайта с заменой файлов.
                После завершения работ <b>удалите эту папку</b> или поставьте <code>enabled=false</code>.
            </div>

            <div class="card">
                <h2>Параметры обработки (общие для обоих режимов)</h2>
                <div class="grid">
                    <label>Длинная сторона, px <input type="number" id="o_max_side" min="16" max="4000"></label>
                    <label>JPEG качество <input type="number" id="o_jpeg_quality" min="30" max="95"></label>
                    <label>WebP качество <input type="number" id="o_webp_quality" min="30" max="95"></label>
                    <label>Мин. выигрыш, % <input type="number" id="o_min_saving_pct" min="0" max="50"></label>
                    <label>Пропускать файлы &lt; КБ <input type="number" id="o_min_file_kb" min="0" max="1024"></label>
                    <label>Обработчиков <select id="o_workers">
                            <option>1</option>
                            <option>2</option>
                            <option>3</option>
                            <option>4</option>
                        </select></label>
                    <label>Поле даты <label>Поле даты <select id="o_date_field">
  <option value="DATE_ACTIVE_FROM">DATE_ACTIVE_FROM (дата новости)</option>
  <option value="DATE_CREATE">DATE_CREATE (дата создания)</option>
  <option value="TIMESTAMP_X">TIMESTAMP_X (дата изменения)</option>
</select></label></label>
                </div>
                <div class="grid" style="margin-top:10px">
                    <label class="chk"><input type="checkbox" id="o_backup"> Бэкап оригиналов</label>
                    <label class="chk"><input type="checkbox" id="o_clean_cache"> Чистить resize_cache</label>
                    <label class="chk"><input type="checkbox" id="o_links"> Сжимать &lt;a href&gt; на картинки</label>
                    <label class="chk"><input type="checkbox" id="o_check_refs"> Пропускать файлы из свежих материалов</label>
                </div>
            </div>

            <div class="tabs">
                <button data-tab="single" class="on">Одиночная новость</button>
                <button data-tab="batch">Массовая обработка</button>
                <button data-tab="backup">Бэкапы и откат</button>
            </div>

            <div id="tab-single" class="card">
                <h2>Оптимизация одной новости</h2>
                <div class="row">
                    <input type="text" id="s_target" style="flex:1;min-width:280px" placeholder="URL новости, ID или CODE">
                    <label class="chk"><input type="checkbox" id="s_dry" checked> Сухой запуск</label>
                    <label class="chk"><input type="checkbox" id="s_fresh"> Разрешить свежие</label>
                    <button id="btnSingle">Выполнить</button>
                </div>
                <div id="s_status" class="mut small"></div>
                <div id="s_result"></div>
            </div>

            <div id="tab-batch" class="card hide">
                <h2>Массовая обработка по диапазону дат</h2>
                <div class="row"><button class="sec" id="btnIblocks">Загрузить инфоблоки</button><span class="mut small">Отметьте инфоблоки новостей</span></div>
                <div class="iblist" id="ibList"></div>
                <div class="row">
                    <label>Дата от <input type="date" id="b_from"></label>
                    <label>Дата до <input type="date" id="b_to"></label>
                    <button class="sec" id="btnOld5">Старше 5 лет</button>
                    <label class="chk"><input type="checkbox" id="b_dry" checked> Сухой запуск</label>
                    <span id="dryBadge" class="badge dry">СУХОЙ ЗАПУСК</span>
                </div>
                <div class="row">
                    <button id="btnStart">Запустить</button>
                    <button class="sec" id="btnPause" disabled>Пауза</button>
                    <button class="sec" id="btnResume" disabled>Продолжить</button>
                    <button class="dang" id="btnReset">Сбросить задание</button>
                    <span id="b_status" class="badge st">—</span>
                </div>
                <div class="bar"><i id="prog"></i></div>
                <div class="mut small" id="progText"></div>
                <div class="stats" id="stats"></div>
                <div class="err small" id="b_err"></div>
                <pre class="log" id="log"></pre>
            </div>

            <div id="tab-backup" class="card hide">
<h2>Резервные копии и откат</h2>
<div class="note small">Бэкап лежит в <code id="bkPath">backup/</code> и повторяет структуру сайта.
Пока бэкапы хранятся, место <b>не освобождается</b>. Проверьте сайт, затем удалите бэкапы — экономия станет реальной.<br><br>
<b>Откат через WinSCP:</b> откройте слева <code>&lt;uuid&gt;/backup/</code>, справа — корень сайта,
перетащите <b>папку <code>upload</code></b> из backup в корень сайта и подтвердите замену всех файлов.
Вернутся и оригиналы, и удалённые кэш-файлы. <b>Не перетаскивайте саму папку backup и служебные .htaccess/index.html.</b></div>
<div class="stats" id="bkStats"></div>
<div class="row">
  <button class="sec" id="btnBkRefresh">Обновить</button>
  <button class="warn" id="btnRestore">Восстановить оригиналы (встроенный откат)</button>
  <button class="dang" id="btnBkDelete">Удалить бэкапы (освободить место)</button>
</div>
<div class="mut small" id="bkStatus"></div>
</div>

            <div class="mut small">Пути: корень <span id="pDoc"></span> · загрузка <span id="pUp"></span> · данные утилиты: <code>data/</code> внутри этой папки.</div>
        </div>

        <script>
            const CSRF = <?= json_encode($csrf) ?>;
            let INFO = null,
                looping = false,
                logOffset = 0,
                fails = 0;
            const $ = id => document.getElementById(id);
            const sleep = ms => new Promise(r => setTimeout(r, ms));
            const mb = b => (b / 1048576).toFixed(1) + ' МБ';
            const gb = b => (b / 1073741824).toFixed(2) + ' ГБ';
            async function api(action, data = {}) {
                const r = await fetch('api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF': CSRF
                    },
                    body: JSON.stringify(Object.assign({
                        action
                    }, data))
                });
                const j = await r.json();
                if (!j.ok) throw new Error(j.error || 'Ошибка запроса');
                return j.data;
            }

            function opts() {
                return {
                    max_side: +$('o_max_side').value,
                    jpeg_quality: +$('o_jpeg_quality').value,
                    webp_quality: +$('o_webp_quality').value,
                    min_saving_pct: +$('o_min_saving_pct').value,
                    min_file_kb: +$('o_min_file_kb').value,
                    workers: +$('o_workers').value,
                    date_field: $('o_date_field').value,
                    backup: $('o_backup').checked,
                    clean_cache: $('o_clean_cache').checked,
                    links: $('o_links').checked,
                    check_refs: $('o_check_refs').checked
                };
            }

            function addLog(rows) {
                if (!rows || !rows.length) return;
                const el = $('log');
                let s = '';
                for (const r of rows) {
                    const t = new Date(r.ts * 1000).toLocaleTimeString();
                    if (r.a === 'done' || r.a === 'would') s += `${t} ✔ ${r.p||''} ${r.os?mb(r.os)+' → '+mb(r.ns):''} ${r.eid?'[news '+r.eid+']':''}\n`;
                    else if (r.a === 'error') s += `${t} ✖ ОШИБКА ${r.p||''} ${r.r||''}\n`;
                    else if (r.a === 'skip') s += `${t} – пропуск ${r.p||''} (${r.r||''})\n`;
                    else s += `${t} ${r.a||''} ${r.p||''} ${r.r||''}\n`;
                }
                el.textContent += s;
                el.scrollTop = el.scrollHeight;
            }

            function statCard(t, v) {
                return `<div class="stat"><span class="mut small">${t}</span><b>${v}</b></div>`;
            }

            function applyState(st) {
                $('b_status').textContent = {
                    idle: 'ожидание',
                    running: 'выполняется',
                    paused: 'пауза',
                    done: 'завершено',
                    error: 'ошибка'
                } [st.status] || st.status;
                $('b_err').textContent = st.error || '';
                const dry = st.params && st.params.opts && st.params.opts.dry;
                $('dryBadge').className = 'badge ' + (dry ? 'dry' : 'real');
                $('dryBadge').textContent = dry ? 'СУХОЙ ЗАПУСК' : 'БОЕВОЙ РЕЖИМ';
                $('btnPause').disabled = st.status !== 'running';
                $('btnResume').disabled = !(st.status === 'paused' || st.status === 'error');
                $('btnStart').disabled = st.status === 'running';
                const c = st.counters;
                if (st.phase === 'index') {
                    $('prog').style.width = '0%';
                    $('progText').textContent = 'Индексация свежих материалов: ' + c.indexed + ' ссылок…';
                } else {
                    const p = st.total ? Math.min(100, c.elements / st.total * 100) : 0;
                    $('prog').style.width = p + '%';
                    $('progText').textContent = `Новостей обработано: ${c.elements} из ${st.total} · в очереди: ${st.pending} · воркеров: ${st.workers}`;
                }
                $('stats').innerHTML=
  statCard(dry?'Будет сжато':'Сжато файлов',c.replaced)+statCard('Пропущено',c.skipped)+statCard('Ошибок',c.errors)+
  statCard(dry?'Потенц. экономия (оригиналы)':'Экономия на оригиналах',mb(c.saved))+
  statCard('resize_cache удалено',mb(c.cache))+statCard('Бэкапы заняли',mb(c.backup))+
  statCard(dry?'Итого потенциально':'Освободится после удаления бэкапов',mb(c.saved+c.cache));
            }
            async function refreshLog() {
                const r = await api('log', {
                    offset: logOffset
                });
                logOffset = r.next;
                addLog(r.rows);
            }
            async function workerLoop(wid) {
                while (true) {
                    let r;
                    try {
                        r = await api('tick', {
                            wid
                        });
                        fails = 0;
                    } catch (e) {
                        if (++fails >= 5) {
                            addLog([{
                                ts: Date.now() / 1000,
                                a: 'error',
                                p: 'Воркер остановлен: ' + e.message
                            }]);
                            break;
                        }
                        await sleep(2500);
                        continue;
                    }
                    applyState(r.state);
                    addLog(r.log);
                    if (r.free !== null && r.free !== undefined) $('diskBadge').textContent = 'Свободно: ' + gb(r.free);
                    if (r.state.status !== 'running') break;
                    await sleep(200);
                }
            }
            async function startWorkers() {
                if (looping) return;
                looping = true;
                const n = INFO ? Math.max(1, Math.min(4, +$('o_workers').value)) : 2;
                const jobs = [];
                for (let i = 0; i < n; i++) jobs.push(workerLoop('w' + i + '_' + Math.random().toString(36).slice(2, 7)));
                await Promise.all(jobs);
                looping = false;
                
                refreshInfo();
            }
            async function refreshInfo() {
                INFO = await api('info');
                //$('envLine').textContent = `PHP ${INFO.php} · GD: ${Object.entries(INFO.gd).filter(x=>x[1]).map(x=>x[0]).join(', ')} · лимит ${INFO.tlimit}s / ${INFO.mem}`;

                $('envLine').textContent=`PHP ${INFO.php} · БД: ${INFO.db_name} · дата: ${INFO.date_expr} · GD: ${Object.entries(INFO.gd).filter(x=>x[1]).map(x=>x[0]).join(', ')}`
  + (INFO.has_daf ? '' : ' · ⚠ нет DATE_ACTIVE_FROM — проверьте, та ли это БД!');



                if (INFO.disk_free !== null) $('diskBadge').textContent = 'Свободно: ' + gb(INFO.disk_free);
                $('pDoc').textContent = INFO.docroot;
                if($('bkPath')&&INFO.backup_dir)$('bkPath').textContent=INFO.backup_dir+'/';
                $('pUp').textContent = INFO.upload;
                applyState(INFO.job);
                if (INFO.job.status === 'running' && !looping) startWorkers();
            }
            // --- вкладки ---
            document.querySelectorAll('.tabs button').forEach(b => b.onclick = () => {
                document.querySelectorAll('.tabs button').forEach(x => x.classList.remove('on'));
                b.classList.add('on');
                ['single', 'batch', 'backup'].forEach(t => $('tab-' + t).classList.toggle('hide', t !== b.dataset.tab));
                if (b.dataset.tab === 'backup') bkRefresh();
            });
            $('btnLogout').onclick = async () => {
                await api('logout');
                location.reload();
            };
            // --- одиночная ---
            $('btnSingle').onclick = async () => {
                $('btnSingle').disabled = true;
                $('s_result').innerHTML = '';
                try {
                    const o = opts();
                    o.dry = $('s_dry').checked;
                    const fresh = $('s_fresh').checked;
                    if (o.check_refs && !fresh) {
                        $('s_status').textContent = 'Проверка индекса свежих материалов…';
                        while (true) {
                            const r = await api('index_tick', {});
                            if (r.done) break;
                            $('s_status').textContent = 'Индексация: ' + r.count + ' ссылок…';
                        }
                    }
                    let offset = 0,
                        agg = {
                            replaced: 0,
                            skipped: 0,
                            errors: 0,
                            saved: 0,
                            cache: 0
                        },
                        rows = [],
                        el = null,
                        total = 0,
                        notes = [];
                    while (true) {
                        $('s_status').textContent = `Обработка изображений: ${offset} из ?…`;
                        const r = await api('single', {
                            target: $('s_target').value,
                            offset,
                            allow_fresh: fresh,
                            opts: o
                        });
                        el = r.element;
                        total = r.total;
                        notes = r.notes;
                        rows = rows.concat(r.results);
                        for (const k in agg) agg[k] += r.counters[k] || 0;
                        offset = r.next;
                        $('s_status').textContent = `Обработано ${offset} из ${total}`;
                        if (r.done) break;
                    }
                    let h = `<p><b>ID ${el.id}</b> · ${el.name} · дата ${el.date} · ИБ ${el.iblock} · картинок: ${total}</p>`;
                    if (notes.length) h += '<p class="warn small">' + notes.join('<br>') + '</p>';
                    h += '<table><tr><th>Файл</th><th>Размер</th><th>Было→Стало</th><th>Действие</th></tr>';
                    for (const r of rows) {
                        const act = r.action === 'done' ? '<span class="ok">сжато</span>' : r.action === 'would' ? '<span class="warn">будет сжато</span>' :
                            r.action === 'error' ? '<span class="err">ошибка: ' + r.r + '</span>' : 'пропуск: ' + r.r;
                        h += `<tr><td>${r.p}</td><td>${r.ow||'?'}×${r.oh||'?'} → ${r.nw||'—'}×${r.nh||'—'}</td><td>${r.os?mb(r.os):''} → ${r.ns?mb(r.ns):''}</td><td>${act}</td></tr>`;
                    }
                    h += `</table><p><b>${o.dry?'Потенциальная экономия':'Экономия'}: ${mb(agg.saved)}</b> (+resize_cache ${mb(agg.cache)}), пропущено ${agg.skipped}, ошибок ${agg.errors}</p>`;
                    $('s_result').innerHTML = h;
                    $('s_status').textContent = 'Готово.';
                    refreshLog();
                } catch (e) {
                    $('s_status').innerHTML = '<span class="err">' + e.message + '</span>';
                }
                $('btnSingle').disabled = false;
            };
            // --- массовая ---
            $('btnIblocks').onclick = async () => {
                const list = await api('iblocks');
                $('ibList').innerHTML = list.map(i =>
                    `<label><input type="checkbox" value="${i.ID}" ${i.IBLOCK_TYPE_ID==='news'?'checked':''}> [${i.ID}] ${i.NAME||i.CODE} <span class="mut">(${i.IBLOCK_TYPE_ID}, ${i.count} эл.)</span></label>`).join('');
            };
            $('btnOld5').onclick = () => {
                $('b_from').value = '';
                $('b_to').value = INFO.cutoff.slice(0, 10);
            };
            $('b_dry').onchange = () => {
                $('dryBadge').className = 'badge ' + ($('b_dry').checked ? 'dry' : 'real');
                $('dryBadge').textContent = $('b_dry').checked ? 'СУХОЙ ЗАПУСК' : 'БОЕВОЙ РЕЖИМ';
            };
            $('btnStart').onclick = async () => {
                const ib = [...document.querySelectorAll('#ibList input:checked')].map(x => +x.value);
                if (!ib.length) {
                    alert('Загрузите и отметьте инфоблоки');
                    return;
                }
                const o = opts();
                o.dry = $('b_dry').checked;
                if (!o.dry && !confirm('БОЕВОЙ режим: файлы будут реально изменены' + (o.backup ? ' (с бэкапом).' : ' БЕЗ БЭКАПА!'))) return;
                if (!o.dry && !o.backup && !confirm('Точно БЕЗ бэкапа? Откат будет невозможен!')) return;
                try {
                    const st = await api('start', {
                        iblocks: ib,
                        from: $('b_from').value,
                        to: $('b_to').value || INFO.cutoff,
                        opts: o
                    });
                    logOffset = 0;
                    $('log').textContent = '';
                    applyState(st);
                    startWorkers();
                } catch (e) {
                    alert(e.message);
                }
            };
            $('btnPause').onclick = async () => {
                try {
                    applyState(await api('control', {
                        op: 'pause'
                    }));
                } catch (e) {
                    alert(e.message);
                }
            };
            $('btnResume').onclick = async () => {
                try {
                    applyState(await api('control', {
                        op: 'resume'
                    }));
                    startWorkers();
                } catch (e) {
                    alert(e.message);
                }
            };
            $('btnReset').onclick = async () => {
                if (!confirm('Сбросить задание? (бэкапы и манифест сохранятся)')) return;
                try {
                    applyState(await api('control', {
                        op: 'reset'
                    }));
                } catch (e) {
                    alert(e.message);
                }
            };
            // --- бэкапы ---
            async function bkRefresh() {
                const s = await api('backups');
                $('bkStats').innerHTML = statCard('Файлов в бэкапе', s.count) + statCard('Объём бэкапа', gb(s.bytes)) + statCard('Записей в манифесте', s.manifest);
            }
            $('btnBkRefresh').onclick = bkRefresh;
            $('btnRestore').onclick = async () => {
                if (prompt('Все изменённые файлы будут восстановлены из бэкапа. Введите ВОССТАНОВИТЬ:') !== 'ВОССТАНОВИТЬ') return;
                let cur = 0,
                    rest = 0;
                try {
                    while (true) {
                        const r = await api('restore', {
                            cursor: cur
                        });
                        rest += r.restored;
                        cur = r.next;
                        $('bkStatus').textContent = `Восстановлено ${rest}… (строка ${cur})`;
                        if (r.done) break;
                    }
                    $('bkStatus').textContent = 'Откат завершён. Восстановлено файлов: ' + rest;
                } catch (e) {
                    $('bkStatus').innerHTML = '<span class="err">' + e.message + '</span>';
                }
            };
            $('btnBkDelete').onclick = async () => {
                if (prompt('Бэкапы будут УДАЛЕНЫ, откат станет невозможен. Место освободится. Введите УДАЛИТЬ:') !== 'УДАЛИТЬ') return;
                let del = 0;
                try {
                    while (true) {
                        const r = await api('delete_backups');
                        del += r.deleted;
                        $('bkStatus').textContent = `Удалено ${del} файлов…`;
                        if (r.done) break;
                    }
                    $('bkStatus').textContent = 'Бэкапы удалены, место освобождено.';
                    bkRefresh();
                    refreshInfo();
                } catch (e) {
                    $('bkStatus').innerHTML = '<span class="err">' + e.message + '</span>';
                }
            };
            window.addEventListener('beforeunload', e => {
                if (looping) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
            // --- старт ---
            (async () => {
                await refreshInfo();
                const d = INFO.defaults;
                for (const k of ['max_side', 'jpeg_quality', 'webp_quality', 'min_saving_pct', 'min_file_kb']) $('o_' + k).value = d[k];
                $('o_workers').value = d.workers;
                $('o_date_field').value = d.date_field;
                $('o_backup').checked = d.backup;
                $('o_clean_cache').checked = d.clean_cache;
                $('o_links').checked = d.links;
                $('o_check_refs').checked = d.check_refs;
                $('b_to').value = INFO.cutoff.slice(0, 10);
                $('btnIblocks').click();
                await refreshLog();
                setInterval(() => {
                    if (!looping) refreshInfo().catch(() => {});
                }, 20000);
            })();
        </script>
    <?php endif; ?>
</body>

</html>