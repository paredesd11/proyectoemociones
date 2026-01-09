<?php
/*
===================================================================
CONFIGURACIÓN DE CONEXIÓN A SQL SERVER
-------------------------------------------------------------------
Usa PDO_SQLSRV. Asegúrate de tener habilitadas las extensiones:
- extension=php_pdo_sqlsrv_82_ts_x64.dll (o tu versión correspondiente)
- extension=php_sqlsrv_82_ts_x64.dll
en tu archivo php.ini de XAMPP.
===================================================================
*/

$serverName = "DESKTOP-GE79NBB";
$database   = "usabilidad";
$username   = "sa";
$password   = "@Danny@110404";

try {
    // Cadena de conexión DSN para PDO con SQL Server
    // TrustServerCertificate=true es vital para servidores locales sin SSL válido
    $conn = new PDO(
        "sqlsrv:Server=$serverName;Database=$database;TrustServerCertificate=true",
        $username,
        $password
    );

    // Configurar el modo de error a Excepción para facilitar el debugging
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configurar el modo de fetch por defecto a Array Asociativo
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Descomenta la siguiente línea SOLO para probar si conecta, luego vuelve a comentarla
    // echo "CONEXIÓN EXITOSA";

} catch (PDOException $e) {
    // Si falla, detenemos la ejecución y mostramos el error
    die("ERROR CRÍTICO DE CONEXIÓN: " . $e->getMessage());
}
?>