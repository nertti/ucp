<?php
// Сбор картинок новости, индекс свежих материалов, обработка изображений, задание.
require_once __DIR__ . '/core.php';

function iblockElementColumns() {
    static $cols = null;
    if ($cols !== null) return $cols;
    $cols = [];
    foreach (q("SHOW COLUMNS FROM b_iblock_element") as $r) $cols[strtoupper($r['Field'])] = $r['Field'];
    return $cols;
}
function dateExpr($field) {
    $have = iblockElementColumns();
    if ($field === 'DATE_CREATE')     $pref = ['DATE_CREATE', 'TIMESTAMP_X'];
    elseif ($field === 'TIMESTAMP_X') $pref = ['TIMESTAMP_X'];
    else                              $pref = ['DATE_ACTIVE_FROM', 'DATE_CREATE', 'TIMESTAMP_X'];
    $use = [];
    foreach ($pref as $c) if (isset($have[$c])) $use[] = $have[$c];
    if (!$use) throw new RuntimeException('В b_iblock_element нет колонок дат. Похоже, утилита подключена не к той БД — сверьте имя БД в шапке.');
    return count($use) === 1 ? '`'.$use[0].'`' : 'COALESCE(`'.implode('`,`', $use).'`)';
}
function elemDate(array $row, $field) {
    if ($field === 'DATE_CREATE')     $order = ['DATE_CREATE', 'TIMESTAMP_X'];
    elseif ($field === 'TIMESTAMP_X') $order = ['TIMESTAMP_X'];
    else                              $order = ['DATE_ACTIVE_FROM', 'DATE_CREATE', 'TIMESTAMP_X'];
    foreach ($order as $c) if (!empty($row[$c])) return $row[$c];
    return '';
}

function normDate($v, $end = false) {
    $v = trim((string)$v);
    if ($v === '') return $end ? '9999-12-31 23:59:59' : '1000-01-01 00:00:00';
    if (preg_match('~^\d{4}-\d{2}-\d{2}$~', $v)) $v .= $end ? ' 23:59:59' : ' 00:00:00';
    $d = DateTime::createFromFormat('Y-m-d H:i:s', $v);
    if (!$d) throw new RuntimeException('Неверная дата: '.$v);
    return $d->format('Y-m-d H:i:s');
}
function cutoffDate($years) {
    $years = max(1, min(30, (int)$years));
    return (new DateTime())->modify("-$years years")->format('Y-m-d H:i:s');
}


function optsSanitize($o) {
    $o = is_array($o) ? $o : [];
    $g = function($k, $min, $max, $def) use ($o) {
        $v = isset($o[$k]) ? (int)$o[$k] : $def;
        return max($min, min($max, $v));
    };
    $b = function($k) use ($o) { return !empty($o[$k]); };
    return [
        'max_side'=>$g('max_side',16,4000,def('max_side')),
        'jpeg_quality'=>$g('jpeg_quality',30,95,def('jpeg_quality')),
        'webp_quality'=>$g('webp_quality',30,95,def('webp_quality')),
        'min_saving_pct'=>$g('min_saving_pct',0,50,def('min_saving_pct')),
        'min_file_kb'=>$g('min_file_kb',0,1024,def('min_file_kb')),
        'workers'=>$g('workers',1,4,def('workers')),
        'tick_seconds'=>$g('tick_seconds',3,25,def('tick_seconds')),
        'claim'=>$g('claim',1,20,def('claim')),
        'backup'=>$b('backup'), 'clean_cache'=>$b('clean_cache'), 'links'=>$b('links'),
        'check_refs'=>$b('check_refs'), 'dry'=>$b('dry'),
        'date_field'=>in_array(isset($o['date_field'])?$o['date_field']:'', ['ACTIVE_DATE','DATE_ACTIVE_FROM','TIMESTAMP_X','DATE_CREATE'], true)
            ? $o['date_field'] : def('date_field'),
    ];
}

function iblockList() {
    $rows = q("SELECT ID, IBLOCK_TYPE_ID, CODE, NAME FROM b_iblock ORDER BY IBLOCK_TYPE_ID, NAME");
    $cnt = [];
    foreach (q("SELECT IBLOCK_ID, COUNT(*) c FROM b_iblock_element GROUP BY IBLOCK_ID") as $r)
        $cnt[(int)$r['IBLOCK_ID']] = (int)$r['c'];
    foreach ($rows as &$r) { $r['ID'] = (int)$r['ID']; $r['count'] = isset($cnt[$r['ID']]) ? $cnt[$r['ID']] : 0; }
    return $rows;
}
function iblockMeta($ib) {
    static $m = [];
    $ib = (int)$ib;
    if (isset($m[$ib])) return $m[$ib];
    $ver = (int)qv("SELECT VERSION FROM b_iblock WHERE ID=?", [$ib]);
    $props = q("SELECT ID, MULTIPLE FROM b_iblock_property WHERE IBLOCK_ID=? AND PROPERTY_TYPE='F'", [$ib]);
    return $m[$ib] = ['ver'=>$ver ?: 1, 'props'=>$props];
}

// Все картинки одного элемента: поля, свойства (v1/v2), инлайн в текстах.
function gatherFiles(array $row, $withLinks, &$notes = []) {
    $files = [];
    $add = function($abs, $fid) use (&$files) {
        if ($abs && pathAllowed($abs)) $files[$abs] = ['p'=>$abs, 'fid'=>$fid];
    };
    $fids = [];
    foreach (['PREVIEW_PICTURE','DETAIL_PICTURE'] as $f)
        if (!empty($row[$f]) && (int)$row[$f] > 0) $fids[] = (int)$row[$f];

    $ib = (int)$row['IBLOCK_ID']; $eid = (int)$row['ID'];
    $meta = iblockMeta($ib);
    $single = []; $multi = [];
    foreach ($meta['props'] as $p) {
        if ($p['MULTIPLE'] === 'Y') $multi[] = (int)$p['ID']; else $single[] = (int)$p['ID'];
    }
    try {
        if ($meta['ver'] == 1) {
            $all = array_merge($single, $multi);
            if ($all) foreach (q("SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID=? AND IBLOCK_PROPERTY_ID IN (".inPh(count($all)).")",
                    array_merge([$eid], $all)) as $r) if ((int)$r['VALUE'] > 0) $fids[] = (int)$r['VALUE'];
        } else {
            if ($single) {
                $cols = implode(',', array_map(function($id){ return 'PROPERTY_'.$id; }, $single));
                $r = q1("SELECT $cols FROM b_iblock_element_prop_s$ib WHERE IBLOCK_ELEMENT_ID=?", [$eid]);
                if ($r) foreach ($r as $v) if ((int)$v > 0) $fids[] = (int)$v;
            }
            if ($multi) foreach (q("SELECT VALUE FROM b_iblock_element_prop_m$ib WHERE IBLOCK_ELEMENT_ID=? AND IBLOCK_PROPERTY_ID IN (".inPh(count($multi)).")",
                    array_merge([$eid], $multi)) as $r) if ((int)$r['VALUE'] > 0) $fids[] = (int)$r['VALUE'];
        }
    } catch (Exception $e) { $notes[] = 'Свойства ИБ '.$ib.': '.$e->getMessage(); }

    $fids = array_values(array_unique($fids));
    if ($fids) {
        foreach (q("SELECT ID, SUBDIR, FILE_NAME, HANDLER_ID FROM b_file WHERE ID IN (".inPh(count($fids)).")", $fids) as $f) {
            if (!empty($f['HANDLER_ID'])) { $notes[] = 'Облачный файл #'.$f['ID'].' пропущен'; continue; }
            $abs = realpath(uploadDir().'/'.$f['SUBDIR'].'/'.$f['FILE_NAME']);
            if ($abs) $add($abs, (int)$f['ID']);
            else $notes[] = 'Файл #'.$f['ID'].' не найден на диске';
        }
    }
    foreach (['DETAIL_TEXT','PREVIEW_TEXT'] as $tf) {
        if (empty($row[$tf])) continue;
        foreach (extractInline($row[$tf], $withLinks) as $u) {
            $abs = resolveUrl($u);
            if ($abs) $add($abs, null);
        }
    }
    return array_values($files);
}
function extractInline($html, $withLinks) {
    $urls = [];
    $pat = "~<(img|a)\\b[^>]*?\\b(?:src|data-src|href)\\s*=\\s*(?:\"([^\"]*)\"|'([^']*)'|([^\\s\"'>]+))~is";
    if (preg_match_all($pat, (string)$html, $m, PREG_SET_ORDER)) {
        foreach ($m as $x) {
            $tag = strtolower($x[1]);
            $u = $x[2] !== '' ? $x[2] : ($x[3] !== '' ? $x[3] : $x[4]);
            if ($u === '') continue;
            if ($tag === 'a') {
                if (!$withLinks) continue;
                if (!preg_match('~\.(jpe?g|png|gif|webp|bmp)(\?|$)~i', $u)) continue;
            }
            $urls[$u] = true;
        }
    }
    return array_keys($urls);
}

// ---------- индекс изображений свежих материалов (защита общих файлов) ----------
function withIndex(callable $fn) {
    ensureDirs();
    $h = fopen(DATA_DIR.'/index.lock', 'c');
    flock($h, LOCK_EX);
    $f = DATA_DIR.'/fresh_index.json';
    $ix = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    if (!is_array($ix)) $ix = ['boundary'=>'','done'=>false,'cursor'=>0,'paths'=>[],'fids'=>[],'field'=>''];
    try { $res = $fn($ix); }
    finally {
        file_put_contents($f, json_encode($ix, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
        flock($h, LOCK_UN); fclose($h);
    }
    return $res;
}
function indexInit($boundary, $field) {
    return withIndex(function(&$ix) use ($boundary, $field) {
        if ($ix['boundary'] !== $boundary || $ix['field'] !== $field) {
            $ix = ['boundary'=>$boundary,'done'=>false,'cursor'=>0,'paths'=>[],'fids'=>[],'field'=>$field];
        }
        return $ix['done'];
    });
}
function indexInfo() {
    return withIndex(function(&$ix) {
        return ['boundary'=>$ix['boundary'],'done'=>$ix['done'],'cursor'=>$ix['cursor'],
                'count'=>count($ix['paths']) + count($ix['fids']), 'field'=>$ix['field']];
    });
}
function indexTick($budgetSec) {
    $t0 = microtime(true); $added = 0;
    while (microtime(true) - $t0 < $budgetSec) {
        $st = withIndex(function(&$ix) { return ['done'=>$ix['done'],'cursor'=>$ix['cursor'],'boundary'=>$ix['boundary'],'field'=>$ix['field']]; });
        if ($st['done'] || $st['boundary'] === '') break;
        $expr = dateExpr($st['field']);
        $rows = q("SELECT ID, IBLOCK_ID, PREVIEW_PICTURE, DETAIL_PICTURE, PREVIEW_TEXT, DETAIL_TEXT
                   FROM b_iblock_element WHERE ID > ? AND $expr > ? ORDER BY ID ASC LIMIT 200",
                  [$st['cursor'], $st['boundary']]);
        $paths = []; $fids = [];
        foreach ($rows as $row) {
            $notes = [];
            foreach (gatherFiles($row, true, $notes) as $f) {
                $paths[$f['p']] = 1;
                if ($f['fid']) $fids[(string)$f['fid']] = 1;
            }
        }
        $last = $rows ? (int)$rows[count($rows)-1]['ID'] : $st['cursor'];
        $short = count($rows) < 200;
        withIndex(function(&$ix) use ($paths, $fids, $last, $short, &$added) {
            foreach ($paths as $p=>$v) if (!isset($ix['paths'][$p])) { $ix['paths'][$p] = 1; $added++; }
            foreach ($fids as $k=>$v) if (!isset($ix['fids'][$k])) { $ix['fids'][$k] = 1; $added++; }
            $ix['cursor'] = $last;
            if ($short) $ix['done'] = true;
        });
        if ($short) break;
    }
    $info = indexInfo();
    return ['done'=>$info['done'], 'count'=>$info['count'], 'added'=>$added];
}
function loadIndex() {
    static $ix = null;
    if ($ix === null) {
        $f = DATA_DIR.'/fresh_index.json';
        $ix = is_file($f) ? json_decode((string)file_get_contents($f), true) : [];
        if (!is_array($ix)) $ix = [];
    }
    return $ix;
}
function refFresh(array $f, $ix) {
    if ($f['fid'] && isset($ix['fids'][(string)$f['fid']])) return true;
    return isset($ix['paths'][$f['p']]);
}

// ---------- обработка одного файла ----------
function isAnimated($abs, $type) {
    $h = @fopen($abs, 'rb'); if (!$h) return false;
    $head = (string)fread($h, 8192);
    if ($type == IMAGETYPE_GIF) {
        $n = substr_count($head, "\x00\x21\xF9\x04");
        while (($chunk = fread($h, 65536)) !== false && $chunk !== '') $n += substr_count($chunk, "\x00\x21\xF9\x04");
        fclose($h); return $n > 1;
    }
    fclose($h);
    if ($type == IMAGETYPE_PNG) return strpos($head, 'acTL') !== false;
    if (defined('IMAGETYPE_WEBP') && $type == IMAGETYPE_WEBP) return strpos($head, 'ANIM') !== false;
    return false;
}
function loadGd($abs, $type) {
    switch ($type) {
        case IMAGETYPE_JPEG: return @imagecreatefromjpeg($abs);
        case IMAGETYPE_PNG:  return @imagecreatefrompng($abs);
        case IMAGETYPE_GIF:  return @imagecreatefromgif($abs);
        case IMAGETYPE_WEBP: return function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($abs) : false;
        case IMAGETYPE_BMP:  return function_exists('imagecreatefrombmp') ? @imagecreatefrombmp($abs) : false;
    }
    return false;
}
function applyExif($im, $abs) {
    if (!function_exists('exif_read_data')) return $im;
    $ex = @exif_read_data($abs);
    $o = isset($ex['Orientation']) ? (int)$ex['Orientation'] : 1;
    switch ($o) {
        case 2: imageflip($im, IMG_FLIP_HORIZONTAL); break;
        case 3: $r = imagerotate($im, 180, 0); if ($r) { imagedestroy($im); $im = $r; } break;
        case 4: imageflip($im, IMG_FLIP_VERTICAL); break;
        case 5: $r = imagerotate($im, -90, 0); if ($r) { imagedestroy($im); $im = $r; imageflip($im, IMG_FLIP_HORIZONTAL); } break;
        case 6: $r = imagerotate($im, -90, 0); if ($r) { imagedestroy($im); $im = $r; } break;
        case 7: $r = imagerotate($im, 90, 0); if ($r) { imagedestroy($im); $im = $r; imageflip($im, IMG_FLIP_HORIZONTAL); } break;
        case 8: $r = imagerotate($im, 90, 0); if ($r) { imagedestroy($im); $im = $r; } break;
    }
    return $im;
}
function resample($im, $tw, $th, $type) {
    $dst = imagecreatetruecolor($tw, $th);
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF || $type == IMAGETYPE_WEBP) {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $tr = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $tr);
        if ($type == IMAGETYPE_GIF) imagecolortransparent($dst, $tr);
    }
    imagecopyresampled($dst, $im, 0, 0, 0, 0, $tw, $th, imagesx($im), imagesy($im));
    return $dst;
}
function encodeGd($im, $type, $opts) {
    ob_start(); $ok = false;
    switch ($type) {
        case IMAGETYPE_JPEG: $ok = imagejpeg($im, null, $opts['jpeg_quality']); break;
        case IMAGETYPE_PNG:  $ok = imagepng($im, null, 9); break;
        case IMAGETYPE_GIF:  $ok = imagegif($im); break;
        case IMAGETYPE_WEBP: $ok = function_exists('imagewebp') ? imagewebp($im, null, $opts['webp_quality']) : false; break;
        case IMAGETYPE_BMP:  $ok = function_exists('imagebmp') ? imagebmp($im) : false; break;
    }
    $b = ob_get_clean();
    return ($ok && $b !== false && $b !== '') ? $b : '';
}
//function backupPathFor($abs) { return DATA_DIR.'/backup'.relDoc($abs); }



function backupRoot() { return PROJ_DIR . '/backup'; }

function ensureBackupDir($dir) {
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $root = backupRoot();
    // защита только на корне backup; внутрь upload/ ничего лишнего не кладём,
    // чтобы при перетаскивании в WinSCP в корень сайта не попал чужой .htaccess
    if (!is_file($root.'/.htaccess'))
        @file_put_contents($root.'/.htaccess', "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
    if (!is_file($root.'/index.html')) @file_put_contents($root.'/index.html', ' ');
}

// Путь бэкапа = backup + путь от корня сайта: /upload/iblock/... -> backup/upload/iblock/...
function backupPathFor($abs) { return backupRoot() . relDoc($abs); }



function atomicWrite($abs, $bytes) {
    $dir = dirname($abs);
    if (!is_writable($dir)) return false;
    $tmp = @tempnam($dir, 'nwopt_');
    if (!$tmp) return false;
    if (file_put_contents($tmp, $bytes) === false) { @unlink($tmp); return false; }
    $perms = @fileperms($abs) & 0777; if (!$perms) $perms = 0644;
    @chmod($tmp, $perms);
    if (!@rename($tmp, $abs)) { @unlink($tmp); return false; }
    return true;
}
/* function cleanResizeCache($abs, $dry) {
    $up = uploadDir();
    if (strpos($abs.'/', $up.'/') !== 0) return 0;
    $rel = substr($abs, strlen($up) + 1);
    if (strpos($rel, 'resize_cache/') === 0) return 0;
    $base = $up.'/resize_cache/'.dirname($rel);
    if (!is_dir($base)) return 0;
    $freed = 0; $name = basename($abs);
    foreach (scandir($base) as $d) {
        if ($d === '.' || $d === '..' || !preg_match('~^\d+_\d+_\d+~', $d)) continue;
        $f = $base.'/'.$d.'/'.$name;
        if (is_file($f)) { $sz = (int)@filesize($f); if ($dry || @unlink($f)) $freed += $sz; }
    }
    return $freed;
} */



function cleanResizeCache($abs, $dry, $backup = true) {
    $res = ['freed'=>0, 'backup'=>0];
    $up = uploadDir();
    if (strpos($abs.'/', $up.'/') !== 0) return $res;
    $rel = substr($abs, strlen($up) + 1);
    if (strpos($rel, 'resize_cache/') === 0) return $res;
    $base = $up.'/resize_cache/'.dirname($rel);
    if (!is_dir($base)) return $res;
    $name = basename($abs);
    foreach (scandir($base) as $d) {
        if ($d === '.' || $d === '..' || !preg_match('~^\d+_\d+_\d+~', $d)) continue;
        $cf = $base.'/'.$d.'/'.$name;
        if (!is_file($cf)) continue;
        $sz = (int)@filesize($cf);
        if ($dry) { $res['freed'] += $sz; continue; }
        $free = diskFree();
        if ($free !== null && $free < ((int)def('disk_reserve_mb') * 1048576 + $sz)) break;
        if ($backup) {
            $bp = backupPathFor($cf);
            if (!is_file($bp)) { // уже сохранённый бэкап не перезатираем
                ensureBackupDir(dirname($bp));
                if (!@copy($cf, $bp) || (int)@filesize($bp) !== $sz) { @unlink($bp); continue; }
                @chmod($bp, (@fileperms($cf) & 0777) ?: 0644);
                $res['backup'] += $sz;
            }
            manifestAppend(['t'=>time(), 'p'=>$cf, 'b'=>$bp, 'os'=>$sz, 'ns'=>0, 'kind'=>'cache']);
        }
        if (@unlink($cf)) $res['freed'] += $sz;
    }
    return $res;
}



/* function processFile(array $f, array $opts, $dry, $useIndex) {
    return perFileLock($f['p'], function() use ($f, $opts, $dry, $useIndex) {
        $abs = $f['p'];
        $r = ['p'=>$abs, 'fid'=>$f['fid'], 'action'=>'skip', 'reason'=>'', 'os'=>0, 'ns'=>0,
              'ow'=>0, 'oh'=>0, 'nw'=>0, 'nh'=>0, 'saved'=>0, 'backup'=>0, 'cache'=>0];
        clearstatcache(true, $abs);
        if (!is_file($abs)) { $r['reason'] = 'missing'; return $r; }
        $os = (int)filesize($abs); $r['os'] = $os;
        if ($os < $opts['min_file_kb'] * 1024) { $r['reason'] = 'tiny'; return $r; }
        if ($useIndex && refFresh($f, loadIndex())) { $r['reason'] = 'used_fresh'; return $r; }
        $info = @getimagesize($abs);
        if (!$info) { $r['reason'] = 'not_image'; return $r; }
        list($w, $h, $type) = $info; $r['ow'] = $w; $r['oh'] = $h;
        $types = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];
        if (defined('IMAGETYPE_WEBP') && function_exists('imagecreatefromwebp')) $types[] = IMAGETYPE_WEBP;
        if (defined('IMAGETYPE_BMP') && function_exists('imagecreatefrombmp')) $types[] = IMAGETYPE_BMP;
        if (!in_array($type, $types, true)) { $r['reason'] = 'unsupported'; return $r; }
        if ($w * $h > def('max_mp') * 1000000) { $r['reason'] = 'too_many_pixels'; return $r; }
        if (def('skip_animated') && isAnimated($abs, $type)) { $r['reason'] = 'animated'; return $r; }
        $maxSide = max($w, $h);
        if ($maxSide <= $opts['max_side'] && $os <= 51200) { $r['reason'] = 'already_ok'; return $r; }

        $need = $w * $h * 5 + memory_get_usage(true) + 8 * 1048576;
        $limit = memBytes(ini_get('memory_limit'));
        $cap = (int)def('mem_cap_mb') * 1048576;
        if ($limit !== -1 && $need > $limit && $cap > $limit) { @ini_set('memory_limit', def('mem_cap_mb').'M'); $limit = $cap; }
        if ($limit !== -1 && $need > $limit) { $r['reason'] = 'memory'; return $r; }

        $im = loadGd($abs, $type);
        if (!$im) { $r['reason'] = 'decode_error'; return $r; }
        if ($type == IMAGETYPE_JPEG) $im = applyExif($im, $abs);
        $w = imagesx($im); $h = imagesy($im);
        $scale = min(1, $opts['max_side'] / max(1, max($w, $h)));
        $tw = max(1, (int)round($w * $scale)); $th = max(1, (int)round($h * $scale));
        if ($scale < 1) { $dst = resample($im, $tw, $th, $type); imagedestroy($im); }
        else { $dst = $im; $tw = $w; $th = $h; }
        $bytes = encodeGd($dst, $type, $opts);
        imagedestroy($dst);
        if ($bytes === '') { $r['reason'] = 'encode_error'; return $r; }
        $ns = strlen($bytes); $r['ns'] = $ns; $r['nw'] = $tw; $r['nh'] = $th;
        if ($ns >= $os) { $r['reason'] = 'no_gain'; return $r; }
        if ($scale >= 1 && ($os - $ns) / $os * 100 < $opts['min_saving_pct']) { $r['reason'] = 'min_saving'; return $r; }
        $r['saved'] = $os - $ns;
        if ($dry) { $r['action'] = 'would'; return $r; }

        $free = diskFree();
        if ($free !== null && $free < ((int)def('disk_reserve_mb') * 1048576 + $os * 2)) {
            $r['action'] = 'error'; $r['reason'] = 'low_disk'; return $r;
        }
        $bp = '';
        if ($opts['backup']) {
            $bp = backupPathFor($abs);
            if (!is_dir(dirname($bp))) @mkdir(dirname($bp), 0755, true);
            if (!@copy($abs, $bp) || (int)@filesize($bp) !== $os) {
                @unlink($bp); $r['action'] = 'error'; $r['reason'] = 'backup_failed'; return $r;
            }
            @chmod($bp, (@fileperms($abs) & 0777) ?: 0644);
            $r['backup'] = $os;
        }
        if (!atomicWrite($abs, $bytes)) { $r['action'] = 'error'; $r['reason'] = 'write_failed'; return $r; }
        $r['action'] = 'done';
        if ($opts['clean_cache']) $r['cache'] = cleanResizeCache($abs, false);
        manifestAppend(['t'=>time(), 'p'=>$abs, 'b'=>$bp, 'os'=>$os, 'ns'=>$ns]);
        return $r;
    });
} */




function processFile(array $f, array $opts, $dry, $useIndex) {
    return perFileLock($f['p'], function() use ($f, $opts, $dry, $useIndex) {
        $r = processFileInner($f, $opts, $dry, $useIndex);
        // кэш чистим и для пропущенных оригиналов старых новостей, но не для общих/ошибочных
        $noCache = ['used_fresh','missing','not_image','low_disk','backup_failed','write_failed'];
        if ($opts['clean_cache'] && $r['action'] !== 'error' && !in_array($r['reason'], $noCache, true)) {
            $cc = cleanResizeCache($f['p'], $dry, $opts['backup']);
            $r['cache'] = $cc['freed'];
            $r['backup'] += $cc['backup'];
        }
        return $r;
    });
}

function processFileInner(array $f, array $opts, $dry, $useIndex) {
    $abs = $f['p'];
    $r = ['p'=>$abs, 'fid'=>$f['fid'], 'action'=>'skip', 'reason'=>'', 'os'=>0, 'ns'=>0,
          'ow'=>0, 'oh'=>0, 'nw'=>0, 'nh'=>0, 'saved'=>0, 'backup'=>0, 'cache'=>0];
    clearstatcache(true, $abs);
    if (!is_file($abs)) { $r['reason'] = 'missing'; return $r; }
    $os = (int)filesize($abs); $r['os'] = $os;
    if ($os < $opts['min_file_kb'] * 1024) { $r['reason'] = 'tiny'; return $r; }
    if ($useIndex && refFresh($f, loadIndex())) { $r['reason'] = 'used_fresh'; return $r; }
    $info = @getimagesize($abs);
    if (!$info) { $r['reason'] = 'not_image'; return $r; }
    list($w, $h, $type) = $info; $r['ow'] = $w; $r['oh'] = $h;
    $types = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];
    if (defined('IMAGETYPE_WEBP') && function_exists('imagecreatefromwebp')) $types[] = IMAGETYPE_WEBP;
    if (defined('IMAGETYPE_BMP') && function_exists('imagecreatefrombmp')) $types[] = IMAGETYPE_BMP;
    if (!in_array($type, $types, true)) { $r['reason'] = 'unsupported'; return $r; }
    if ($w * $h > def('max_mp') * 1000000) { $r['reason'] = 'too_many_pixels'; return $r; }
    if (def('skip_animated') && isAnimated($abs, $type)) { $r['reason'] = 'animated'; return $r; }
    if (max($w, $h) <= $opts['max_side'] && $os <= 51200) { $r['reason'] = 'already_ok'; return $r; }

    $need = $w * $h * 5 + memory_get_usage(true) + 8 * 1048576;
    $limit = memBytes(ini_get('memory_limit'));
    $cap = (int)def('mem_cap_mb') * 1048576;
    if ($limit !== -1 && $need > $limit && $cap > $limit) { @ini_set('memory_limit', def('mem_cap_mb').'M'); $limit = $cap; }
    if ($limit !== -1 && $need > $limit) { $r['reason'] = 'memory'; return $r; }

    $im = loadGd($abs, $type);
    if (!$im) { $r['reason'] = 'decode_error'; return $r; }
    if ($type == IMAGETYPE_JPEG) $im = applyExif($im, $abs);
    $w = imagesx($im); $h = imagesy($im);
    $scale = min(1, $opts['max_side'] / max(1, max($w, $h)));
    $tw = max(1, (int)round($w * $scale)); $th = max(1, (int)round($h * $scale));
    if ($scale < 1) { $dst = resample($im, $tw, $th, $type); imagedestroy($im); }
    else { $dst = $im; $tw = $w; $th = $h; }
    $bytes = encodeGd($dst, $type, $opts);
    imagedestroy($dst);
    if ($bytes === '') { $r['reason'] = 'encode_error'; return $r; }
    $ns = strlen($bytes); $r['ns'] = $ns; $r['nw'] = $tw; $r['nh'] = $th;
    if ($ns >= $os) { $r['reason'] = 'no_gain'; return $r; }
    if ($scale >= 1 && ($os - $ns) / $os * 100 < $opts['min_saving_pct']) { $r['reason'] = 'min_saving'; return $r; }
    $r['saved'] = $os - $ns;
    if ($dry) { $r['action'] = 'would'; return $r; }

    $free = diskFree();
    if ($free !== null && $free < ((int)def('disk_reserve_mb') * 1048576 + $os * 2)) {
        $r['action'] = 'error'; $r['reason'] = 'low_disk'; return $r;
    }
    $bp = '';
    if ($opts['backup']) {
        $bp = backupPathFor($abs);
        if (!is_file($bp)) { // повторный прогон не перезатирает сохранённый оригинал
            ensureBackupDir(dirname($bp));
            if (!@copy($abs, $bp) || (int)@filesize($bp) !== $os) {
                @unlink($bp); $r['action'] = 'error'; $r['reason'] = 'backup_failed'; return $r;
            }
            @chmod($bp, (@fileperms($abs) & 0777) ?: 0644);
            $r['backup'] = $os;
        }
    }
    if (!atomicWrite($abs, $bytes)) { $r['action'] = 'error'; $r['reason'] = 'write_failed'; return $r; }
    $r['action'] = 'done';
    manifestAppend(['t'=>time(), 'p'=>$abs, 'b'=>$bp, 'os'=>$os, 'ns'=>$ns, 'kind'=>'file']);
    return $r;
}



function resultLogRow($eid, array $r) {
    return ['ts'=>time(), 'eid'=>$eid, 'p'=>relDoc($r['p']), 'a'=>$r['action'], 'r'=>$r['reason'],
            'os'=>$r['os'], 'ns'=>$r['ns'], 'saved'=>$r['saved']];
}
/* function applyResult(array &$c, array $r) {
    if ($r['action'] === 'done' || $r['action'] === 'would') {
        $c['replaced']++; $c['old'] += $r['os']; $c['new'] += $r['ns'];
        $c['saved'] += $r['saved']; $c['backup'] += $r['backup']; $c['cache'] += $r['cache'];
    } elseif ($r['action'] === 'error') $c['errors']++;
    else $c['skipped']++;
} */



function applyResult(array &$c, array $r) {
    $c['cache']  += isset($r['cache'])  ? $r['cache']  : 0;
    $c['backup'] += isset($r['backup']) ? $r['backup'] : 0;
    if ($r['action'] === 'done' || $r['action'] === 'would') {
        $c['replaced']++; $c['old'] += $r['os']; $c['new'] += $r['ns']; $c['saved'] += $r['saved'];
    } elseif ($r['action'] === 'error') $c['errors']++;
    else $c['skipped']++;
}

// ---------- задание ----------
function jobStart($iblocks, $from, $to, $opts) {
    $iblocks = array_values(array_unique(array_map('intval', (array)$iblocks)));
    if (!$iblocks) throw new RuntimeException('Выберите хотя бы один инфоблок');
    $from = normDate($from); $to = normDate($to, true);
    $expr = dateExpr($opts['date_field']);
    $total = (int)qv("SELECT COUNT(*) FROM b_iblock_element WHERE IBLOCK_ID IN (".inPh(count($iblocks)).")
                      AND $expr >= ? AND $expr <= ?", array_merge($iblocks, [$from, $to]));
    if ($opts['check_refs']) indexInit($to, $opts['date_field']);
    withState(function(&$s) use ($iblocks, $from, $to, $opts, $total) {
        if ($s['status'] === 'running' && $s['workers']) throw new RuntimeException('Задание уже выполняется');
        $s = stateDefault();
        $s['status'] = 'running';
        $s['phase'] = $opts['check_refs'] ? 'index' : 'process';
        $s['params'] = ['iblocks'=>$iblocks, 'from'=>$from, 'to'=>$to, 'opts'=>$opts];
        $s['total'] = $total; $s['started_at'] = time();
    });
    if (is_file(DATA_DIR.'/log.jsonl')) @rename(DATA_DIR.'/log.jsonl', DATA_DIR.'/log.prev.jsonl');
    appendLog([['ts'=>time(), 'a'=>'start', 'p'=>'Задание создано. Новостей в диапазоне: '.$total.($opts['dry']?' (СУХОЙ ЗАПУСК)':'')]]);
    return true;
}

function jobTick($wid) {
    $t0 = microtime(true);
    $st = withState(function(&$s) { return $s; });
    if ($st['status'] !== 'running') return ['state'=>publicState($st), 'log'=>[], 'free'=>diskFree()];
    $opts = $st['params']['opts'];
    $ini = (int)ini_get('max_execution_time');
    $budget = max(3, min((int)$opts['tick_seconds'], $ini > 0 ? $ini - 4 : 30));
    $log = []; $c = countersZero(); $lowDisk = false;

    $claim = withState(function(&$s) use ($wid) {
        foreach ($s['workers'] as $w => $ts) {
            if ($w !== $wid && $ts < time() - 180) {
                if (!empty($s['inflight'][$w])) foreach ($s['inflight'][$w] as $t) $s['pending'][] = $t;
                unset($s['workers'][$w], $s['inflight'][$w]);
            }
        }
        if ($s['status'] !== 'running') return ['mode'=>'idle'];
        if ($s['stop']) { $s['status'] = 'paused'; unset($s['workers'][$wid]); return ['mode'=>'paused']; }
        $s['workers'][$wid] = time();
        if ($s['phase'] === 'index') return ['mode'=>'index'];
        $tasks = [];
        $n = (int)$s['params']['opts']['claim'];
        while (count($tasks) < $n && $s['pending']) $tasks[] = array_shift($s['pending']);
        if (!$tasks && !$s['exhausted']) {
            $p = $s['params']; $expr = dateExpr($p['opts']['date_field']);
            $rows = q("SELECT ID FROM b_iblock_element WHERE IBLOCK_ID IN (".inPh(count($p['iblocks'])).")
                       AND ID > ? AND $expr >= ? AND $expr <= ? ORDER BY ID ASC LIMIT $n",
                      array_merge($p['iblocks'], [$s['cursor'], $p['from'], $p['to']]));
            if ($rows) {
                $s['cursor'] = (int)$rows[count($rows)-1]['ID'];
                if (count($rows) < $n) $s['exhausted'] = true;
                foreach ($rows as $row) $tasks[] = ['eid'=>(int)$row['ID'], 'files'=>null];
            } else $s['exhausted'] = true;
        }
        if ($tasks) $s['inflight'][$wid] = $tasks;
        return ['mode'=>'work', 'tasks'=>$tasks];
    });

    if ($claim['mode'] === 'idle' || $claim['mode'] === 'paused') {
        $st = withState(function(&$s) { return $s; });
        return ['state'=>publicState($st), 'log'=>[], 'free'=>diskFree()];
    }

    if ($claim['mode'] === 'index') {
        $res = indexTick($budget - (microtime(true) - $t0) - 1);
        $st = withState(function(&$s) use ($wid, $res) {
            $s['counters']['indexed'] = $res['count'];
            if ($res['done']) $s['phase'] = 'process';
            if ($s['stop']) $s['status'] = 'paused';
            unset($s['workers'][$wid]);
            return $s;
        });
        if ($res['done']) $log[] = ['ts'=>time(), 'a'=>'index', 'p'=>'Индекс свежих материалов готов: '.$res['count'].' ссылок'];
        appendLog($log);
        return ['state'=>publicState($st), 'log'=>$log, 'free'=>diskFree()];
    }

    $leftover = [];
    foreach ($claim['tasks'] as $ti => $task) {
        if (microtime(true) - $t0 > $budget - 1) {
            for ($j = $ti; $j < count($claim['tasks']); $j++) $leftover[] = $claim['tasks'][$j];
            break;
        }
        $eid = (int)$task['eid'];
        $files = $task['files'];
        if ($files === null) {
            $row = q1("SELECT ID, IBLOCK_ID, PREVIEW_PICTURE, DETAIL_PICTURE, PREVIEW_TEXT, DETAIL_TEXT FROM b_iblock_element WHERE ID=?", [$eid]);
            if (!$row) { $c['elements']++; continue; }
            $notes = [];
            $files = gatherFiles($row, $opts['links'], $notes);
            foreach ($notes as $nt) $log[] = ['ts'=>time(), 'eid'=>$eid, 'a'=>'note', 'p'=>$nt];
        }
        $doneAll = true;
        foreach ($files as $i => $f) {
            if (microtime(true) - $t0 > $budget - 1) {
                $leftover[] = ['eid'=>$eid, 'files'=>array_slice($files, $i)];
                $doneAll = false; break;
            }
            try { $r = processFile($f, $opts, $opts['dry'], $opts['check_refs']); }
            catch (Exception $e) { $r = ['p'=>$f['p'],'fid'=>$f['fid'],'action'=>'error','reason'=>$e->getMessage(),'os'=>0,'ns'=>0,'saved'=>0,'backup'=>0,'cache'=>0]; }
            applyResult($c, $r);
            $log[] = resultLogRow($eid, $r);
            if ($r['reason'] === 'low_disk') { $lowDisk = true; $leftover[] = ['eid'=>$eid, 'files'=>array_slice($files, $i)]; $doneAll = false; break; }
        }
        if ($doneAll) $c['elements']++;
        if ($lowDisk) break;
    }

    $st = withState(function(&$s) use ($wid, $c, $leftover, $lowDisk) {
        foreach ($c as $k => $v) if ($k !== 'indexed') $s['counters'][$k] += $v;
        foreach (array_reverse($leftover) as $t) array_unshift($s['pending'], $t);
        unset($s['inflight'][$wid], $s['workers'][$wid]);
        if ($lowDisk) { $s['status'] = 'paused'; $s['error'] = 'Мало свободного места — автопауза. Освободите место и нажмите «Продолжить».'; }
        elseif ($s['stop']) $s['status'] = 'paused';
        elseif ($s['exhausted'] && !$s['pending'] && !$s['inflight'] && !$s['workers']) $s['status'] = 'done';
        return $s;
    });
    if ($st['status'] === 'done') $log[] = ['ts'=>time(), 'a'=>'done', 'p'=>'Задание завершено. Экономия: '.round($c['saved']/1048576, 1).' МБ (за этот запрос)'];
    appendLog($log);
    return ['state'=>publicState($st), 'log'=>$log, 'free'=>diskFree()];
}

function jobControl($op) {
    return withState(function(&$s) use ($op) {
        if ($op === 'pause') { $s['stop'] = true; }
        elseif ($op === 'resume') {
            if (!in_array($s['status'], ['paused','error'], true)) throw new RuntimeException('Нечего продолжать');
            $s['status'] = 'running'; $s['stop'] = false; $s['error'] = '';
        }
        elseif ($op === 'reset') {
            if ($s['status'] === 'running' && $s['workers']) throw new RuntimeException('Сначала остановите задание');
            $s = stateDefault();
        }
        else throw new RuntimeException('Неизвестная операция');
        return publicState($s);
    });
}

// ---------- одиночная новость ----------
function findElement($target) {
    $target = trim((string)$target);
    if ($target === '') throw new RuntimeException('Укажите URL, ID или CODE новости');
    //$cols = "ID, IBLOCK_ID, NAME, CODE, ACTIVE_DATE, DATE_ACTIVE_FROM, TIMESTAMP_X, PREVIEW_PICTURE, DETAIL_PICTURE, PREVIEW_TEXT, DETAIL_TEXT";
    //$cols = "ID, IBLOCK_ID, NAME, CODE, DATE_ACTIVE_FROM, DATE_CREATE, TIMESTAMP_X, PREVIEW_PICTURE, DETAIL_PICTURE, PREVIEW_TEXT, DETAIL_TEXT";


    $have = iblockElementColumns();
$want = ['ID','IBLOCK_ID','NAME','CODE','DATE_ACTIVE_FROM','DATE_CREATE','TIMESTAMP_X',
         'PREVIEW_PICTURE','DETAIL_PICTURE','PREVIEW_TEXT','DETAIL_TEXT'];
$cols = [];
foreach ($want as $c) if (isset($have[$c])) $cols[] = '`'.$have[$c].'`';
$cols = implode(',', $cols);



    if (ctype_digit($target)) {
        $r = q1("SELECT $cols FROM b_iblock_element WHERE ID=?", [(int)$target]);
        if ($r) return [$r];
    }
    $code = $target;
    if (strpos($target, '/') !== false || strpos($target, 'http') === 0) {
        $p = parse_url($target);
        $query = [];
        if (!empty($p['query'])) parse_str($p['query'], $query);
        foreach (['ELEMENT_ID','ID'] as $k) if (!empty($query[$k]) && ctype_digit((string)$query[$k])) {
            $r = q1("SELECT $cols FROM b_iblock_element WHERE ID=?", [(int)$query[$k]]);
            if ($r) return [$r];
        }
        $segs = array_values(array_filter(explode('/', isset($p['path']) ? $p['path'] : $target), function($x){ return $x !== ''; }));
        $code = rawurldecode(end($segs) ?: $target);
    }
    $rows = q("SELECT $cols FROM b_iblock_element WHERE CODE=? ORDER BY ID DESC LIMIT 5", [$code]);
    if (!$rows && ctype_digit($code)) {
        $r = q1("SELECT $cols FROM b_iblock_element WHERE ID=?", [(int)$code]);
        if ($r) $rows = [$r];
    }
    return $rows;
}
function singleRun($target, $offset, $allowFresh, $opts) {
    $rows = findElement($target);
    if (!$rows) throw new RuntimeException('Новость не найдена');
    if (count($rows) > 1) {
        $ids = array_map(function($r){ return $r['ID']; }, $rows);
        throw new RuntimeException('Найдено несколько новостей с таким CODE: ID '.implode(', ', $ids).'. Уточните по ID.');
    }
    $row = $rows[0];
    $date = elemDate($row, $opts['date_field']);
    $cutoff = cutoffDate(def('years'));
    if (!$allowFresh && $date > $cutoff)
        throw new RuntimeException('Новость от '.$date.' новее границы '.$cutoff.'. Отметьте «разрешить свежие», если уверены.');
    $notes = [];
    $files = gatherFiles($row, $opts['links'], $notes);
    $total = count($files);
    $offset = max(0, (int)$offset);
    $t0 = microtime(true); $results = []; $c = countersZero();
    $useIndex = $opts['check_refs'] && !$allowFresh;
    $i = $offset;
    for (; $i < $total; $i++) {
        if (microtime(true) - $t0 > 20 && $i > $offset) break;
        try { $r = processFile($files[$i], $opts, $opts['dry'], $useIndex); }
        catch (Exception $e) { $r = ['p'=>$files[$i]['p'],'fid'=>null,'action'=>'error','reason'=>$e->getMessage(),'os'=>0,'ns'=>0,'saved'=>0,'backup'=>0,'cache'=>0]; }
        applyResult($c, $r);
        $results[] = $r;
        appendLog([resultLogRow((int)$row['ID'], $r)]);
    }
    return [
        'element'=>['id'=>(int)$row['ID'], 'name'=>$row['NAME'], 'date'=>$date, 'iblock'=>(int)$row['IBLOCK_ID']],
        'notes'=>$notes, 'total'=>$total, 'results'=>$results, 'next'=>$i, 'done'=>$i >= $total, 'counters'=>$c,
    ];
}

// ---------- бэкапы / откат ----------
function backupsStats() {
    $meta = DATA_DIR.'/meta.json';
    if (is_file($meta)) {
        $m = json_decode((string)file_get_contents($meta), true);
        if ($m && time() - $m['t'] < 60) return $m;
    }
    $cnt = 0; $bytes = 0;
    foreach ([backupRoot(), DATA_DIR.'/backup'] as $d) { list($c, $b) = dirStats($d); $cnt += $c; $bytes += $b; }
    $man = 0;
    if (is_file(DATA_DIR.'/manifest.jsonl')) {
        $f = fopen(DATA_DIR.'/manifest.jsonl', 'r');
        while (fgets($f) !== false) $man++;
        fclose($f);
    }
    $m = ['t'=>time(), 'count'=>$cnt, 'bytes'=>$bytes, 'manifest'=>$man, 'dir'=>backupRoot()];
    @file_put_contents($meta, json_encode($m));
    return $m;
}


function restoreTick($cursor) {
    $f = DATA_DIR.'/manifest.jsonl';
    if (!is_file($f)) throw new RuntimeException('Манифест изменений не найден');
    $fo = new SplFileObject($f, 'r');
    $fo->seek((int)$cursor);
    $t0 = microtime(true); $n = (int)$cursor; $restored = 0; $missing = 0; $errors = 0;
    while (!$fo->eof() && $restored + $missing + $errors < 400 && microtime(true) - $t0 < 12) {
        $line = trim((string)$fo->fgets()); $n++;
        if ($line === '') continue;
        $j = json_decode($line, true);
        if (!$j || empty($j['p'])) { $missing++; continue; }
        $b = isset($j['b']) ? $j['b'] : '';
        if ($b === '' || !is_file($b)) { $alt = backupPathFor($j['p']); if (is_file($alt)) $b = $alt; }
        if ($b === '' || !is_file($b)) { $missing++; continue; }
        if (!is_dir(dirname($j['p']))) @mkdir(dirname($j['p']), 0755, true);
        $tmp = $j['p'].'.rtmp';
        if (@copy($b, $tmp) && @rename($tmp, $j['p'])) $restored++;
        else { @unlink($tmp); $errors++; }
    }
    return ['next'=>$n, 'done'=>$fo->eof(), 'restored'=>$restored, 'missing'=>$missing, 'errors'=>$errors];
}
function deleteBackupsTick() {
    $limit = 3000; $bytes = 0;
    $ok1 = rrmdirLimited(backupRoot(), $limit, $bytes);
    if ($ok1) @rmdir(backupRoot());
    $ok2 = rrmdirLimited(DATA_DIR.'/backup', $limit, $bytes);
    if ($ok2) @rmdir(DATA_DIR.'/backup');
    @unlink(DATA_DIR.'/meta.json');
    return ['deleted'=>3000 - $limit, 'bytes'=>$bytes,
            'done'=>$ok1 && $ok2 && !is_dir(backupRoot()) && !is_dir(DATA_DIR.'/backup')];
}