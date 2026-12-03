# Sistema de Facturación y Control de Inventarios - Botica

Proyecto Aplicativo Integrador desarrollado en **Laravel** y **MySQL (XAMPP)** para la Unidad Didáctica de **Desarrollo Web Integrado** (Módulo: Programación de Sistemas de Información) — **IESTP "Pedro P. Díaz"**.

## Integrantes del Equipo
* **Alarcón Correa, Adrián Gustavo** *(Líder de grupo)*
* **Ticona Coaquira, Deivys Ludwing**
* **Quispe Silvana, Andree**

## Arquitectura y Base de Datos
El sistema implementa el Diagrama Entidad-Relación (DER) de **10 tablas** con integridad referencial, manejo de claves primarias no autoincrementales y claves compuestas:
* **Catálogos:** `tipo_de_documento`, `ciudad`, `tipo_articulo`, `forma_de_pago`
* **Entidades principales:** `cliente`, `proveedor`, `articulo`
* **Operaciones transaccionales:** `factura`, `detalle_factura`, `devolucion`

### Funcionalidades Principales
1. **Gestión de Clientes y Proveedores:** Registro, listado, edición y búsqueda rápida.
2. **Control de Inventario (Artículos):** Registro de productos farmacéuticos/botica, precios de costo/venta, actualización de stock y alertas de reposición.
3. **Facturación:** Generación de comprobantes con cálculo automático de subtotal, IVA y total, validando existencias y descontando stock mediante transacciones (`DB::transaction`).
4. **Devoluciones:** Registro de devoluciones parciales o totales con reintegro automático de unidades al inventario.
5. **Consultas:** Reportes filtrados de ventas, inventario y movimientos.

## Guía de Instalación y Ejecución Local

1. **Requisitos previos:** XAMPP (PHP >= 8.2 y MySQL), Composer y Node.js LTS.
2. **Clonar el repositorio e ingresar al proyecto:**
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd farmacia