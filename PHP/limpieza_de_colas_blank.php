<?php

$meses = 13;
$limit = 100;
$archivo_log = __DIR__ . "/depuracion_colas.log";

// ==========================================
// 1. DEPURACIÓN: cola_tareas
// ==========================================
$sql_tareas = "DELETE FROM cola_tareas
               WHERE fecha_culminado IS NOT NULL
                 AND fecha_culminado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                 AND status = 'PROCESADO'
               LIMIT $limit";

sc_exec_sql($sql_tareas);

$fecha_tareas  = date("Y-m-d H:i:s");
$filas_tareas  = (int) $this->Db->Affected_Rows();
$log_tareas    = "[$fecha_tareas] cola_tareas -> Registros Eliminados: $filas_tareas (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_tareas, FILE_APPEND);

$bg_tareas     = ($filas_tareas > 0) ? "#dcfce7" : "#f1f5f9";
$color_tareas  = ($filas_tareas > 0) ? "#166534" : "#475569";
$estado_tareas = ($filas_tareas > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 2. DEPURACIÓN: cola_analisis
// ==========================================
$sql_analisis = "DELETE FROM cola_analisis
                 WHERE fecha_procesado IS NOT NULL
                   AND fecha_procesado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                   AND estatus = 'PROCESADO'
                 LIMIT $limit";

sc_exec_sql($sql_analisis);

$fecha_analisis  = date("Y-m-d H:i:s");
$filas_analisis  = (int) $this->Db->Affected_Rows();
$log_analisis    = "[$fecha_analisis] cola_analisis -> Registros Eliminados: $filas_analisis (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_analisis, FILE_APPEND);

$bg_analisis     = ($filas_analisis > 0) ? "#dcfce7" : "#f1f5f9";
$color_analisis  = ($filas_analisis > 0) ? "#166534" : "#475569";
$estado_analisis = ($filas_analisis > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 3. DEPURACIÓN: cola_mikrotik
// ==========================================
$sql_mikrotik = "DELETE FROM cola_mikrotik
                 WHERE fecha_procesado IS NOT NULL
                   AND fecha_procesado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                   AND status = 'PROCESADO'
                 LIMIT $limit";

sc_exec_sql($sql_mikrotik);

$fecha_mikrotik  = date("Y-m-d H:i:s");
$filas_mikrotik  = (int) $this->Db->Affected_Rows();
$log_mikrotik    = "[$fecha_mikrotik] cola_mikrotik -> Registros Eliminados: $filas_mikrotik (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_mikrotik, FILE_APPEND);

$bg_mikrotik     = ($filas_mikrotik > 0) ? "#dcfce7" : "#f1f5f9";
$color_mikrotik  = ($filas_mikrotik > 0) ? "#166534" : "#475569";
$estado_mikrotik = ($filas_mikrotik > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 4. DEPURACIÓN: cola_transacciones_bancos
// ==========================================
$sql_bancos = "DELETE FROM cola_transacciones_bancos
               WHERE fecha_procesado IS NOT NULL
                 AND fecha_procesado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                 AND status = 'PROCESADO'
               LIMIT $limit";

sc_exec_sql($sql_bancos);

$fecha_bancos  = date("Y-m-d H:i:s");
$filas_bancos  = (int) $this->Db->Affected_Rows();
$log_bancos    = "[$fecha_bancos] cola_transacciones_bancos -> Registros Eliminados: $filas_bancos (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_bancos, FILE_APPEND);

$bg_bancos     = ($filas_bancos > 0) ? "#dcfce7" : "#f1f5f9";
$color_bancos  = ($filas_bancos > 0) ? "#166534" : "#475569";
$estado_bancos = ($filas_bancos > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 5. DEPURACIÓN: cola_mensajes_whatsapp
// ==========================================
$sql_whatsapp = "DELETE FROM cola_mensajes_whatsapp
                 WHERE fecha_enviado IS NOT NULL
                   AND fecha_enviado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                   AND mensaje_enviado = 'SI'
                 LIMIT $limit";

sc_exec_sql($sql_whatsapp);

$fecha_whatsapp  = date("Y-m-d H:i:s");
$filas_whatsapp  = (int) $this->Db->Affected_Rows();
$log_whatsapp    = "[$fecha_whatsapp] cola_mensajes_whatsapp -> Registros Eliminados: $filas_whatsapp (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_whatsapp, FILE_APPEND);

$bg_whatsapp     = ($filas_whatsapp > 0) ? "#dcfce7" : "#f1f5f9";
$color_whatsapp  = ($filas_whatsapp > 0) ? "#166534" : "#475569";
$estado_whatsapp = ($filas_whatsapp > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 6. DEPURACIÓN: cola_catv
// ==========================================
$sql_catv = "DELETE FROM cola_catv
             WHERE fecha_procesado IS NOT NULL
               AND fecha_procesado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
               AND status = 'PROCESADO'
             LIMIT $limit";

sc_exec_sql($sql_catv);

$fecha_catv  = date("Y-m-d H:i:s");
$filas_catv  = (int) $this->Db->Affected_Rows();
$log_catv    = "[$fecha_catv] cola_catv -> Registros Eliminados: $filas_catv (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_catv, FILE_APPEND);

$bg_catv     = ($filas_catv > 0) ? "#dcfce7" : "#f1f5f9";
$color_catv  = ($filas_catv > 0) ? "#166534" : "#475569";
$estado_catv = ($filas_catv > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 7. DEPURACIÓN: cola_documentos_THK
// ==========================================
$sql_thk = "DELETE FROM cola_documentos_THK
            WHERE fecha_envio IS NOT NULL
              AND fecha_envio < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
              AND estado_envio = 'ENVIADO'
            LIMIT $limit";

sc_exec_sql($sql_thk);

$fecha_thk  = date("Y-m-d H:i:s");
$filas_thk  = (int) $this->Db->Affected_Rows();
$log_thk    = "[$fecha_thk] cola_documentos_THK -> Registros Eliminados: $filas_thk (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_thk, FILE_APPEND);

$bg_thk     = ($filas_thk > 0) ? "#dcfce7" : "#f1f5f9";
$color_thk  = ($filas_thk > 0) ? "#166534" : "#475569";
$estado_thk = ($filas_thk > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 8. DEPURACIÓN: cola_mensajes_email
// ==========================================
$sql_email = "DELETE FROM cola_mensajes_email
              WHERE fecha_enviado IS NOT NULL
                AND fecha_enviado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                AND mensaje_enviado = 'SI'
              LIMIT $limit";

sc_exec_sql($sql_email);

$fecha_email  = date("Y-m-d H:i:s");
$filas_email  = (int) $this->Db->Affected_Rows();
$log_email    = "[$fecha_email] cola_mensajes_email -> Registros Eliminados: $filas_email (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_email, FILE_APPEND);

$bg_email     = ($filas_email > 0) ? "#dcfce7" : "#f1f5f9";
$color_email  = ($filas_email > 0) ? "#166534" : "#475569";
$estado_email = ($filas_email > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 9. DEPURACIÓN: cola_mensajes_sms
// ==========================================
$sql_sms = "DELETE FROM cola_mensajes_sms
            WHERE fecha_enviado IS NOT NULL
              AND fecha_enviado < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
              AND mensaje_enviado = 'SI'
            LIMIT $limit";

sc_exec_sql($sql_sms);

$fecha_sms  = date("Y-m-d H:i:s");
$filas_sms  = (int) $this->Db->Affected_Rows();
$log_sms    = "[$fecha_sms] cola_mensajes_sms -> Registros Eliminados: $filas_sms (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_sms, FILE_APPEND);

$bg_sms     = ($filas_sms > 0) ? "#dcfce7" : "#f1f5f9";
$color_sms  = ($filas_sms > 0) ? "#166534" : "#475569";
$estado_sms = ($filas_sms > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";


// ==========================================
// 10. DEPURACIÓN: cola_tareas_dashboard
// ==========================================
$sql_dashboard = "DELETE FROM cola_tareas_dashboard
                  WHERE ultima_hora_fin IS NOT NULL
                    AND ultima_hora_fin < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                  LIMIT $limit";

sc_exec_sql($sql_dashboard);

$fecha_dashboard  = date("Y-m-d H:i:s");
$filas_dashboard  = (int) $this->Db->Affected_Rows();
$log_dashboard    = "[$fecha_dashboard] cola_tareas_dashboard -> Registros Eliminados: $filas_dashboard (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_dashboard, FILE_APPEND);

$bg_dashboard     = ($filas_dashboard > 0) ? "#dcfce7" : "#f1f5f9";
$color_dashboard  = ($filas_dashboard > 0) ? "#166534" : "#475569";
$estado_dashboard = ($filas_dashboard > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 11. DEPURACIÓN: cola_tareas_programadas_log
// ==========================================
$sql_programadas_log = "DELETE FROM cola_tareas_programadas_log
                        WHERE hora_fin >= '2000-01-01'
                          AND hora_fin < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                        LIMIT $limit";

sc_exec_sql($sql_programadas_log);

$fecha_programadas_log  = date("Y-m-d H:i:s");
$filas_programadas_log  = (int) $this->Db->Affected_Rows();
$log_programadas_log    = "[$fecha_programadas_log] cola_tareas_programadas_log -> Registros Eliminados: $filas_programadas_log (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_programadas_log, FILE_APPEND);

$bg_programadas_log     = ($filas_programadas_log > 0) ? "#dcfce7" : "#f1f5f9";
$color_programadas_log  = ($filas_programadas_log > 0) ? "#166534" : "#475569";
$estado_programadas_log = ($filas_programadas_log > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 12. DEPURACIÓN: logs_router_err
// ==========================================
$sql_router_err = "DELETE FROM logs_router_err
                   WHERE fecha IS NOT NULL
                     AND fecha < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                   LIMIT $limit";

sc_exec_sql($sql_router_err);

$fecha_router_err  = date("Y-m-d H:i:s");
$filas_router_err  = (int) $this->Db->Affected_Rows();
$log_router_err    = "[$fecha_router_err] logs_router_err -> Registros Eliminados: $filas_router_err (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_router_err, FILE_APPEND);

$bg_router_err     = ($filas_router_err > 0) ? "#dcfce7" : "#f1f5f9";
$color_router_err  = ($filas_router_err > 0) ? "#166534" : "#475569";
$estado_router_err = ($filas_router_err > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 13. DEPURACIÓN: logs_servicio_cliente
// ==========================================
$sql_serv_cli = "DELETE FROM logs_servicio_cliente
                 WHERE fecha_hora_auditoria IS NOT NULL
                   AND fecha_hora_auditoria < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                 LIMIT $limit";

sc_exec_sql($sql_serv_cli);

$fecha_serv_cli  = date("Y-m-d H:i:s");
$filas_serv_cli  = (int) $this->Db->Affected_Rows();
$log_serv_cli    = "[$fecha_serv_cli] logs_servicio_cliente -> Registros Eliminados: $filas_serv_cli (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_serv_cli, FILE_APPEND);

$bg_serv_cli     = ($filas_serv_cli > 0) ? "#dcfce7" : "#f1f5f9";
$color_serv_cli  = ($filas_serv_cli > 0) ? "#166534" : "#475569";
$estado_serv_cli = ($filas_serv_cli > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 14. DEPURACIÓN: logs_tareas
// ==========================================
$sql_logs_tareas = "DELETE FROM logs_tareas
                    WHERE fecha_hora_tarea IS NOT NULL
                      AND fecha_hora_tarea < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
                    LIMIT $limit";

sc_exec_sql($sql_logs_tareas);

$fecha_logs_tareas  = date("Y-m-d H:i:s");
$filas_logs_tareas  = (int) $this->Db->Affected_Rows();
$log_logs_tareas    = "[$fecha_logs_tareas] logs_tareas -> Registros Eliminados: $filas_logs_tareas (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_logs_tareas, FILE_APPEND);

$bg_logs_tareas     = ($filas_logs_tareas > 0) ? "#dcfce7" : "#f1f5f9";
$color_logs_tareas  = ($filas_logs_tareas > 0) ? "#166534" : "#475569";
$estado_logs_tareas = ($filas_logs_tareas > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

// ==========================================
// 15. DEPURACIÓN: sc_log_modulos
// ==========================================
$sql_sc_log = "DELETE FROM sc_log_modulos
               WHERE inserted_date IS NOT NULL
                 AND inserted_date < DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
               LIMIT $limit";

sc_exec_sql($sql_sc_log);

$fecha_sc_log  = date("Y-m-d H:i:s");
$filas_sc_log  = (int) $this->Db->Affected_Rows();
$log_sc_log    = "[$fecha_sc_log] sc_log_modulos -> Registros Eliminados: $filas_sc_log (Meses Hacia Atras: $meses, limit: $limit)" . PHP_EOL;
file_put_contents($archivo_log, $log_sc_log, FILE_APPEND);

$bg_sc_log     = ($filas_sc_log > 0) ? "#dcfce7" : "#f1f5f9";
$color_sc_log  = ($filas_sc_log > 0) ? "#166534" : "#475569";
$estado_sc_log = ($filas_sc_log > 0) ? "Depuración ejecutada" : "Sin registros para eliminar";

$total_eliminados = $filas_tareas
                  + $filas_analisis
                  + $filas_mikrotik
                  + $filas_bancos
                  + $filas_whatsapp
                  + $filas_catv
                  + $filas_thk
                  + $filas_email
                  + $filas_sms
                  + $filas_dashboard
                  + $filas_programadas_log
                  + $filas_router_err
                  + $filas_serv_cli
                  + $filas_logs_tareas
                  + $filas_sc_log;

// ==========================================
// 20. LOG VISUAL EN TABLA HTML
// ==========================================
echo "
<div style='font-family: Segoe UI, Tahoma, sans-serif; max-width: 880px; margin: 20px auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06);'>
    <div style='background: #1e293b; color: #ffffff; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;'>
        <span style='font-size: 15px; font-weight: 700;'>Log de Depuración - Tablas de Colas</span>
        <span style='background: #0ea5e9; color: #ffffff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px;'>PROCESADO</span>
    </div>

    <table style='width: 100%; border-collapse: collapse; font-size: 13px;'>
        <thead>
            <tr style='background: #f8fafc; color: #475569; text-align: left; border-bottom: 2px solid #e2e8f0;'>
                <th style='padding: 11px 14px;'>Fecha y Hora</th>
                <th style='padding: 11px 14px;'>Tabla</th>
                <th style='padding: 11px 14px; text-align: center;'>Registros Eliminados</th>
                <th style='padding: 11px 14px; text-align: center;'>Meses Atrás</th>
                <th style='padding: 11px 14px; text-align: center;'>Límite</th>
                <th style='padding: 11px 14px;'>Estado</th>
            </tr>
        </thead>
        <tbody>
            <tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_tareas</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_tareas</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_tareas; color: $color_tareas; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_tareas
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_tareas;'>$estado_tareas</td>
            </tr>

            <tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_analisis</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_analisis</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_analisis; color: $color_analisis; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_analisis
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_analisis;'>$estado_analisis</td>
            </tr>
						
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_mikrotik</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_mikrotik</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_mikrotik; color: $color_mikrotik; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_mikrotik
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_mikrotik;'>$estado_mikrotik</td>
            </tr>		
			
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_bancos</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_transacciones_bancos</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_bancos; color: $color_bancos; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_bancos
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_bancos;'>$estado_bancos</td>
            </tr>		
			
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_whatsapp</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_mensajes_whatsapp</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_whatsapp; color: $color_whatsapp; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_whatsapp
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_whatsapp;'>$estado_whatsapp</td>
            </tr>		
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_catv</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_catv</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_catv; color: $color_catv; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_catv
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_catv;'>$estado_catv</td>
            </tr>		
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_thk</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_documentos_THK</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_thk; color: $color_thk; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_thk
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_thk;'>$estado_thk</td>
            </tr>				
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_email</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_mensajes_email</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_email; color: $color_email; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_email
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_email;'>$estado_email</td>
            </tr>	
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_sms</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_mensajes_sms</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_sms; color: $color_sms; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_sms
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_sms;'>$estado_sms</td>
            </tr>							
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_dashboard</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_tareas_dashboard</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_dashboard; color: $color_dashboard; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_dashboard
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_dashboard;'>$estado_dashboard</td>
            </tr>	
			
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_programadas_log</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>cola_tareas_programadas_log</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_programadas_log; color: $color_programadas_log; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_programadas_log
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_programadas_log;'>$estado_programadas_log</td>
            </tr>
			
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_router_err</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>logs_router_err</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_router_err; color: $color_router_err; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_router_err
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_router_err;'>$estado_router_err</td>
            </tr>
			
			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_serv_cli</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>logs_servicio_cliente</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_serv_cli; color: $color_serv_cli; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_serv_cli
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_serv_cli;'>$estado_serv_cli</td>
            </tr>

			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_logs_tareas</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>logs_tareas</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_logs_tareas; color: $color_logs_tareas; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_logs_tareas
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_logs_tareas;'>$estado_logs_tareas</td>
            </tr>

			<tr style='border-bottom: 1px solid #f1f5f9; color: #1e293b;'>
                <td style='padding: 12px 14px; font-weight: 600;'>$fecha_sc_log</td>
                <td style='padding: 12px 14px;'><code style='background:#f1f5f9; padding:3px 6px; border-radius:4px; color:#0f172a;'>sc_log_modulos</code></td>
                <td style='padding: 12px 14px; text-align: center;'>
                    <span style='background: $bg_sc_log; color: $color_sc_log; font-weight: 700; padding: 4px 12px; border-radius: 14px; display: inline-block;'>
                        $filas_sc_log
                    </span>
                </td>
                <td style='padding: 12px 14px; text-align: center;'>$meses</td>
                <td style='padding: 12px 14px; text-align: center;'>$limit</td>
                <td style='padding: 12px 14px; font-weight: 600; color: $color_sc_log;'>$estado_sc_log</td>
            </tr>

        </tbody>
    </table>

    <div style='background: #f8fafc; color: #64748b; font-size: 11px; padding: 10px 14px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between;'>
        <span>Archivo log guardado en: <strong>depuracion_colas.log</strong></span>
        <span>Total eliminados en esta ejecución: <strong style='color:#0f172a;'>$total_eliminados</strong></span>
    </div>
</div>
";
?>