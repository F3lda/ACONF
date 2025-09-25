<?php

class Aconfig {

    public static function loadAconfConsts($AconfigFile, $AconfigSection, $AconfigKeys) {
        // Load Aconfig
        $Aconfig = self::loadDataFile($AconfigFile);
        if (isset($Aconfig[$AconfigSection]) && !self::array_equal(array_keys($Aconfig[$AconfigSection]), $AconfigKeys)) {die("ERROR LOADING ACONFIG! - check if the config keys are the same!");} else {$Aconfig = $Aconfig[$AconfigSection];}

        // Aconfig data
        foreach ($Aconfig as $key => $value) {
            !defined($key) && define($key, $value);
        }
        return true;
    }

    private static function array_equal($a, $b) {
        return (is_array($a) && is_array($b) && count($a) == count($b) && array_diff($a, $b) === array_diff($b, $a));
    }

    private static function loadDataFile($file) { // load config data from ini file
        $content = @parse_ini_file($file, true);
        if ($content === false) {
            $content = [];
        }

        return $content;
    }

}

?>
