<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class compiladorController extends Controller
{
    public function Lexico(Request $r)
    {
        $tabla = collect();
        $codigo = $r->input('txtCodigo');
        
        if ($codigo) {
            $lineas = explode("\n", $codigo);
            $numeroDeToken = 1; 
            
            for ($l = 0; $l < count($lineas); $l++) {
                $lineaActual = trim($lineas[$l]);
                if ($lineaActual == "") continue;
                
                preg_match_all('/\$\$.*|[^\s]+/', $lineaActual, $matches);
                $tokens = $matches[0];
                
                for($i=0; $i < count($tokens); $i++){
                    $tipo = $this->Reservadas($tokens[$i]);
                    if($tipo == "") $tipo = $this->Identificadores($tokens[$i]); 
                    if($tipo == "") $tipo = $this->Expresiones($tokens[$i]);
                    if($tipo == "") $tipo = $this->Cadenas($tokens[$i]);
                    if($tipo == "") $tipo = $this->Comentarios($tokens[$i]); 
                    if($tipo == "") $tipo = "No identificado";        

                    $tabla->push([
                        "No" => $numeroDeToken++,
                        "Token" => $tokens[$i],
                        "Tipo" => $tipo,
                        "Linea" => $l + 1 
                    ]);
                }
            }
        }
        
        $tablaParaSintactico = $tabla->where('Tipo', '!=', 'Comentario')->values();
        
        // Cambio aquí: Recibimos tanto el texto de errores como el arreglo de líneas
        $resultadoSintactico = $this->Sintactico($tablaParaSintactico);
        $errores = $resultadoSintactico['errores'];
        $lineasError = $resultadoSintactico['lineas']; // Lista de números de línea
        
        return view('welcome', compact("tabla", "codigo", "errores", "lineasError"));
    }
          
    public function Reservadas($token)
    {
        $palabras = ['Avanzar', 'Retroceder', 'GirarIzq', 'GirarDer', 'BrazoIzq', 'BrazoDer', 'Detener', 'Cara', 'Hablar', 'Esperar', 'Si', 'Repetir', 'DejarRepetir'];
        
        if (in_array($token, $palabras, true)) {
            return "Reservada";
        } else {
            return "";
        }
    }

    public function Expresiones($token)
    {
        if (preg_match("/^\([a-zA-Z0-9]+\)$/", $token)) {
            return "Expresion";
        } 
        else if (preg_match("/^\([a-zA-Z0-9]+(>|<|==|>=|<=)[a-zA-Z0-9]+\)$/", $token)) {
            return "Expresion de comparacion";
        } 
        else {
            return "";
        }
    }

    public function Cadenas($token)
    {
        if (preg_match("/^\(\"[^\"]*\"\)$/", $token)) {
            return "Cadena";
        } else {
            return "";
        }
    }

    public function Identificadores($token)
    {
        if (preg_match("/^[A-Z]*[a-z][a-z]*[A-Z]*[0-9][0-9]*$/", $token)) {
            return "Identificador";
        } else  {
            return "";
        }
    }

    public function Comentarios($token)
    {
      if (preg_match('/^\$\$.*$/', $token)) {
            return "Comentario";
        } else  {
            return "";
        }
    }

    public function Sintactico($tabla)
    {
       $errorGeneral = "";
        $lineasError = []; // Aquí guardaremos los números de línea que fallaron

        for ($i=0; $i < count($tabla); $i++) {
            $tkn = $tabla[$i]["Token"];
            $linea = $tabla[$i]["Linea"];
            
            $tipoSig = isset($tabla[$i+1]) ? $tabla[$i+1]["Tipo"] : "";
            $tipoSig2 = isset($tabla[$i+2]) ? $tabla[$i+2]["Tipo"] : "";

            // Revisamos los errores de ESTE token específico
            $errorToken = "";
            $errorToken .= $this->GiroIzq($tkn, $tipoSig, $linea);
            $errorToken .= $this->Avanzar($tkn, $tipoSig, $linea);
            $errorToken .= $this->Retroceder($tkn, $tipoSig, $linea);
            $errorToken .= $this->GirarDer($tkn, $tipoSig, $linea);
            $errorToken .= $this->BrazoIzq($tkn, $tipoSig, $linea);
            $errorToken .= $this->BrazoDer($tkn, $tipoSig, $linea);
            $errorToken .= $this->Esperar($tkn, $tipoSig, $linea);
            $errorToken .= $this->Hablar($tkn, $tipoSig, $linea);
            $errorToken .= $this->Detener($tkn, $tipoSig, $linea);
            $errorToken .= $this->Cara($tkn, $tipoSig, $linea);
            $errorToken .= $this->Si($tkn, $tipoSig, $tipoSig2, $linea);
            $errorToken .= $this->Repetir($tkn, $tipoSig, $tipoSig2, $linea, $tabla, $i);

            // Si este token generó un error, lo sumamos y guardamos su línea
            if ($errorToken != "") {
                $errorGeneral .= $errorToken;
                // Evitamos guardar líneas repetidas
                if (!in_array($linea, $lineasError)) {
                    $lineasError[] = $linea; 
                }
            }
        }
        
        // Retornamos ambas cosas usando un arreglo asociativo
        return [
            'errores' => $errorGeneral,
            'lineas' => $lineasError
        ];
    }

    public function GiroIzq($token, $tipo, $linea) {
        if($token=="GirarIzq")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para GirarIzq en la linea " . $linea . "<br>";
        else return "";
    }

    public function Avanzar($token, $tipo, $linea) {
        if($token=="Avanzar")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para Avanzar en la linea " . $linea . "<br>";
        else return "";
    }

    public function Retroceder($token, $tipo, $linea) {
        if($token=="Retroceder")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para Retroceder en la linea " . $linea . "<br>";
        else return "";
    }

    public function GirarDer($token, $tipo, $linea) {
        if($token=="GirarDer")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para GirarDer en la linea " . $linea . "<br>";
        else return "";
    }

    public function BrazoIzq($token, $tipo, $linea) {
        if($token=="BrazoIzq")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para BrazoIzq en la linea " . $linea . "<br>";
        else return "";
    }

    public function BrazoDer($token, $tipo, $linea) {
        if($token=="BrazoDer")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para BrazoDer en la linea " . $linea . "<br>";
        else return "";
    }

    public function Esperar($token, $tipo, $linea) {
        if($token=="Esperar")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para Esperar en la linea " . $linea . "<br>";
        else return "";
    }

    public function Hablar($token, $tipo, $linea) {
        if($token=="Hablar")
            if($tipo=="Expresion") return "";
            else return "Error ES001: Se esperaba una expresion para Hablar en la linea " . $linea . "<br>";
        else return "";
    }

    public function Detener($token, $tipo, $linea) {
        if($token=="Detener")
            if($tipo=="Expresion" || $tipo=="") return "";
            else return "Error ES003: Se esperaba un entero o Null para Detener en la linea " . $linea . "<br>";
        else return "";
    }

    public function Cara($token, $tipo, $linea) {
        if($token=="Cara")
            if($tipo=="Cadena") return "";
            else return "Error ES004: Se esperaba una cadena de texto para Cara en la linea " . $linea . "<br>";
        else return "";
    }

    public function Si($token, $tipo, $tipoSig2, $linea) {
        if($token=="Si") {
            if($tipo=="Expresion de comparacion") {
                if($tipoSig2=="Reservada") return "";
                else return "Error ES006: Se esperaba una Funcion despues de la condicion en la linea " . $linea . "<br>";
            } else {
                return "Error ES005: Se esperaba una expresion de comparacion en la linea " . $linea . "<br>";
            }
        }
        return "";
    }

    public function Repetir($token, $tipo, $tipoSig2, $linea, $tabla, $indiceActual) {
        if($token=="Repetir") {
            $err = "";
            if($tipo != "Expresion") {
                $err = $err . "Error ES007: Se esperaba una expresion para Repetir en la linea " . $linea . "<br>";
            } else {
                if($tipoSig2 != "Reservada") {
                    $err = $err . "Error ES008: Se esperaba una funcion despues del Repetir en la linea " . $linea . "<br>";
                }
            }
            
            $tieneCierre = false;
            for($j = $indiceActual; $j < count($tabla); $j++) {
                if($tabla[$j]["Token"] == "DejarRepetir") {
                    $tieneCierre = true;
                }
            }
            if($tieneCierre == false) {
                $err = $err . "Error ES009: Se esperaba un Final para el ciclo en la linea " . $linea . "<br>";
            }
            return $err;
        }
        return "";
    }
}