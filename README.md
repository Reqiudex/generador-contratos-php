# Generador de contratos de alquiler (PHP)

Herramienta interna que hice en **junio de 2025** para **Cherry Tech** (Santa Cruz, Bolivia): un formulario web que llena una plantilla de contrato de alquiler de camioneta y la descarga lista para imprimir en Word.

> Proyecto **terminado y archivado**. Se reemplazó en 2026 por el sistema de Cherry Tech (contratos .docx/PDF, alquileres sin cruces, cobros y servicio técnico). Se publica como parte de mi portafolio.

## Qué hace
- Formulario con cliente, C.I./NIT, dirección, monto, garantía y fechas.
- Calcula el plazo del alquiler (años, meses o días).
- Escribe el monto **en letras** en español («un mil doscientos bolivianos»).
- Reemplaza los campos `{NOMBRE_CLIENTE}`, `{CI}`, `{MONTO}`, `{MONTO_LETRAS}`, `{TIEMPO}`, etc. en una plantilla XML de Word 2003 y descarga el `.doc`.

## Cómo correrlo
```bash
php -S localhost:8000
```
Abrir http://localhost:8000, llenar el formulario y descargar el contrato.

## Notas
- Los datos reales del arrendador y del vehículo se reemplazaron por campos de ejemplo (`{NOMBRE_ARRENDADOR}`, `{PLACA}`, `{CHASIS}`…).
- Es una versión antigua: no escapa los datos del formulario antes de insertarlos en el XML. Para uso real usar el sistema nuevo.

**Autor:** Luciano Ortube Flores — [CERICE 360](https://cerice360.com)
