# Tienda: vendedores, pedidos y cobro (28 dic 2026)

Plugin propio uo-gestion 1.0.0 en tienda/wp-content/plugins/uo-gestion (escotilla: opción uog_off=1). Repo: snippets/tienda-gestion/. Respaldos en respaldos-tienda/ del servidor.

## Qué hay
- /vende/: solicitud en 5 pasos, correo confirmado, fotos fuera de lo público, señales de riesgo, aprobación a mano. Registro directo de Dokan cerrado.
- Vendedor a prueba con límites, productos revisados (también si cambia precio o nombre), dinero retenido hasta la entrega, reportes, reputación real, mensajes con datos de contacto tapados, vacaciones, suspensión, bitácora.
- /rastrear-pedido/ para el cliente.
- /panel-tienda/ (solo administrador): Hoy, Pedidos, Vendedores, Dinero, Productos, Devoluciones, Mensajes, Ajustes. Enlazado desde admin.ultraofertas.mx (snippet 796, tarjeta Tienda).
- Zona de envío México con uomk2_envio. Cron del sistema cada 15 min (marca tienda-cron).

## Candado del envío (flete)
Los 46 productos de Dropi se publicaron con envío 0 en su precio. Ajustes tiene el campo «Envío que te cobra el proveedor» (uotx_cfg.envio): recalcula los que no tienen _uotx_envio. Sin ese dato, un producto con _uot_prov no se puede comprar cuando el cobro esté encendido. Probado en simulación.

## Apagado hasta que Sergio decida
Compra automática al proveedor (tope 0), retiros y datos bancarios (uog_retiros), comisión por venta (sin definir, hoy 0).

## Mercado Pago
Sin llaves y pasarelas apagadas. Recomendado: vincular desde el plugin, que genera su propia aplicación; así no se mezcla con la app antigua «vanymart» (renombrada UltraOfertas). Esa app serviría si las dos llaves de producción salen de la misma aplicación. La documentación no exige una app por tienda; avisa que borrar una app corta sus cobros.

## Pruebas
Recorrido completo con datos de prueba, ya borrados. No probado: correos reales, subir fotos desde el teléfono, pago real o de prueba.

## Aviso para otras sesiones
Guardar un snippet ACTIVO con Code_Snippets\save_snippet desde wp-cli/PHP lo APAGA («No se puede redeclarar la función»). Le pasó al 796: Centro de mando apagado unos dos minutos, reactivado y comprobado. Revisar «active» en la base después de guardar así.
Ademas, el proyecto de claude.ai esta lleno: no acepta documentos nuevos (28 dic).

## No está (frente a Dokan Pro)
Reparto automático del pago entre vendedores, avisos por SMS, rastreo automático con paqueterías.
