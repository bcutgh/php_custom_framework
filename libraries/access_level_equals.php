<?php
function access_level_equals($access_level_string) {

    $access_level_int = simple_query("SELECT id FROM access_levels WHERE description = '" . sanitize_sql_string($access_level_string) . "'");

    if ($access_level_int == "") {
        return false;
    }

    if (intval($_SESSION['ACCESS_LEVEL']) == $access_level_int) {
        return true;
    } else {
        return false;
    }

}
