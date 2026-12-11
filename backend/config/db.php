<?php
function getOracleConnection() {
    $user = getenv('ORACLE_USER') ?: 'collab_app';
    $pass = getenv('ORACLE_PASS') ?: 'StrongPass123';
    $connStr = getenv('ORACLE_CONN') ?: '//oracle-db:1521/FREEPDB1';

    $conn = oci_connect($user, $pass, $connStr, 'AL32UTF8');
    if (!$conn) {
        $e = oci_error();
        http_response_code(500);
        die(json_encode(['error' => 'Oracle Connection Failed', 'details' => $e['message']]));
    }
    return $conn;
}
