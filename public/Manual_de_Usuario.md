# Manual de Usuario: LumiLang Compiler

Bienvenido a **LumiLang**, el lenguaje de programación diseñado para programar y controlar las rutinas, movimientos y expresiones de **Lumi**. Este manual está pensado para que cualquier persona pueda escribir su primer programa sin necesidad de experiencia previa.

---

## 1. ¿Qué es LumiLang y cómo funciona?

**LumiLang** es un lenguaje secuencial basado en texto plano con instrucciones claras en español. El compilador lee tu código de arriba hacia abajo, línea por línea, realizando dos verificaciones automáticas:

1. **Análisis Léxico:** Identifica cada palabra y símbolo (palabras reservadas, expresiones, cadenas y comentarios) y los clasifica en la tabla de tokens indicando su línea exacta.
2. **Análisis Sintáctico:** Verifica que las instrucciones estén bien escritas y en el orden correcto. Si detecta un error, te indica el código de error, la línea exacta y la resalta en rojo dentro del editor.

---

## 2. Reglas básicas antes de empezar

Para que tu programa compile sin errores a la primera, respeta estas 4 reglas fundamentales:

1. **Espacio obligatorio entre la instrucción y el parámetro:** Siempre deja un espacio entre el nombre de la instrucción y el paréntesis.
   * Correcto: `Avanzar (10)`
   * Incorrecto: `Avanzar(10)`
2. **Mayúsculas y minúsculas importan:** Escribe las instrucciones exactamente como aparecen en el catálogo (por ejemplo, `GirarIzq`, no `girarizq`).
3. **Tipos de parámetros permitidos:**
   * **Expresión `(valor)`:** Acepta números enteros como `(10)` o nombres de variables como `(Pasos10)` o `(tiempo)`.
   * **Cadena `("texto")`:** Texto entre comillas dobles dentro de paréntesis, sin espacios internos. Ejemplo: `("feliz")`.
   * **Expresión de comparación `(a>b)`:** Compara dos valores sin espacios internos usando `>`, `<`, `==`, `>=` o `<=`. Ejemplo: `(x>15)` o `(contador==10)`.
4. **Comentarios con `$$`:** Todo lo que escribas después de `$$` en una línea es una nota personal. Puedes usar espacios libremente y el compilador la ignorará al revisar errores.
   * Ejemplo: `$$ Esta seccion inicia la rutina de saludo`

---

## 3. Catálogo de Instrucciones

### Movimiento y Desplazamiento

| Instrucción | Parámetro | ¿Qué hace Lumi? |
| --- | --- | --- |
| **`Avanzar (valor)`** | Expresión (número o variable) | Mueve al robot hacia adelante la cantidad indicada. |
| **`Retroceder (valor)`** | Expresión (número o variable) | Mueve al robot hacia atrás la cantidad indicada. |
| **`GirarIzq (valor)`** | Expresión (número o variable) | Gira al robot hacia la izquierda (por ejemplo, grados o tiempo). |
| **`GirarDer (valor)`** | Expresión (número o variable) | Gira al robot hacia la derecha. |
| **`Detener (valor)`** | Expresión o vacío al final | Detiene los motores del robot. Se recomienda usar `Detener (0)`. |

### Brazos, Expresiones y Audio

| Instrucción | Parámetro | ¿Qué hace Lumi? |
| --- | --- | --- |
| **`BrazoIzq (valor)`** | Expresión (número o variable) | Mueve el brazo izquierdo a la posición o ángulo indicado. |
| **`BrazoDer (valor)`** | Expresión (número o variable) | Mueve el brazo derecho a la posición o ángulo indicado. |
| **`Cara ("texto")`** | Cadena de texto | Cambia la expresión facial en la pantalla OLED (ej. `("feliz")`, `("enojado")`). |
| **`Hablar (valor)`** | Expresión (número o variable) | Reproduce la pista de audio o frase correspondiente al número o variable indicada. |
| **`Esperar (valor)`** | Expresión (número o variable) | Mantiene al robot en pausa antes de pasar a la siguiente instrucción. |

---

## 4. Estructuras de Control

### A. Condicional: `Si`

Permite ejecutar una instrucción únicamente cuando se cumple una comparación. Debe llevar una **expresión de comparación** seguida inmediatamente de una **instrucción válida**:

```text
Si (x>15) Avanzar (5)

 ### B. Ciclos: Repetir y DejarRepetir

Permite repetir un bloque de instrucciones varias veces sin escribirlas de nuevo. Siempre debe incluir el número de repeticiones, al menos una instrucción dentro y cerrarse obligatoriamente con DejarRepetir:

    Repetir (3)
        Avanzar (10)
        Esperar (2)
    DejarRepetir

    5. Guía Rápida de Errores Sintácticos
Si el compilador marca una línea en rojo, consulta el código en la caja de errores:

Código,	Causa del error,	Ejemplo de corrección
ES001	Falta una expresión (valor) después de una instrucción de movimiento, brazo, espera o habla.	Avanzar (10)
ES003	Detener recibió un parámetro no válido.	Detener (0)
ES004	Cara esperaba una cadena entre comillas y paréntesis.	Cara ("feliz")
ES004	Cara esperaba una cadena entre comillas y paréntesis.	Cara ("feliz")
ES005	Después de Si falta una expresión de comparación.	Si (x>10) Avanzar (5)
ES006	Después de la condición del Si falta una instrucción a ejecutar.	Si (x==10) Hablar (1)
ES007	Después de Repetir falta la expresión que indica cuántas veces repetir.	Repetir (3)
ES008	El ciclo Repetir no tiene ninguna instrucción adentro.	Agregar al menos una instrucción como Avanzar (5)
ES009	Se abrió un Repetir, pero faltó cerrarlo con DejarRepetir.	Agregar DejarRepetir al final del bloque


6. Ejemplo Completo de Programa
Copia y pega este código en el editor de LumiLang para probar todas las funciones del compilador sin errores:

$$ Rutina de demostracion - LumiLang  $$
1. Saludo inicial
Cara ("feliz")
BrazoDer (90)
Hablar (1)
Esperar (2)

$$ 2. Recorrido basico usando numeros y variables Avanzar (Pasos10) GirarIzq (90) Retroceder (5) GirarDer (90)  $$
3. Decision con condicional
Si (x>15) Avanzar (5)

$$ 4. Repeticion de movimientos Repetir (3) BrazoIzq (45) Esperar (1) DejarRepetir  $$
5. Fin de rutina
Detener (0)



