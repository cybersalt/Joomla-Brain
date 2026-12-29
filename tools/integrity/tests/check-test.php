<?php
/**
 * Tests tools/integrity/php/IntegrityCheck.php outside Joomla.
 *
 *   php tools/integrity/tests/check-test.php [path/to/IntegrityCheck.php]
 *
 * Joomla's Factory and Text are replaced by small stand-ins, so the language
 * behaviour can be set per test: no keys (English fallback), the keys an
 * older language file has, or the keys of integrity.en-GB.ini.
 */

declare(strict_types=1);

namespace Joomla\CMS {
    final class Factory
    {
        /** @var array<string, string> */
        public static array $strings = [];

        public static function getApplication(): object
        {
            return new class {
                public function getLanguage(): object
                {
                    return new class {
                        public function hasKey(string $key): bool
                        {
                            return isset(Factory::$strings[$key]);
                        }
                    };
                }
            };
        }
    }
}

namespace Joomla\CMS\Language {
    final class Text
    {
        public static function _(string $key): string
        {
            return \Joomla\CMS\Factory::$strings[$key] ?? $key;
        }

        public static function sprintf(string $key, ...$args): string
        {
            return vsprintf(self::_($key), $args);
        }
    }
}

namespace {
    use Joomla\CMS\Factory;

    error_reporting(E_ALL);
    set_error_handler(static function (int $no, string $message, string $file, int $line): bool {
        if (!(error_reporting() & $no)) {
            return false; // silenced with @
        }

        throw new ErrorException($message, 0, $no, $file, $line);
    });

    define('_JEXEC', 1);
    define('JPATH_ROOT', str_replace('\\', '/', sys_get_temp_dir()) . '/cs-integrity-test-' . bin2hex(random_bytes(6)));

    $source = $argv[1] ?? __DIR__ . '/../php/IntegrityCheck.php';
    $code   = str_replace('__INTEGRITY_NAMESPACE__', 'CsIntegrityTest', (string) file_get_contents($source));
    mkdir(JPATH_ROOT, 0777, true);
    file_put_contents(JPATH_ROOT . '/IntegrityCheck.php', $code);
    require JPATH_ROOT . '/IntegrityCheck.php';

    $class  = 'CsIntegrityTest\\IntegrityCheck';
    $passed = 0;
    $failed = 0;

    $check = static function (string $name, bool $ok, string $got = '') use (&$passed, &$failed): void {
        if ($ok) {
            $passed++;

            return;
        }

        $failed++;
        echo "FAIL $name\n" . ($got === '' ? '' : "     got: $got\n");
    };

    // An installed extension: two folders, each with its own list.
    $install = static function (): void {
        foreach (['one' => ['a.php', 'b.php'], 'two' => ['c.php']] as $folder => $names) {
            @mkdir(JPATH_ROOT . "/$folder", 0777, true);
            $files = [];

            foreach ($names as $name) {
                $content = "<?php // $name\n";
                file_put_contents(JPATH_ROOT . "/$folder/$name", $content);
                $files["$folder/$name"] = ['size' => strlen($content), 'sha256' => hash('sha256', $content)];
            }

            file_put_contents(JPATH_ROOT . "/$folder/integrity.json", json_encode(['format' => 1, 'files' => $files]));
        }
    };
    $both = ['one/integrity.json', 'two/integrity.json'];
    $run  = static fn (array $lists): array => $class::run($lists);
    $show = static fn (array $lists, bool $ok = false): string => $class::renderAlert($class::run($lists), 'Demo', $ok);

    // Language files.
    $english = parse_ini_file(__DIR__ . '/../integrity.en-GB.ini', false, INI_SCANNER_RAW);
    $english = array_map(static fn (string $v): string => trim($v, '"'), $english);
    // What an extension translated before the "could not be checked" strings existed.
    $older = [
        'CS_INTEGRITY_PROBLEMS_TITLE' => 'ALT %1$d/%2$d',
        'CS_INTEGRITY_PROBLEMS_BODY'  => 'ALT BODY %s',
        'CS_INTEGRITY_SHOW_FILES'     => 'ALT SHOW',
        'CS_INTEGRITY_UNREADABLE'     => 'ALT UNREADABLE',
    ];

    $install();
    $check('clean install is ok', $run($both)['status'] === 'ok');
    $check('clean install shows nothing', $show($both) === '');
    $check('clean install, settings page says all match', str_contains($show($both, true), 'All 3 files match'));
    $check('no list is nolist', $run(['none/integrity.json'])['status'] === 'nolist');

    file_put_contents(JPATH_ROOT . '/one/a.php', 'edited');
    $html = $show($both);
    $check('edited file: yellow', str_contains($html, 'alert-warning') && str_contains($html, '1 of 3 files differ'), $html);

    $install();
    unlink(JPATH_ROOT . '/one/a.php');
    file_put_contents(JPATH_ROOT . '/one/b.php', '');
    $html = $show($both);
    $check('missing + empty: red, 2 of 3', str_contains($html, 'alert-danger') && str_contains($html, '2 of 3 files are missing'), $html);

    // Only the list is damaged: 0 bytes, then not JSON, then JSON without "files".
    foreach (['0 bytes' => '', 'cut off' => '{"format":1,"fi', 'no files key' => '{"format":1}'] as $how => $content) {
        $install();
        file_put_contents(JPATH_ROOT . '/one/integrity.json', $content);

        $html = $show(['one/integrity.json']);
        $check("list $how: red", str_contains($html, 'alert-danger'), $html);
        $check("list $how: says the files could not be checked", str_contains($html, 'could not be checked'), $html);
        $check("list $how: says to install the same version", str_contains($html, 'Install the same version of Demo again'), $html);
        $check("list $how: no file count", !preg_match('/\d+ of \d+ files/', $html), $html);
        $check("list $how: names the list", str_contains($html, 'one/integrity.json'), $html);
    }

    // One list damaged, the other fine.
    $html = $show($both);
    $check('one of two lists damaged: could not be checked, no count', str_contains($html, 'could not be checked') && !preg_match('/\d+ of \d+ files/', $html), $html);

    // One list damaged and a file of the other list missing: the list is not counted as a file.
    unlink(JPATH_ROOT . '/two/c.php');
    $html = $show($both);
    $check('damaged list + missing file: 1 of 1', str_contains($html, '1 of 1 files are missing') && str_contains($html, 'one/integrity.json') && str_contains($html, 'two/c.php'), $html);

    // New PHP, older language file: English for the new strings, never a raw key.
    Factory::$strings = $older;
    $install();
    file_put_contents(JPATH_ROOT . '/one/integrity.json', '');
    $html = $show(['one/integrity.json']);
    $check('older language file: new text in English', str_contains($html, 'could not be checked') && str_contains($html, 'Install the same version of Demo again'), $html);
    $check('older language file: old strings still translated', str_contains($html, 'ALT SHOW') && str_contains($html, 'ALT UNREADABLE'), $html);
    $check('older language file: no raw key', !str_contains($html, 'CS_INTEGRITY_'), $html);

    // Every string from the .ini file.
    Factory::$strings = $english;
    $html = $show(['one/integrity.json']);
    $check('en-GB ini: no raw key', !str_contains($html, 'CS_INTEGRITY_') && str_contains($html, 'could not be checked'), $html);

    // The .ini file and the English fallbacks in the PHP say the same.
    preg_match_all("/self::text\\(\\s*'(CS_INTEGRITY_[A-Z_]+)',\\s*'((?:[^'\\\\]|\\\\.)*)'/", $code, $m, PREG_SET_ORDER);
    $inPhp = [];

    foreach ($m as $hit) {
        $inPhp[$hit[1]] = stripslashes($hit[2]);
    }

    ksort($inPhp);
    ksort($english);
    $check('en-GB ini and PHP fallbacks are identical', $inPhp === $english, json_encode(array_diff_assoc($inPhp, $english) + array_diff_assoc($english, $inPhp)));

    // The "Show files" link and the list take the alert's own colours: Atum gives <details> its
    // own background and <summary> the page's link colour.
    Factory::$strings = [];
    $check('details and summary take the alert colours', str_contains($html, '<details class="bg-transparent"><summary class="text-reset">'), $html);

    foreach (['one', 'two'] as $folder) {
        array_map('unlink', glob(JPATH_ROOT . "/$folder/*"));
        rmdir(JPATH_ROOT . "/$folder");
    }

    unlink(JPATH_ROOT . '/IntegrityCheck.php');
    rmdir(JPATH_ROOT);

    echo "$passed/" . ($passed + $failed) . ' passed on PHP ' . PHP_VERSION . "\n";
    exit($failed ? 1 : 0);
}
