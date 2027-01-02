
# Calculadora de Préstamos PHP

## Descripción del proyecto

La Calculadora de Préstamos es una aplicación web desarrollada en PHP utilizando Programación Orientada a Objetos (POO). Su finalidad es facilitar el cálculo de los intereses, el monto total a pagar y la cuota mensual aproximada de un préstamo.

El sistema cuenta con una interfaz sencilla, amigable y adaptable a diferentes dispositivos, permitiendo que los usuarios realicen cálculos de manera rápida.

## Tecnologías utilizadas

- PHP
- HTML5
- CSS3
- XAMPP
- Visual Studio Code
- GitHub
- InfinityFree

## Funcionalidades principales

- Ingreso del monto del préstamo.
- Ingreso de la tasa de interés anual.
- Ingreso del plazo en meses.
- Cálculo del interés simple generado.
- Cálculo del monto total a pagar.
- Cálculo de la cuota mensual aproximada.
- Validación de los datos ingresados.
- Interfaz web adaptable a diferentes dispositivos.

## Programación Orientada a Objetos

El proyecto utiliza una clase denominada Prestamo, que permite separar la lógica del negocio de la interfaz de usuario.

### Atributos privados

- monto
- tasaInteres
- plazo

### Métodos públicos

- __construct()
- calcularInteres()
- calcularTotalPagar()
- calcularCuotaMensual()
- obtenerResumen()

Se aplican conceptos de clases, objetos, encapsulamiento, constructores y métodos públicos.

## Fórmulas utilizadas

Interés simple:

I = Capital × (Tasa anual / 100) × (Plazo en meses / 12)

Total a pagar:

Total = Capital + Interés

Cuota mensual:

Cuota = Total / Plazo en meses

## Estructura del proyecto

```text
calculadora-prestamos-php/
├── clases/
│   └── Prestamo.php
├── css/
│   └── estilos.css
├── index.php
└── README.md
```

## Ejemplo de funcionamiento

| Concepto | Valor |
|---|---:|
| Monto solicitado | $1,000.00 |
| Tasa de interés anual | 16% |
| Plazo | 12 meses |
| Interés generado | $160.00 |
| Total a pagar | $1,160.00 |
| Cuota mensual aproximada | $96.67 |

Los cálculos son referenciales y se realizan mediante interés simple.

## Instalación y ejecución local

1. Descargar o clonar el repositorio.
2. Instalar XAMPP.
3. Copiar el proyecto en la carpeta htdocs.
4. Nombrar la carpeta calculadora_prestamos.
5. Iniciar Apache desde XAMPP.
6. Abrir la siguiente dirección en el navegador:

http://localhost/calculadora_prestamos/index.php

## Aplicación publicada

El proyecto se encuentra alojado en InfinityFree y puede consultarse en el siguiente enlace:

https://calculadoraprestamos.free.je/

## Conclusión

El desarrollo de esta aplicación permitió fortalecer mis conocimientos sobre Programación Orientada a Objetos en PHP, validación de formularios, diseño de interfaces web y publicación de aplicaciones en un servidor de alojamiento gratuito.

Además, pude aplicar los conocimientos adquiridos durante la asignatura mediante una solución práctica y funcional.

## Autor

- Rubén Verdezoto
- Universidad Técnica Particular de Loja (UTPL)
- Carrera: Ingeniería en Tecnologías de la Información

Proyecto desarrollado con fines académicos.
