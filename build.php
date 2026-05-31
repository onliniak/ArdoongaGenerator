<?php

require __DIR__ . '/vendor/autoload.php';

use Nette\Neon\Neon;

function start(
    string $fileName,
    array &$bigstring = [ //& to skrót od użyj zawartości zmiennej.
        "code"   => [],
        "css"    => [],
        "cssID"  => [],
        "import" => "",
        "flags"  => "",
        "prefix" => "vendor/ardoonga/",
        "dependencies" => ""
    ] // "Zmienna globalna". Zgodnie z zasadami poszczególne klasy muszą zwrócić string, który łączę w jeden wielki string.
) // Start: przelatuję przez cały array i wysyłam poszczególne przedmioty do następnej funkcji.
{
    $neon = Neon::decodeFile($fileName);
    if (str_contains($fileName, ".neon.styles")) {
        $bigstring["prefix"] .= "styles/";
    }

    for ($i = 0; $i < sizeof($neon); $i++) {
        if (is_array($neon) && ! array_key_exists(0, $neon)) {
            foreach ($neon as $key => $value) {
                require_once "{$bigstring["prefix"]}{$key}.php";
                $instance = new $key;
                $instance->index($value, $bigstring);
            }
        } elseif ($neon[$i] instanceof Nette\Neon\Entity) {
            delegation($neon[$i], $bigstring);
        }
    }


    var_dump($bigstring["code"]);
}

function delegation(Nette\Neon\Entity $index, array &$bigstring) // Delegacja: Szukam klasy o takiej nazwie i przekazuję obiekt do metody "index".
{
    require_once "{$bigstring["prefix"]}{$index->value}.php";
    $instance = new $index->value;
    $instance->index($bigstring, $index);

    for ($i = 0; $i < sizeof($index->attributes); $i++) {
        if (array_key_exists(0, $index->attributes)) { // Fix: Warning: Undefined array key 0 in /workspaces/php/index.php on line 26
            delegation($index->attributes[$i], $bigstring); // instanceof Nette\Neon\Entity
        } else { // Wykryto array stringów albo array integerów
            trzy($index, $bigstring);
        }
    }
}

function trzy(Nette\Neon\Entity $index, array &$bigstring)
{ // Jeśli klucz nie ma myślników, to nic nie rób. W przeciwnym razie zamień je z kebab-case na PascalCase.
    // A dalej ? text-mizeria-ogrodowa => klasa Text i funkcja mizeriaOgrodowa albo mizeriaogrodowa (PHP 8.5 nie robi to różnicy).
    // Za to text-mizeria => klasa Text i funkcja mizeria
    $key   = array_keys($index->attributes);
    $value = array_values($index->attributes);
    $pattern = "/-/";

    if (preg_match_all($pattern, $key[0]) > 0) {
        $keyValue = kebabToPascalCase($key[0]);
        require_once "{$bigstring["prefix"]}{$keyValue["onlyfirst"]}.php";
        $subinstance = new $keyValue["onlyfirst"];
        $metoda = (string)$keyValue["all"];
        $subinstance->$metoda($value[0], $bigstring);
    } else {
        require_once "{$bigstring["prefix"]}{$key[0]}.php";
        $subinstance = new $key[0];
        $subinstance->index($value[0], $bigstring);
    }
}

/**
 * Convert kebab-case string to PascalCase
 *
 * @author Bing Copilot [AI]
 * @param string $input The kebab-case string
 * @return array The PascalCase version
 */
function kebabToPascalCase(string $input): array
{
    // Validate input: only allow letters, numbers, and hyphens
    if (!preg_match('/^[a-zA-Z0-9-]+$/', $input)) {
        throw new InvalidArgumentException("Invalid kebab-case string: $input");
    }

    // Split by hyphen
    $parts = explode('-', strtolower($input));

    // Capitalize each part (except first) and join
    $pascalCase = implode('', array_map('ucfirst', array_slice($parts, 1)));

    return ['all' => $pascalCase, 'onlyfirst' => $parts[0]];
}

function css_regex(string $filename)
{ // Search & Destroy non-correct NEON + extract inline styles info
    $matches = [];
    $matches1 = [];
    $css = []; // array<string|int, string[]>
    $file = file_get_contents($filename) or die("Unable to open file!");

    preg_match_all("/(\w*)(:{0,2}?style=\w*:{0,1})/", $file, $matches);

    foreach ($matches[1] as $_key => $value) {
        preg_match_all("/({$value})(:{0,2}style=\w*)?/", $file, $matches1[$value]);
    }

    foreach ($matches1 as $key => $value) {
        $css[$key] = [];
        for ($i = 0; $i < sizeof($value[2]); $i++) {
            if (!empty($value[2][$i]) && array_key_exists($key, $css)) {
                if (substr($value[2][$i], 0, 2) === ":s") {
                    $css[$key][$i] = substr($value[2][$i], 7);
                } elseif (substr($value[2][$i], 0, 2) === "::") {
                    $css[$key][$i] = substr($value[2][$i], 8);
                }
            }
        }
    }

    // $file = preg_replace("(:{0,1}style=\w*:{0,1})", "", $file);
    // if (file_put_contents($filename, $file, LOCK_EX) === false) {
    //     die("Error: Unable to write to the file.\n");
    // }

    addNodeChildrensInfo($css, $filename);
}

function addNodeChildrensInfo(array $arr, string $filename)
{
    foreach ($arr as $key => $_value) {
        foreach ($arr[$key] as $key1 => $_value1) {
            foreach ($arr[$key][$key1] as $_key2 => $value2) {
                $numero = 0;
                foreach (Neon::decodeFile($filename) as $_key8 => $value8) {
                    if (array_key_exists($value8->value, $arr)) {
                        if (array_key_exists($numero, $arr[$value8->value])) {
                            $number_of_childrens = sizeof($value8->attributes);
                            array_push($arr[$key][$key1], $number_of_childrens);
                            // array[0] => CSS Style, array[1] => Childrens
                            // Mock: array_push($arr["Row"], [1 => "malina"]);
                        }
                        $numero += 1;
                    }
                }
                start($value2 . ".neon.styles");
                //echo $arr[$key][$key1][$key2];
            }
        }
    }
}

//css_regex("config.neon");
start("config.neon");