# Arithmetic CLI Menu

Actividad 1 para la asignatura de **Web Development Server-Side**.

<p align="center">
  <img src="image.png" alt="Vista previa del formulario" width="600">
</p>

## 🚀 Descripción

Este proyecto consiste en una herramienta de línea de comandos (CLI) escrita en **PHP** que permite realizar las cuatro operaciones matemáticas básicas (suma, resta, multiplicación y división) a través de un menú interactivo.

## 🛠️ Tecnologías y Estándares

- **PHP 8.5+** (Testeado en 8.5.2)
- **Composer 2.x**
- **PHPUnit 10.5+**
- **POO** (Programación Orientada a Objetos)
- **PSR-4** (Autoloading)
- **Clean Code** principles

## ✅ Requisitos del Sistema

### PHP Extensions necesarias
Antes de instalar, verificá que tengas estas extensiones habilitadas:

```bash
# Verificar extensiones
php -m | grep -E "(curl|dom|intl)"

# Si faltan, instalar:
# Debian/Ubuntu
sudo apt update
sudo apt install php8.5-curl php8.5-dom php8.5-intl

# Verificar después de instalar
php -r "echo 'CURL: ' . (extension_loaded('curl') ? '✓' : '✗') . \"\n\"; echo 'DOM: ' . (extension_loaded('dom') ? '✓' : '✗') . \"\n\"; echo 'INTL: ' . (extension_loaded('intl') ? '✓' : '✗') . \"\n\";"
```

### Versiones recomendadas
- **PHP**: 8.5.2+ 
- **Composer**: 2.7+
- **PHPUnit**: 10.5+

## 💻 Instalación y Uso

1. **Clonar el repositorio:**
   ```bash
   git clone <url-repo>
   cd php-calc-menu
   ```

2. **Instalar dependencias:**
   ```bash
   composer install
   ```

3. **Ejecutar tests (opcional):**
   ```bash
   composer test
   ```

4. **Iniciar la aplicación:**
   ```bash
   php main.php
   ```

## 🎯 Funcionalidades

El menú ofrece las siguientes opciones:
1. **Sumar** dos números
2. **Restar** dos números  
3. **Multiplicar** dos números
4. **Dividir** dos números (con manejo de división por cero)
5. **Salir** del programa

## 🧪 Testing

El proyecto incluye tests automatizados con PHPUnit:

```bash
# Ejecutar todos los tests
composer test

# O ejecutar directamente
vendor/bin/phpunit tests
```

### Tests cubren:
- Operación de suma
- Operación de multiplicación
- Manejo de excepción en división por cero

## 📁 Estructura del Proyecto

```
src/
├── Operations.php    # Lógica de operaciones matemáticas
└── Menu.php         # Interfaz CLI y menú interactivo

tests/
└── OperationsTest.php # Tests automatizados

main.php             # Punto de entrada
composer.json        # Configuración de dependencias
README.md           # Documentación
```

## 🐛 Solución de Problemas

### Problemas comunes:

**1. Error: "Class Normalizer not found"**
```bash
# Solución: Habilitar extensión intl
sudo apt install php8.5-intl
# Editar /etc/php/8.5/cli/php.ini y descomentar:
# extension=intl
```

**2. Error: "ext-dom is missing"**
```bash
# Solución: Instalar extensión DOM
sudo apt install php8.5-dom
```

**3. Error: "Unable to load dynamic library"**
```bash
# Verificar versión de PHP y extensiones correctas
php --version
ls -la /usr/lib/php/$(php -r 'echo phpversion();' | cut -d. -f1,2 | tr -d .)/
```

**4. Composer funciona lento**
```bash
# Solución: Habilitar curl para mejor performance
sudo apt install php8.5-curl
```

## 🔧 Desarrollo

Para añadir nuevas operaciones:

1. Modificar `src/Operations.php` agregando el nuevo método
2. Actualizar `src/Menu.php` para incluir la opción en el menú
3. Agregar tests correspondientes en `tests/OperationsTest.php`

Ejemplo:
```php
// En Operations.php
public function power(float $base, float $exponent): float
{
    return pow($base, $exponent);
}
```
