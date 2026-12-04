<?php
date_default_timezone_set('America/Caracas');

require_once 'conexion_produccion.php';
require_once 'conexion_developer.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$inicio = microtime(true);

$stats = [
    'groups'       => ['leidos' => 0, 'eliminados' => 0, 'insertados' => 0],
    'users_groups' => ['leidos' => 0, 'eliminados' => 0, 'insertados' => 0],
];
$huboError = false;

function usaColoresCli(): bool
{
    return function_exists('stream_isatty') && @stream_isatty(STDOUT);
}

function logCli(string $tipo, string $mensaje): void
{
    $hora = date('H:i:s');
    $colores = [
        'info'  => ["INFO ", "\033[36m"], // Cyan
        'ok'    => ["OK   ", "\033[32m"], // Verde
        'warn'  => ["AVISO", "\033[33m"], // Amarillo
        'error' => ["ERROR", "\033[31m"], // Rojo
    ];

    [$etiqueta, $color] = $colores[$tipo] ?? $colores['info'];
    $reset = "\033[0m";

    if (usaColoresCli()) {
        echo "[{$hora}] {$color}[{$etiqueta}]{$reset} {$mensaje}" . PHP_EOL;
    } else {
        echo "[{$hora}] [{$etiqueta}] {$mensaje}" . PHP_EOL;
    }
}

echo str_repeat('=', 68) . PHP_EOL;
echo " MIGRACION: seguridad_groups y seguridad_users_groups (Prod -> Dev)" . PHP_EOL;
echo " Inicio: " . date('Y-m-d H:i:s') . PHP_EOL;
echo str_repeat('=', 68) . PHP_EOL;

try {
    logCli('ok', 'Conexiones establecidas con Produccion y Developer.');

    // =========================================================================
    // 1. LEER AMBAS TABLAS DESDE PRODUCCION (antes de modificar Developer)
    // =========================================================================

    logCli('info', 'Leyendo registros desde produccion (seguridad_groups)...');
    $sqlSelectGroups = "SELECT
        `group_id`,
        `description`,
        `codigo_nivel`,
        `descripcion_detallada`,
        `modulo`,
        `proceso`,
        `url_destino`,
        `url_icon`,
        `visible`,
        `main_group`,
        `order`,
        `destine_type`
    FROM `seguridad_groups`
    ORDER BY `group_id` ASC";

    $resGroups = $conn_prod->query($sqlSelectGroups);
    $registrosGroups = [];
    while ($fila = $resGroups->fetch_assoc()) {
        $registrosGroups[] = $fila;
    }
    $stats['groups']['leidos'] = count($registrosGroups);
    logCli('ok', "Registros leidos de seguridad_groups: {$stats['groups']['leidos']}");

    logCli('info', 'Leyendo registros desde produccion (seguridad_users_groups)...');
    $sqlSelectUsersGroups = "SELECT
        `login`,
        `group_id`,
        `new`,
        CAST(`update` AS UNSIGNED) AS `update`,
        CAST(`cancel` AS UNSIGNED) AS `cancel`,
        CAST(`delete` AS UNSIGNED) AS `delete`,
        CAST(`export` AS UNSIGNED) AS `export`,
        CAST(`print`  AS UNSIGNED) AS `print`,
        CAST(`totals` AS UNSIGNED) AS `totals`,
        CAST(`report` AS UNSIGNED) AS `report`,
        CAST(`graph`  AS UNSIGNED) AS `graph`
    FROM `seguridad_users_groups`
    ORDER BY `login` ASC, `group_id` ASC";

    $resUsersGroups = $conn_prod->query($sqlSelectUsersGroups);
    $registrosUsersGroups = [];
    while ($fila = $resUsersGroups->fetch_assoc()) {
        $registrosUsersGroups[] = $fila;
    }
    $stats['users_groups']['leidos'] = count($registrosUsersGroups);
    logCli('ok', "Registros leidos de seguridad_users_groups: {$stats['users_groups']['leidos']}");

    // =========================================================================
    // 2. TRANSACCION EN DEVELOPER (limpiar e insertar ambas tablas)
    // =========================================================================

    logCli('info', 'Iniciando transaccion en Developer y desactivando FOREIGN_KEY_CHECKS...');
    $conn_dev->begin_transaction();
    $conn_dev->query("SET FOREIGN_KEY_CHECKS = 0");

    // Limpiar primero la tabla hija y luego la tabla padre
    $conn_dev->query("DELETE FROM `seguridad_users_groups`");
    $stats['users_groups']['eliminados'] = $conn_dev->affected_rows;
    logCli('warn', "Tabla seguridad_users_groups limpiada ({$stats['users_groups']['eliminados']} registros eliminados).");

    $conn_dev->query("DELETE FROM `seguridad_groups`");
    $stats['groups']['eliminados'] = $conn_dev->affected_rows;
    logCli('warn', "Tabla seguridad_groups limpiada ({$stats['groups']['eliminados']} registros eliminados).");

    // -------------------------------------------------------------------------
    // Insertar seguridad_groups (conservando el mismo group_id)
    // -------------------------------------------------------------------------
    if ($stats['groups']['leidos'] > 0) {
        logCli('info', 'Insertando registros en seguridad_groups...');

        $sqlInsertGroups = "INSERT INTO `seguridad_groups` (
            `group_id`,
            `description`,
            `codigo_nivel`,
            `descripcion_detallada`,
            `modulo`,
            `proceso`,
            `url_destino`,
            `url_icon`,
            `visible`,
            `main_group`,
            `order`,
            `destine_type`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmtGroups = $conn_dev->prepare($sqlInsertGroups);

        $group_id              = null;
        $description           = null;
        $codigo_nivel          = null;
        $descripcion_detallada = null;
        $modulo                = null;
        $proceso               = null;
        $url_destino           = null;
        $url_icon              = null;
        $visible               = null;
        $main_group            = null;
        $order                 = null;
        $destine_type          = null;

        $stmtGroups->bind_param(
            'isssiisssiii',
            $group_id,
            $description,
            $codigo_nivel,
            $descripcion_detallada,
            $modulo,
            $proceso,
            $url_destino,
            $url_icon,
            $visible,
            $main_group,
            $order,
            $destine_type
        );

        foreach ($registrosGroups as $fila) {
            $group_id              = (int) $fila['group_id'];
            $description           = $fila['description'];
            $codigo_nivel          = $fila['codigo_nivel'];
            $descripcion_detallada = $fila['descripcion_detallada'];
            $modulo                = $fila['modulo'] !== null ? (int) $fila['modulo'] : null;
            $proceso               = $fila['proceso'] !== null ? (int) $fila['proceso'] : null;
            $url_destino           = $fila['url_destino'];
            $url_icon              = $fila['url_icon'];
            $visible               = $fila['visible'];
            $main_group            = $fila['main_group'] !== null ? (int) $fila['main_group'] : null;
            $order                 = $fila['order'] !== null ? (int) $fila['order'] : null;
            $destine_type          = $fila['destine_type'] !== null ? (int) $fila['destine_type'] : null;

            $stmtGroups->execute();
            $stats['groups']['insertados']++;

            if ($stats['groups']['insertados'] % 100 === 0) {
                logCli('info', "Progreso seguridad_groups: {$stats['groups']['insertados']} / {$stats['groups']['leidos']}...");
            }
        }

        $stmtGroups->close();
        logCli('ok', "Registros insertados en seguridad_groups: {$stats['groups']['insertados']}");
    } else {
        logCli('warn', 'No se encontraron registros en seguridad_groups para insertar.');
    }

    // -------------------------------------------------------------------------
    // Insertar seguridad_users_groups
    // -------------------------------------------------------------------------
    if ($stats['users_groups']['leidos'] > 0) {
        logCli('info', 'Insertando registros en seguridad_users_groups...');

        $sqlInsertUsersGroups = "INSERT INTO `seguridad_users_groups` (
            `login`,
            `group_id`,
            `new`,
            `update`,
            `cancel`,
            `delete`,
            `export`,
            `print`,
            `totals`,
            `report`,
            `graph`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmtUsersGroups = $conn_dev->prepare($sqlInsertUsersGroups);

        $ug_login    = null;
        $ug_group_id = null;
        $ug_new      = null;
        $ug_update   = null;
        $ug_cancel   = null;
        $ug_delete   = null;
        $ug_export   = null;
        $ug_print    = null;
        $ug_totals   = null;
        $ug_report   = null;
        $ug_graph    = null;

        $stmtUsersGroups->bind_param(
            'siiiiiiiiii',
            $ug_login,
            $ug_group_id,
            $ug_new,
            $ug_update,
            $ug_cancel,
            $ug_delete,
            $ug_export,
            $ug_print,
            $ug_totals,
            $ug_report,
            $ug_graph
        );

        foreach ($registrosUsersGroups as $fila) {
            $ug_login    = $fila['login'];
            $ug_group_id = (int) $fila['group_id'];
            $ug_new      = (int) $fila['new'];
            $ug_update   = (int) $fila['update'];
            $ug_cancel   = (int) $fila['cancel'];
            $ug_delete   = (int) $fila['delete'];
            $ug_export   = (int) $fila['export'];
            $ug_print    = (int) $fila['print'];
            $ug_totals   = (int) $fila['totals'];
            $ug_report   = (int) $fila['report'];
            $ug_graph    = (int) $fila['graph'];

            $stmtUsersGroups->execute();
            $stats['users_groups']['insertados']++;

            if ($stats['users_groups']['insertados'] % 500 === 0) {
                logCli('info', "Progreso seguridad_users_groups: {$stats['users_groups']['insertados']} / {$stats['users_groups']['leidos']}...");
            }
        }

        $stmtUsersGroups->close();
        logCli('ok', "Registros insertados en seguridad_users_groups: {$stats['users_groups']['insertados']}");
    } else {
        logCli('warn', 'No se encontraron registros en seguridad_users_groups para insertar.');
    }

    $conn_dev->query("SET FOREIGN_KEY_CHECKS = 1");
    $conn_dev->commit();

    logCli('ok', 'Transaccion confirmada (COMMIT). PROCESO CULMINADO.');
} catch (Throwable $e) {
    $huboError = true;
    if (isset($conn_dev) && $conn_dev instanceof mysqli) {
        try {
            $conn_dev->rollback();
            $conn_dev->query("SET FOREIGN_KEY_CHECKS = 1");
            logCli('warn', 'Se ejecuto ROLLBACK: las tablas en Developer volvieron a su estado anterior.');
        } catch (Throwable $ignored) {
        }
    }
    logCli('error', 'Error durante el proceso: ' . $e->getMessage());
} finally {
    if (isset($conn_prod) && $conn_prod instanceof mysqli) {
        $conn_prod->close();
    }
    if (isset($conn_dev) && $conn_dev instanceof mysqli) {
        $conn_dev->close();
    }

    $tiempo = number_format(microtime(true) - $inicio, 3);
    $estado = $huboError ? 'CON ERRORES' : 'EXITOSO';

    echo str_repeat('-', 68) . PHP_EOL;
    echo " RESUMEN:" . PHP_EOL;
    echo "   [seguridad_groups]" . PHP_EOL;
    echo "     Leidos (Prod):     {$stats['groups']['leidos']}" . PHP_EOL;
    echo "     Eliminados (Dev):  {$stats['groups']['eliminados']}" . PHP_EOL;
    echo "     Insertados (Dev):  {$stats['groups']['insertados']}" . PHP_EOL;
    echo "   [seguridad_users_groups]" . PHP_EOL;
    echo "     Leidos (Prod):     {$stats['users_groups']['leidos']}" . PHP_EOL;
    echo "     Eliminados (Dev):  {$stats['users_groups']['eliminados']}" . PHP_EOL;
    echo "     Insertados (Dev):  {$stats['users_groups']['insertados']}" . PHP_EOL;
    echo "   Tiempo total:        {$tiempo} s" . PHP_EOL;
    echo "   Estado final:        {$estado}" . PHP_EOL;
    echo str_repeat('=', 68) . PHP_EOL;
}

exit($huboError ? 1 : 0);