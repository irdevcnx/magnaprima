<?php
    function sql_safeInput($value) 
    {
        // Clean if not integer
        if (!is_numeric($value) || $value[0] == '0')
        {
            $value = mysql_real_escape_string($value);
        }

        return $value;
    }
?>