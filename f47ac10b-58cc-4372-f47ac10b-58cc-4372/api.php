<?php
// AJAX-роутер. Авторизация по ключу из config.php + сессия + CSRF.
require_once __DIR__ . '/optimizer.php';

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
session_name('nwopt_sess');
session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');

function out($ok, $data = null, $error = '') {
    echo json_encode(['ok'=>$ok, 'data'=>$data, 'error'=>$error], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    exit;
}
try {
    $c = cfg();
    if (empty($c['enabled'])) out(false, null, 'Утилита отключена (enabled=false в config.php)');
    if ($c['ip_allow'] && !in_array($_SERVER['REMOTE_ADDR'], $c['ip_allow'], true)) out(false, null, 'Доступ с вашего IP запрещён');

    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $action = isset($in['action']) ? $in['action'] : '';

    if ($action === 'login') {
        if (strpos($c['access_key'], 'CHANGE_ME') === 0) out(false, null, 'Сначала смените access_key в config.php');
        $key = isset($in['key']) ? (string)$in['key'] : '';
        if (!hash_equals($c['access_key'], $key)) { sleep(1); out(false, null, 'Неверный ключ'); }
        session_regenerate_id(true);
        $_SESSION['auth'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        out(true, ['csrf'=>$_SESSION['csrf']]);
    }
    if (empty($_SESSION['auth'])) out(false, null, 'Требуется авторизация');
    $hdr = isset($_SERVER['HTTP_X_CSRF']) ? $_SERVER['HTTP_X_CSRF'] : '';
    if (!hash_equals($_SESSION['csrf'], $hdr)) out(false, null, 'CSRF: обновите страницу');

    switch ($action) {
        case 'logout': $_SESSION = []; session_destroy(); out(true);

        case 'info':
            ensureDirs();
            $gd = ['jpeg'=>function_exists('imagecreatefromjpeg'), 'png'=>function_exists('imagecreatefrompng'),
                   'gif'=>function_exists('imagecreatefromgif'), 'webp'=>function_exists('imagecreatefromwebp')];
            $st = withState(function(&$s) { return publicState($s); });
            out(true, [
                'csrf'=>$_SESSION['csrf'], 'defaults'=>$c['defaults'], 'cutoff'=>cutoffDate($c['defaults']['years']),
                'docroot'=>docroot(), 'upload'=>uploadDir(), 'roots'=>allowedRoots(), 'hosts'=>siteHosts(),
                'php'=>PHP_VERSION, 'gd'=>$gd, 'mem'=>ini_get('memory_limit'), 'tlimit'=>ini_get('max_execution_time'),
                'disk_free'=>diskFree(), 'disk_total'=>@disk_total_space(uploadDir()),
                'upload_writable'=>is_writable(uploadDir()), 'job'=>$st, 'index'=>indexInfo(),
                'backup_dir' => backupRoot(),
                'db_name'   => qv("SELECT DATABASE()"),
'date_expr' => dateExpr($c['defaults']['date_field']),
'has_daf'   => isset(iblockElementColumns()['DATE_ACTIVE_FROM']),
            ]);
            

        case 'iblocks': out(true, iblockList());

        case 'index_tick':
            $b = isset($in['boundary']) ? normDate($in['boundary'], true) : cutoffDate(def('years'));
            $field = isset($in['field']) ? $in['field'] : def('date_field');
            indexInit($b, $field);
            out(true, indexTick(12));

        case 'index_status': out(true, indexInfo());

        case 'single':
            $opts = optsSanitize(isset($in['opts']) ? $in['opts'] : []);
            out(true, singleRun(isset($in['target']) ? $in['target'] : '',
                isset($in['offset']) ? (int)$in['offset'] : 0, !empty($in['allow_fresh']), $opts));

        case 'start':
            $opts = optsSanitize(isset($in['opts']) ? $in['opts'] : []);
            jobStart(isset($in['iblocks']) ? $in['iblocks'] : [], isset($in['from']) ? $in['from'] : '',
                     isset($in['to']) ? $in['to'] : '', $opts);
            out(true, withState(function(&$s) { return publicState($s); }));

        case 'tick':
            $wid = preg_replace('~[^a-z0-9_]~i', '', isset($in['wid']) ? $in['wid'] : 'w1');
            out(true, jobTick($wid));

        case 'control': out(true, jobControl(isset($in['op']) ? $in['op'] : ''));

        case 'log':
            list($rows, $next) = jsonlTail(DATA_DIR.'/log.jsonl', isset($in['offset']) ? (int)$in['offset'] : 0, 300);
            out(true, ['rows'=>$rows, 'next'=>$next]);

        case 'backups': out(true, backupsStats());

        case 'restore':
            $st = withState(function(&$s) { return $s; });
            if ($st['status'] === 'running' && $st['workers']) out(false, null, 'Сначала остановите задание');
            out(true, restoreTick(isset($in['cursor']) ? (int)$in['cursor'] : 0));

        case 'delete_backups':
            $st = withState(function(&$s) { return $s; });
            if ($st['status'] === 'running' && $st['workers']) out(false, null, 'Сначала остановите задание');
            out(true, deleteBackupsTick());

        default: out(false, null, 'Неизвестное действие');
    }
} catch (Throwable $e) {
    out(false, null, $e->getMessage());
}