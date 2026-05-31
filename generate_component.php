<?php //generate_component

require __DIR__ . '/vendor/autoload.php';

use Nette\Neon\Neon;

function buildEntity(string $fileName): string
{
    $neon = Neon::decodeFile($fileName);
    $name_raw = ($neon["name"] === NULL || array_key_exists("name", $neon)) ? $fileName : $neon["name"];
    $name = strstr($name_raw, ".component.neon", true);

    // This parse variables
    $code = <<<ARDOONGA
    <?php

    final class {$name}
    {
    ARDOONGA;

    // This NOT parse variables
    $code .= <<<'ARDOONGA'
        public function index(array &$bigstring, Nette\Neon\Entity $index)
        {
            $childrens = sizeof($index->attributes);

    ARDOONGA;

    $code .= '$code = "' .
        $neon["start-tag"] .
        '";' . '$code .= str_repeat("Ä", $childrens);$code .='
        . '"'
        .  $neon["end-tag"]
        . '";';

    $code .= <<<'ARDOONGA'
            $last_array = array_key_last($bigstring["code"]);

            if (!empty($bigstring["code"]) && str_contains($bigstring["code"][$last_array], "Ä")) {
                $bigstring["code"][$last_array] = preg_replace("/Ä/", $code, $bigstring["code"][$last_array], 1);
            } else {
                array_push($bigstring["code"], $code);
            }

            if (!str_contains($bigstring["flags"], "
    ARDOONGA;

    $code .= $name . "Import";

    $code .= <<<'ARDOONGA'
    ")) {
                $bigstring["import"] .= "
    ARDOONGA;

    $code .= implode("\n", $neon["imports-list"]);

    $code .= <<<'ARDOONGA'
    ";
                $bigstring["flags"]  .= "
    ARDOONGA;

    $code .= $name . "Import";

    $code .= <<<'ARDOONGA'
    ";
            }
        }
    }
    ARDOONGA;

    return $code;
}

function buildArray(string $fileName)
{
    $neon = Neon::decodeFile($fileName);
    $name_raw = ($neon["name"] === NULL  || array_key_exists("name", $neon)) ? $fileName : $neon["name"];
    $name = strstr($name_raw, ".component.neon", true);

    // This parse variables
    $code = <<<ARDOONGA
    <?php

    final class {$name}
    {
    ARDOONGA;

    $code .= <<<'ARDOONGA'
    public function index(mixed $value, array &$bigstring)
    {
        $code = '
    ARDOONGA;
    $code .= $neon["start-tag"] . "'" . ' . ' . '$value' . ' . ' . "'" . $neon["end-tag"] . "';";
    $code .= <<<'ARDOONGA'
        $last_array = array_key_last($bigstring["code"]);
        if (!empty($bigstring["code"]) && str_contains($bigstring["code"][$last_array], "Ä")) {
            $bigstring["code"][$last_array] = preg_replace("/Ä/", $code, $bigstring["code"][$last_array], 1);
        } else {
            array_push($bigstring["code"], $code);
        }
             if (!str_contains($bigstring["flags"], "
    ARDOONGA;

    $code .= $name . "Import";

    $code .= <<<'ARDOONGA'
    ")) {
                $bigstring["import"] .= "
    ARDOONGA;

    $code .= implode("\n", $neon["imports-list"]);

    $code .= <<<'ARDOONGA'
    ";
                $bigstring["flags"]  .= "
    ARDOONGA;

    $code .= $name . "Import";

    $code .= <<<'ARDOONGA'
    ";
            }
        }
    ARDOONGA;

    foreach ($neon["allowed-methods-list"] as $_key => $value) {
        $code .= "public function " . $value . <<<'ARDOONGA'
            (string $value, array &$bigstring)
        {
            $this->index($value, $bigstring);
        }
        ARDOONGA;
    }

    $code .= '}';

    return $code;
}

//buildEntity("Row.component.neon");
//buildArray("Text.component.neon");
