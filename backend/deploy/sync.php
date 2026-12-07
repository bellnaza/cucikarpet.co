<?php

/**
 * Mirror one folder into another, like `rsync -a --delete --exclude=...`,
 * for shared hosts without rsync. Used by cpanel-deploy.sh.
 *
 *   php sync.php SRC DST [--delete] [--ignore-existing] [--exclude=/pattern ...]
 *
 * Patterns are matched against the path relative to SRC/DST with a leading "/",
 * using fnmatch() with FNM_PATHNAME ("*" never crosses "/"). An excluded path is
 * never copied, overwritten or deleted, and nothing below it is visited.
 * Any file named "error_log" (written by PHP on cPanel) is always left alone.
 */

[$src, $dst, $opts] = (function (array $argv): array {
    $args = array_slice($argv, 1);
    $paths = array_values(array_filter($args, fn ($a) => ! str_starts_with($a, '--')));
    if (count($paths) !== 2) {
        fwrite(STDERR, "usage: php sync.php SRC DST [--delete] [--ignore-existing] [--exclude=/pattern ...]\n");
        exit(2);
    }
    $opts = ['delete' => in_array('--delete', $args, true), 'ignoreExisting' => in_array('--ignore-existing', $args, true), 'exclude' => []];
    foreach ($args as $a) {
        if (str_starts_with($a, '--exclude=')) {
            $opts['exclude'][] = substr($a, 10);
        }
    }

    return [rtrim($paths[0], '/'), rtrim($paths[1], '/'), $opts];
})($argv);

if (! is_dir($src)) {
    fwrite(STDERR, "sync.php: source is not a folder: $src\n");
    exit(1);
}

function excluded(string $rel, array $patterns): bool
{
    if (basename($rel) === 'error_log') {
        return true;
    }
    foreach ($patterns as $p) {
        if (fnmatch($p, $rel, FNM_PATHNAME)) {
            return true;
        }
    }

    return false;
}

function entries(string $dir): array
{
    $list = @scandir($dir);
    if ($list === false) {
        throw new RuntimeException("Cannot read folder $dir");
    }

    return array_values(array_diff($list, ['.', '..']));
}

function removeTree(string $path): void
{
    if (is_link($path) || is_file($path)) {
        unlink($path);

        return;
    }
    foreach (entries($path) as $e) {
        removeTree("$path/$e");
    }
    rmdir($path);
}

function copyTree(string $src, string $dst, string $rel, array $opts, array &$stats): void
{
    if (! is_dir($dst)) {
        if (file_exists($dst) || is_link($dst)) {
            removeTree($dst);
        }
        mkdir($dst, fileperms($src) & 0777, true);
    }

    foreach (entries($src) as $name) {
        $r = "$rel/$name";
        if (excluded($r, $opts['exclude'])) {
            continue;
        }
        $s = "$src/$name";
        $d = "$dst/$name";

        if (is_link($s)) {
            if ($opts['ignoreExisting'] && (file_exists($d) || is_link($d))) {
                continue;
            }
            if (file_exists($d) || is_link($d)) {
                removeTree($d);
            }
            symlink(readlink($s), $d);
            $stats['copied']++;
        } elseif (is_dir($s)) {
            copyTree($s, $d, $r, $opts, $stats);
        } else {
            $exists = file_exists($d) || is_link($d);
            if ($exists && $opts['ignoreExisting']) {
                continue;
            }
            if ($exists && is_file($d) && ! is_link($d) && filesize($s) === filesize($d) && md5_file($s) === md5_file($d)) {
                continue;
            }
            if ($exists && (is_dir($d) || is_link($d))) {
                removeTree($d);
            }
            if (! copy($s, $d)) {
                throw new RuntimeException("Cannot copy $s to $d");
            }
            chmod($d, fileperms($s) & 0777);
            $stats['copied']++;
        }
    }

    if ($opts['delete']) {
        foreach (entries($dst) as $name) {
            $r = "$rel/$name";
            if (excluded($r, $opts['exclude'])) {
                continue;
            }
            if (! file_exists("$src/$name") && ! is_link("$src/$name")) {
                removeTree("$dst/$name");
                $stats['deleted']++;
            }
        }
    }
}

$stats = ['copied' => 0, 'deleted' => 0];
try {
    copyTree($src, $dst, '', $opts, $stats);
} catch (Throwable $e) {
    fwrite(STDERR, 'sync.php: '.$e->getMessage()."\n");
    exit(1);
}
echo "    {$stats['copied']} file(s) updated, {$stats['deleted']} removed\n";
