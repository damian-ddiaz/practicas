/* 1 desactivar todos los productos a nivel nacional no matriz que tengan stock 0 en sucursales (no activo fijo). */
SELECT 
    ip.estatus_productos,
    ip.id_productos,
    ip.codigo_productos, 
    ip.nombre_productos, 
    ip.marca_productos, 
    ip.estatus_productos, 
    ip.codigo_grupo_productos,
    ig.nombre_grupo,
    ip.codigo_subgrupo_productos,
    ip.manejaser_productos, 
    ip.codigo_tiposerv_productos,
    itp.nombre_tipo_productos,
    ip.producto_matriz, 
    ips.codigo_almacen, 
    ia.nombre_almacen,
    ips.stock,
    ip.empresa, 
    ip.sucursal 
FROM inventario_productos ip 
INNER JOIN inventario_productos_stock ips ON ips.codigo_producto = ip.codigo_productos
INNER JOIN inventario_almacen ia ON ia.codigo_almacen = ips.codigo_almacen
INNER JOIN inventario_grupo ig ON ig.codigo_grupo = ip.codigo_grupo_productos
INNER JOIN inventario_subgrupo isg ON isg.codigo_subgrupo = ip.codigo_subgrupo_productos
AND isg.codigo_grupo = ig.codigo_grupo
INNER JOIN inventario_tipo_productos itp ON itp.codigo_tipo_productos = ip.codigo_tiposerv_productos
WHERE ip.empresa = 'tecnoven' 
  AND ips.empresa = ip.empresa AND ips.sucursal = ip.sucursal
  AND ia.empresa = ips.empresa AND ia.sucursal = ips.sucursal
  AND ig.empresa =  ip.empresa AND ig.sucursal = ip.sucursal
  AND isg.empresa =  ip.empresa AND isg.sucursal = ip.sucursal
  AND itp.empresa =  ip.empresa AND itp.sucursal = ip.sucursal
  AND ia.activo_fijo_almacen = 'NO'
  AND (CHAR_LENGTH(ip.codigo_productos) <= 5  -- <--- FILTRO AGREGADO
  OR ip.codigo_productos = 'FD511GX'
  OR ip.codigo_productos = 'FD514GSIB'
  OR ip.codigo_productos = 'PWR-HSE-1000W'
  OR ip.codigo_productos = 'ROUTER-AGNET-EC220'
  OR ip.codigo_productos = 'SW-5500G-48P'
  OR ip.codigo_productos = 'SW-MERC-8P10-100'
  OR ip.codigo_productos = 'V-BALUM')
HAVING ips.stock > 0
ORDER BY ip.codigo_productos

UPDATE inventario_productos ip
INNER JOIN inventario_productos_stock ips 
    ON ips.codigo_producto = ip.codigo_productos 
    AND ips.empresa = ip.empresa 
    AND ips.sucursal = ip.sucursal
INNER JOIN inventario_almacen ia 
    ON ia.codigo_almacen = ips.codigo_almacen 
    AND ia.empresa = ips.empresa 
    AND ia.sucursal = ips.sucursal
INNER JOIN inventario_grupo ig 
    ON ig.codigo_grupo = ip.codigo_grupo_productos 
    AND ig.empresa = ip.empresa 
    AND ig.sucursal = ip.sucursal
INNER JOIN inventario_subgrupo isg 
    ON isg.codigo_subgrupo = ip.codigo_subgrupo_productos
    AND isg.codigo_grupo = ig.codigo_grupo
    AND isg.empresa = ip.empresa 
    AND isg.sucursal = ip.sucursal
INNER JOIN inventario_tipo_productos itp 
    ON itp.codigo_tipo_productos = ip.codigo_tiposerv_productos
    AND itp.empresa = ip.empresa 
    AND itp.sucursal = ip.sucursal
SET ip.estatus_productos = 'N'
WHERE ip.empresa = 'tecnoven'
  AND ia.activo_fijo_almacen = 'NO'
  AND ips.stock > 0
  AND (CHAR_LENGTH(ip.codigo_productos) <= 5
       OR ip.codigo_productos IN ('FD511GX', 'FD514GSIB', 'PWR-HSE-1000W', 'ROUTER-AGNET-EC220', 'SW-5500G-48P', 'SW-MERC-8P10-100', 'V-BALUM'));