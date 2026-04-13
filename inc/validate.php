<?php
function v_email($e){return filter_var(trim($e),FILTER_VALIDATE_EMAIL)!==false;}
function v_phone($p){return preg_match('/^[\d\+\-\(\)\s]{7,20}$/',trim($p))===1;}
function v_len($s,$min,$max=255){$l=mb_strlen(trim($s));return $l>=$min && $l<=$max;}
function v_required($s){return trim((string)$s)!=='';}
