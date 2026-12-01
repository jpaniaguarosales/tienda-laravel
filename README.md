# 👕 La Tienda del Viaje de Estudios

Aplicación web desarrollada en **Laravel** para gestionar los encargos de camisetas del viaje de estudios. Permite consultar las tarifas vigentes y realizar pedidos individuales con validación estricta en servidor y gestión temporal mediante sesiones.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![Sin Base de Datos](https://img.shields.io/badge/Almacenamiento-Sesiones-blue)

---

## 📋 Características principales

* **Consulta de tarifas (`GET /tarifas`):** Muestra los precios por talla formateados en euros y especifica los colores disponibles (`azul`, `verde` y `negro`), sin recargos por color.
* **Catálogo centralizado (`App\Classes\Tarifas`):** Clase estática única que actúa como fuente de verdad para tallas, colores y precios unitarios en toda la aplicación.
* **Formulario de encargo (`GET /encargo` y `POST /encargo`):**
  * Validación estricta de talla (`S`, `M`, `L`, `XL` en mayúsculas), color (`azul`, `verde`, `negro` en minúsculas) y cantidad (número entero entre `1` y `4`).
  * Conservación de datos introducidos (`old()`) y mensajes de error individuales junto a cada campo.
  * Protección CSRF activa y cálculo de precio exclusivo en servidor.
* **Confirmación segura (`GET /encargo/ok`):**
  * Implementación del patrón **PRG** (*Post/Redirect/Get*) para evitar envíos duplicados al recargar la página.
  * Persistencia temporal en sesión del navegador (`SESSION_EXPIRE_ON_CLOSE=true`): el encargo se olvida automáticamente al cerrar el navegador y redirige al formulario si se intenta acceder sin un pedido activo.

---

## 💰 Tabla de Tarifas

| Talla | Precio Unitario | Colores disponibles |
| :---: | :---: | :---: |
| **S** | 8,00 € | azul, verde, negro |
| **M** | 8,00 € | azul, verde, negro |
| **L** | 9,00 € | azul, verde, negro |
| **XL** | 10,00 € | azul, verde, negro |

---

## 🛣️ Rutas de la aplicación

| Método | URI | Nombre de ruta | Controlador | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | — | — | Redirige a `/tarifas` |
| `GET` | `/tarifas` | `tarifas` | `TarifasController@index` | Muestra el listado de tallas, precios y colores |
| `GET` | `/encargo` | `encargo.crear` | `EncargoController@crear` | Muestra el formulario de pedido |
| `POST` | `/encargo` | `encargo.guardar` | `EncargoController@guardar` | Valida el encargo, calcula la base y guarda en sesión |
| `GET` | `/encargo/ok` | `encargo.ok` | `EncargoController@ok` | Muestra el resumen del pedido confirmado |

---

## 📂 Estructura clave del proyecto

```text
C:\viaje
├── app/
│   ├── Classes/
│   │   └── Tarifas.php                # Clase estática con tallas, colores y precios
│   └── Http/Controllers/
│       ├── TarifasController.php      # Lógica de visualización de tarifas
│       └── EncargoController.php      # Validación, cálculo y confirmación de encargos
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php              # Plantilla base con identidad visual propia
│   ├── tarifas.blade.php              # Vista de tarifas
│   └── encargo/
│       ├── crear.blade.php            # Formulario de encargo con manejo de errores
│       └── ok.blade.php               # Pantalla de confirmación del pedido
└── routes/
    └── web.php                        # Definición de rutas con nombres
