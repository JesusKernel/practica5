# Documentación Técnica - Práctica 5

## Formulario A

### Campos
- nombre, apellido, edad, dirección, teléfono, email (todos obligatorios)
- género (masculino/femenino/otro)
- idiomas (español, inglés, francés, alemán, italiano)

### Validaciones
- Campos requeridos (required)
- Email con validación automática

### Procesamiento
- POST: datos ocultos en la petición
- GET: datos visibles en la URL
- PHP muestra datos recibidos

## Formulario B

### Campos
- selector solo de archivos .txt

### Procesamiento
- Sube archivos a carpeta uploads/
- Muestra contenido en la página
- Valida que sea archivo .txt

## Configuración del Servidor
- **Servidor**: NGINX 1.24.0
- **PHP**: 8.3 con PHP-FPM
- **Raíz web**: `/var/www/html/`
- **Acceso**: HTTP (sin redirección HTTPS configurada)

## URLs de acceso
- Formulario A (POST): `http://192.168.18.34/practica5/formularioA.html`
- Formulario A (GET): `http://192.168.18.34/practica5/formularioA-get.html`
- Formulario B (Subir archivos): `http://192.168.18.34/practica5/formularioB.html`

**Nota**: Los formularios deben accederse via HTTP usando la IP del servidor
