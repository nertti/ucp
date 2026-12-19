<?php
// Ядро утилиты: конфиг, БД (только чтение), пути, состояние, блокировки.
define('PROJ_DIR', __DIR__);
define('DATA_DIR', PROJ_DIR . '/data');

function cfg() {
    static $c = null;
    if ($c === null) $c = require PROJ_DIR . '/config.php';
    return $c;
}
function def($k) { $d = cfg()['defaults']; return isset($d[$k]) ? $d[$k] : null; }

function ensureDirs() {
    foreach ([DATA_DIR, DATA_DIR.'/locks'] as $d) {
        if (!is_dir($d)) @mkdir($d, 0755, true);
    }
    if (!is_file(DATA_DIR.'/.htaccess')) {
        @file_put_contents(DATA_DIR.'/.htaccess',
            "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
    }
    if (!is_file(DATA_DIR.'/index.html')) @file_put_contents(DATA_DIR.'/index.html', ' ');
}

function docroot() {
    static $r = null;
    if ($r !== null) return $r;
    $c = cfg();
    if (!empty($c['docroot'])) {
        $r = rtrim($c['docroot'], '/');
        if (!is_dir($r.'/bitrix')) throw new RuntimeException('docroot из config.php неверен');
        return $r;
    }
    $d = PROJ_DIR;
    while (true) {
        if (is_dir($d.'/bitrix/modules')) return $r = $d;
        $p = dirname($d);
        if ($p === $d) break;
        $d = $p;
    }
    throw new RuntimeException('Не найден корень сайта (папка bitrix). Задайте docroot в config.php');
}

function db() {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $c = cfg(); $host='localhost'; $port=3306; $name=''; $user=''; $pass='';
    if (!empty($c['db']['name'])) {
        extract(array_intersect_key($c['db'], array_flip(['host','port','name','user','pass'])), EXTR_OVERWRITE);
    } else {
        $s = docroot().'/bitrix/.settings.php';
        if (is_file($s)) {
            $arr = include $s;
            $conn = isset($arr['connections']['value']['default']) ? $arr['connections']['value']['default']
                  : (isset($arr['connections']['default']) ? $arr['connections']['default'] : null);
            if (!$conn) throw new RuntimeException('Не разобран .settings.php');
            $host = $conn['host']; $name = $conn['database']; $user = $conn['login']; $pass = $conn['password'];
        } else {
            $f = docroot().'/bitrix/php_interface/dbconn.php';
            if (!is_file($f)) throw new RuntimeException('Не найдены настройки БД');
            $t = file_get_contents($f);
            foreach (['DBHost'=>'host','DBName'=>'name','DBLogin'=>'user','DBPassword'=>'pass'] as $var=>$key) {
                if (preg_match('/\$'.$var.'\s*=\s*[\'"]([^\'"]*)[\'"]/', $t, $m)) $$key = $m[1];
            }
        }
        if (strpos($host, ':') !== false) { [$host, $p] = explode(':', $host, 2); if (ctype_digit($p)) $port = (int)$p; }
    }
    $opts = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_TIMEOUT=>5];
    foreach (['utf8mb4','utf8'] as $cs) {
        try {
            $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=$cs", $user, $pass, $opts);
            return $pdo;
        } catch (PDOException $e) { if ($cs === 'utf8') throw $e; }
    }
}
function q($sql, $p = []) { $st = db()->prepare($sql); $st->execute($p); return $st->fetchAll(); }
function q1($sql, $p = []) { $st = db()->prepare($sql); $st->execute($p); return $st->fetch() ?: null; }
function qv($sql, $p = []) { $st = db()->prepare($sql); $st->execute($p); $v = $st->fetchColumn(); return $v === false ? null : $v; }
function inPh($n) { return implode(',', array_fill(0, $n, '?')); }

function uploadDir() {
    static $r = null;
    if ($r !== null) return $r;
    $val = 'upload';
    try {
        $rows = q("SELECT VALUE, SITE_ID FROM b_option WHERE MODULE_ID='main' AND NAME='upload_dir'");
        foreach ($rows as $row) if ($row['SITE_ID'] === null || $row['SITE_ID'] === '') { $val = $row['VALUE']; break; }
        if ($val === 'upload' && $rows) $val = $rows[0]['VALUE'];
    } catch (Exception $e) {}
    $val = trim((string)$val, '/');
    $path = ($val !== '' && $val[0] === '/' || preg_match('~^[A-Za-z]:~', $val)) ? $val : docroot().'/'.$val;
    $real = realpath($path);
    if (!$real || !is_dir($real)) throw new RuntimeException('Не найдена папка загрузки: '.$path);
    return $r = $real;
}

function siteHosts() {
    static $h = null;
    if ($h !== null) return $h;
    $h = [];
    foreach (cfg()['extra_hosts'] as $x) $h[] = strtolower($x);
    if (!empty($_SERVER['HTTP_HOST'])) $h[] = strtolower(preg_replace('~:\d+$~', '', $_SERVER['HTTP_HOST']));
    try { foreach (q("SELECT SERVER_NAME FROM b_site") as $r) if ($r['SERVER_NAME']) $h[] = strtolower($r['SERVER_NAME']); } catch (Exception $e) {}
    try { foreach (q("SELECT DOMAIN FROM b_lang_domain") as $r) if ($r['DOMAIN']) $h[] = strtolower($r['DOMAIN']); } catch (Exception $e) {}
    return $h = array_values(array_unique($h));
}

function allowedRoots() {
    static $r = null;
    if ($r !== null) return $r;
    $r = [uploadDir()];
    $dr = realpath(docroot());
    foreach (cfg()['extra_roots'] as $x) {
        $p = ($x !== '' && $x[0] === '/') ? $x : docroot().'/'.ltrim($x, '/');
        $real = realpath($p);
        if ($real && is_dir($real) && strpos($real.'/', $dr.'/') === 0) $r[] = $real;
    }
    return $r = array_values(array_unique($r));
}
function pathAllowed($real) {
    static $excl = null;
    if ($excl === null) {
        $excl = [realpath(PROJ_DIR), realpath(docroot().'/bitrix'), realpath(uploadDir().'/resize_cache')];
        $excl = array_filter($excl);
    }
    foreach ($excl as $e) if (strpos($real.'/', $e.'/') === 0) return false;
    foreach (allowedRoots() as $root) if (strpos($real.'/', $root.'/') === 0) return true;
    return false;
}
function relDoc($abs) { return substr($abs, strlen(realpath(docroot()))); }

function resolveUrl($url) {
    $url = trim(html_entity_decode((string)$url, ENT_QUOTES, 'UTF-8'));
    if ($url === '' || stripos($url, 'data:') === 0) return null;
    if (strpos($url, '//') === 0) $url = 'http:'.$url;
    if (preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) {
        $p = parse_url($url);
        if (!$p || empty($p['host']) || !in_array(strtolower($p['host']), siteHosts(), true)) return null;
        $path = isset($p['path']) ? $p['path'] : '/';
    } elseif (preg_match('~^[a-z][a-z0-9+.-]*:~i', $url)) {
        return null;
    } else {
        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) return null;
    }
    $path = rawurldecode($path);
    if (strpos($path, '..') !== false) return null;
    if ($path === '' || $path[0] !== '/') $path = '/'.$path;
    $real = realpath(docroot().$path);
    if (!$real || !is_file($real) || !pathAllowed($real)) return null;
    return $real;
}

// ---------- состояние задания ----------
function countersZero() {
    return ['elements'=>0,'replaced'=>0,'skipped'=>0,'errors'=>0,'old'=>0,'new'=>0,'saved'=>0,'backup'=>0,'cache'=>0,'indexed'=>0];
}
function stateDefault() {
    return ['status'=>'idle','phase'=>'','params'=>null,'cursor'=>0,'total'=>0,'pending'=>[],'inflight'=>[],
            'exhausted'=>false,'workers'=>[],'stop'=>false,'counters'=>countersZero(),
            'started_at'=>0,'updated_at'=>0,'error'=>''];
}
function withState(callable $fn) {
    ensureDirs();
    $h = fopen(DATA_DIR.'/state.lock', 'c');
    if (!$h) throw new RuntimeException('Не открыть блокировку состояния');
    flock($h, LOCK_EX);
    $f = DATA_DIR.'/state.json';
    $st = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    if (!is_array($st)) $st = stateDefault();
    try { $res = $fn($st); }
    finally {
        $st['updated_at'] = time();
        file_put_contents($f, json_encode($st, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
        flock($h, LOCK_UN); fclose($h);
    }
    return $res;
}
function publicState($st) {
    $out = $st;
    $out['pending'] = count($st['pending']);
    $out['inflight'] = count($st['inflight']);
    $out['workers'] = count($st['workers']);
    return $out;
}

function appendJsonl($file, array $rows) {
    if (!$rows) return;
    $s = '';
    foreach ($rows as $r) $s .= json_encode($r, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."\n";
    file_put_contents($file, $s, FILE_APPEND | LOCK_EX);
}
function appendLog(array $rows) { appendJsonl(DATA_DIR.'/log.jsonl', $rows); }
function jsonlTail($file, $offset, $max = 300) {
    if (!is_file($file)) return [[], 0];
    $fo = new SplFileObject($file, 'r');
    $fo->seek((int)$offset);
    $rows = []; $n = (int)$offset;
    while (!$fo->eof() && count($rows) < $max) {
        $line = $fo->fgets(); $n++;
        if (trim($line) === '') continue;
        $j = json_decode($line, true);
        if ($j) $rows[] = $j;
    }
    return [$rows, $n];
}
function manifestAppend(array $r) { appendJsonl(DATA_DIR.'/manifest.jsonl', [$r]); }

function perFileLock($abs, callable $fn) {
    ensureDirs();
    $h = fopen(DATA_DIR.'/locks/'.sha1($abs).'.lock', 'c');
    if (!$h) return $fn();
    flock($h, LOCK_EX);
    try { return $fn(); } finally { flock($h, LOCK_UN); fclose($h); }
}

function diskFree() { $v = @disk_free_space(uploadDir()); return $v === false ? null : $v; }
function memBytes($s) {
    $s = trim((string)$s);
    if ($s === '-1' || $s === '') return -1;
    $u = strtolower(substr($s, -1)); $n = (float)$s;
    if ($u === 'g') $n *= 1073741824; elseif ($u === 'm') $n *= 1048576; elseif ($u === 'k') $n *= 1024;
    return (int)$n;
}
function dirStats($dir) {
    $c = 0; $b = 0;
    if (!is_dir($dir)) return [0, 0];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) if ($f->isFile()) { $c++; $b += $f->getSize(); }
    return [$c, $b];
}
function rrmdirLimited($dir, &$limit, &$bytes) {
    if (!is_dir($dir)) return true;
    $complete = true;
    foreach (scandir($dir) as $f) {
        if ($f === '.' || $f === '..') continue;
        if ($limit <= 0) { $complete = false; break; }
        $p = $dir.'/'.$f;
        if (is_dir($p)) {
            if (rrmdirLimited($p, $limit, $bytes)) @rmdir($p); else $complete = false;
        } else {
            $sz = (int)@filesize($p);
            if (@unlink($p)) { $limit--; $bytes += $sz; } else $complete = false;
        }
    }
    return $complete;
}