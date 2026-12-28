# uo-proveedores (tienda.ultraofertas.mx)
Plugin propio para importar, poner precio, vigilar y pedir productos de AliExpress (API oficial) y Dropi. Panel: /panel-proveedores/ (solo administradores). Escotilla: opción `uop_off` = 1.
- `reglas.php` precio por calculadora o por rangos. `aliexpress.php` firma, permiso y lectura. `dropi.php` lectura y cotización. `importa.php` bandeja, alta y cambio de proveedor. `sincroniza.php` revisión por tandas cada 15 min. `compra.php` compra automática y guías. `pantalla.php` panel.
- Compra automática: usa el interruptor `compra_auto` y `tope_dia` de `uog_cfg`; el techo duro es `UOP_TOPE` (1500). No se usa la meta `_dropi_product`: así el camino viejo de uo-gestion nunca compra.
- La marca `uop_int_<pedido>` se pone antes de pedir y solo se quita si Dropi rechazó de forma clara.
- `pruebas/prueba-simulada.php`: 45 casos con proveedor, pago y correo simulados; borra lo que crea.
