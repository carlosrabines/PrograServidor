<?php

    function guarda_sesiones() {
        if (isset($_POST['rectangulo']) && $_POST['rectangulo'] === 'Rectangulo') {
            $_SESSION['rectangulo'] = $_POST['rectangulo'];
            $_SESSION['colorrectangulo'] = $_POST['colorrectangulo'] ?? '';
            $_SESSION['widthrectangulo'] = $_POST['widthrectangulo'] ?? '';
            $_SESSION['heightrectangulo'] = $_POST['heightrectangulo'] ?? '';
        } else {
            unset($_SESSION['rectangulo']);
            unset($_SESSION['colorrectangulo']);
            unset($_SESSION['widthrectangulo']);
            unset($_SESSION['heightrectangulo']);
        }

        if (isset($_POST['triangulo']) && $_POST['triangulo'] === 'Triangulo') {
            $_SESSION['triangulo'] = $_POST['triangulo'];
            $_SESSION['colortriangulo'] = $_POST['colortriangulo'] ?? '';
            $_SESSION['widthtriangulo'] = $_POST['widthtriangulo'] ?? '';
            $_SESSION['heighttriangulo'] = $_POST['heighttriangulo'] ?? '';
        } else {
            unset($_SESSION['triangulo']);
            unset($_SESSION['colortriangulo']);
            unset($_SESSION['widthtriangulo']);
            unset($_SESSION['heighttriangulo']);
        }

        if (isset($_POST['circulo']) && $_POST['circulo'] === 'Circulo') {
            $_SESSION['circulo'] = $_POST['circulo'];
            $_SESSION['colorcirculo'] = $_POST['colorcirculo'] ?? '';
            $_SESSION['widthcirculo'] = $_POST['widthcirculo'] ?? '';
        } else {
            unset($_SESSION['circulo']);
            unset($_SESSION['colorcirculo']);
            unset($_SESSION['widthcirculo']);
        }

        if (isset($_POST['cuadrado']) && $_POST['cuadrado'] === 'Cuadrado') {
            $_SESSION['cuadrado'] = $_POST['cuadrado'];
            $_SESSION['colorcuadrado'] = $_POST['colorcuadrado'] ?? '';
            $_SESSION['widthcuadrado'] = $_POST['widthcuadrado'] ?? '';
        } else {
            unset($_SESSION['cuadrado']);
            unset($_SESSION['colorcuadrado']);
            unset($_SESSION['widthcuadrado']);
        }
    }        

    function color_espanol($color) {
        $array_colores = [
            'red'    => 'Rojo',
            'blue'   => 'Azul',
            'yellow' => 'Amarillo',
            'green'  => 'Verde'
        ];
        return $array_colores[$color];
    }

    function figuras_geometricas() {

        interface FiguraGeometrica
        {
            public function calcularArea(): float;
            public function calcularPerimetro(): float;
            public function renderSvg(): string;
        }

        abstract class Figura implements FiguraGeometrica
        {
            public function __construct(protected string $color) {}

            public function __toString(): string
            {
                return get_class($this);
            }
        }

        class Rectangulo extends Figura
        {
            public function __construct(
                private float $ancho,
                private float $alto,
                string $color = '#3b82f6'
            ) {
                parent::__construct($color);
            }

            public function __toString(): string {
                $color_final = color_espanol($this->color);
                return "<label>" . parent::__toString() . "</label><br>\n"
                     . "<label> - Color: {$color_final}</label><br>\n"
                     . "<label> - Base: {$this->ancho}</label><br>\n"
                     . "<label> - Altura: {$this->alto}</label><br>\n"
                     . "<label> - Area: {$this->calcularArea()}</label><br>\n"
                     . "<label> - Perimetro: {$this->calcularPerimetro()}</label>\n";
            }            

            public function calcularArea(): float
            {
                return $this->ancho * $this->alto;
            }

            public function calcularPerimetro(): float
            {
                return 2 * ($this->ancho + $this->alto);
            }

            public function renderSvg(): string
            {
                return sprintf(
                    '<rect x="10" y="10" width="%s" height="%s" fill="%s" />',
                    $this->ancho,
                    $this->alto,
                    htmlspecialchars($this->color)
                );
            }
        }

        class Triangulo extends Figura
        {
            public function __construct(
                private float $ancho,
                private float $alto,
                string $color = '#3b82f6'
            ) {
                parent::__construct($color);
            }

            public function __toString(): string {
                $color_final = color_espanol($this->color);
                return "<label>" . parent::__toString() . "</label><br>\n"
                     . "<label> - Color: {$color_final}</label><br>\n"
                     . "<label> - Base: {$this->ancho}</label><br>\n"
                     . "<label> - Altura: {$this->alto}</label><br>\n"
                     . "<label> - Area: {$this->calcularArea()}</label><br>\n"
                     . "<label> - Perimetro: {$this->calcularPerimetro()}</label>\n";
            }            

            public function calcularArea(): float
            {
                return $this->ancho * $this->alto / 2;
            }

            public function calcularPerimetro(): float
            {
                return ($this->ancho + $this->alto) + sqrt(($this->ancho ** 2) + ($this->alto ** 2));
            }

            public function renderSvg(): string
            {
                $xOrigen = 10;
                $yOrigen = 10;

                return sprintf(
                    '<polygon points="%s,%s %s,%s %s,%s" fill="%s" />',
                    $xOrigen,
                    $yOrigen,
                    $xOrigen,
                    $yOrigen + $this->alto,
                    $xOrigen + $this->ancho,
                    $yOrigen + $this->alto,
                    htmlspecialchars($this->color, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                );
            }
        }

        
        class Circulo extends Figura
        {
            public function __construct(
                private float $radio,
                string $color = '#10b981'
            ) {
                parent::__construct($color);
            }

            public function __toString(): string {
                $color_final = color_espanol($this->color);
                return "<label>" . parent::__toString() . "</label><br>\n"
                     . "<label> - Color: {$color_final}</label><br>\n"
                     . "<label> - Radio: {$this->radio}</label><br>\n"
                     . "<label> - Area: {$this->calcularArea()}</label><br>\n"
                     . "<label> - Perimetro: {$this->calcularPerimetro()}</label>\n";
            }            
            
            public function calcularArea(): float
            {
                return pi() * ($this->radio ** 2);
            }

            public function calcularPerimetro(): float
            {
                return 2 * pi() * $this->radio;
            }

            public function renderSvg(): string
            {
                $cx = $this->radio + 10;
                $cy = $this->radio + 10;
                return sprintf(
                    '<circle cx="%s" cy="%s" r="%s" fill="%s" />',
                    $cx,
                    $cy,
                    $this->radio,
                    htmlspecialchars($this->color)
                );
            }
        }

        class Cuadrado extends Figura
        {
            public function __construct(
                private float $lado,
                string $color = '#3b82f6'
            ) {
                parent::__construct($color);
            }

            public function __toString(): string {
                $color_final = color_espanol($this->color);
                return "<label>" . parent::__toString() . "</label><br>\n"
                     . "<label> - Color: {$color_final}</label><br>\n"
                     . "<label> - Lado: {$this->lado}</label><br>\n"
                     . "<label> - Area: {$this->calcularArea()}</label><br>\n"
                     . "<label> - Perimetro: {$this->calcularPerimetro()}</label>\n";
            }            
            
            public function calcularArea(): float
            {
                return $this->lado ** 2;
            }

            public function calcularPerimetro(): float
            {
                return 4 * ($this->lado);
            }

            public function renderSvg(): string
            {
                return sprintf(
                    '<rect x="10" y="10" width="%s" height="%s" fill="%s" />',
                    $this->lado,
                    $this->lado,
                    htmlspecialchars($this->color)
                );
            }
        }

    }

    function muestra_resultados() {


        figuras_geometricas();

        $cuenta = 0;

        $html_figuras = "";

        if (isset($_SESSION['rectangulo'])) {
            $cuenta++;

            $figura = $_SESSION['rectangulo'];
            $color = $_SESSION['colorrectangulo'];
            $base = $_SESSION['widthrectangulo'];
            $altura = $_SESSION['heightrectangulo'];

            $obj_figura = new Rectangulo($base, $altura, $color);

            $tostring_figura = (string) $obj_figura;
            $html_figuras .= "<td>$tostring_figura</td>\n";

            $html_figuras .= "<td>"
                            . "<svg width='300' height='200'>" . $obj_figura->renderSvg() . "</svg><br>\n"
                            . "</td>\n";
                            
        }

        $html_figuras = (($cuenta % 2 != 0) ? "<tr>\n" : "") . $html_figuras
                      . (($cuenta % 2 == 0 && $cuenta > 0) ? "</tr>\n" : "");

        if (isset($_SESSION['triangulo'])) {

            $cuenta++;

            $figura = $_SESSION['triangulo'];
            $color = $_SESSION['colortriangulo'];
            $base = $_SESSION['widthtriangulo'];
            $altura = $_SESSION['heighttriangulo'];

            $obj_figura = new Triangulo($base, $altura, $color);

            $tostring_figura = (string) $obj_figura;
            $html_figuras .= "<td>$tostring_figura</td>\n";

            $html_figuras .= "<td>"
                            . "<svg width='300' height='200'>" . $obj_figura->renderSvg() . "</svg><br>\n"
                            . "</td>\n";
                            
        }
        $html_figuras = (($cuenta % 2 != 0) ? "<tr>\n" : "") . $html_figuras
                      . (($cuenta % 2 == 0 && $cuenta > 0) ? "</tr>\n" : "");

        if (isset($_SESSION['circulo'])) {

            $cuenta++;

            $figura = $_SESSION['circulo'];
            $color = $_SESSION['colorcirculo'];
            $base = $_SESSION['widthcirculo'];
            $svgSize = (2 * (float) $base) + 20;

            $obj_figura = new Circulo($base, $color);

            $tostring_figura = (string) $obj_figura;
            $html_figuras .= "<td>$tostring_figura</td>\n";


            $html_figuras .= "<td>"
                            . "<svg width='200' height='200' viewBox='0 0 $svgSize $svgSize'>"
                            . $obj_figura->renderSvg() . "</svg><br>\n"
                            . "</td>\n";
                            
        }

        $html_figuras = (($cuenta % 2 != 0) ? "<tr>\n" : "") . $html_figuras
                      . (($cuenta % 2 == 0 && $cuenta > 0) ? "</tr>\n" : "");

        if (isset($_SESSION['cuadrado'])) {

            $cuenta++;

            $figura = $_SESSION['cuadrado'];
            $color = $_SESSION['colorcuadrado'];
            $base = $_SESSION['widthcuadrado'];

            $obj_figura = new Cuadrado($base, $color);

            $tostring_figura = (string) $obj_figura;
            $html_figuras .= "<td>$tostring_figura</td>\n";

            $html_figuras .= "<td>"
                            . "<svg width='200' height='200'>" . $obj_figura->renderSvg() . "</svg><br>\n"
                            . "</td>\n";
                            
        }

        $html_figuras = (($cuenta % 2 != 0) ? "<tr>\n" : "") . $html_figuras
                      . (($cuenta % 2 == 0 && $cuenta > 0) ? "</tr>\n" : "");
                      
        return $html_figuras;
    }

    function pantalla_visualiza($html_figuras) {
        $heredoc = <<<EOT
            <form action='index.php' method='POST'>
                <h1
                <div class='contenedor'>
                    <table>
                        $html_figuras
                    </table>
                    <br>
                    <button type='submit' class='botones' name='accion' value='Volver'>Volver</button>
                    <button type='submit' class='botones' name='accion' value='Reiniciar'>Reiniciar</button>
                </div>
            </form>
        EOT;
        return $heredoc;
    }

    function html_select($cual_figura, $arr_opciones, $tipo, $label) {
        $id_figura = "id_" . $tipo . $cual_figura;
        $name_figura = $tipo . $cual_figura;
        $valorSeleccionado = '';

        if (isset($_POST['accion'])
            && $_POST['accion'] === 'Volver'
            && isset($_SESSION[$name_figura])
            && is_scalar($_SESSION[$name_figura])) {
            $valorSeleccionado = (string) $_SESSION[$name_figura];
        }

        $html_figura = "<label for='$id_figura'>$label:</label>\n"
                    . "<select id='$id_figura' name='$name_figura'>\n";
        
        foreach($arr_opciones as $clave => $valor) {
            $seleccionado = (string) $clave === $valorSeleccionado ? ' selected' : '';
            $claveHtml = htmlspecialchars((string) $clave, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $valorHtml = htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $html_figura .= "<option value='$claveHtml'$seleccionado>$valorHtml</option>\n";
        }
        $html_figura .= "</select>\n";

        return $html_figura;
    }

    function pantalla_inicio() {

        $array_figuras = ['rectangulo', 'triangulo', 'circulo', 'cuadrado'];
        $restaurarCheckboxes = isset($_POST['accion']) && $_POST['accion'] === 'Volver';
        $checkboxMarcado = [];

        foreach ($array_figuras as $figura) {
            $checkboxMarcado[$figura] = $restaurarCheckboxes && isset($_SESSION[$figura])
                ? 'checked'
                : '';
        }

        $checked_rectangulo = $checkboxMarcado['rectangulo'];
        $checked_triangulo = $checkboxMarcado['triangulo'];
        $checked_circulo = $checkboxMarcado['circulo'];
        $checked_cuadrado = $checkboxMarcado['cuadrado'];

        $array_colores = [
            'red'    => 'Rojo',
            'blue'   => 'Azul',
            'yellow' => 'Amarillo',
            'green'  => 'Verde'
        ];

        $tipo = "color";
        $etiqueta = "Color";

        for ($i = 0; $i < count($array_figuras); $i++) {
            $arr_color_html[$i] = html_select($array_figuras[$i], $array_colores, $tipo, $etiqueta);
        }

        $array_base = [
            150 => 150,
            200 => 200,
            250 => 250,
            300 => 300
        ];

        $tipo = "width";

        for ($i = 0; $i < count($array_figuras); $i++) {
            switch ($array_figuras[$i]) {
                case 'circulo':
                    $etiqueta = "Radio";
                    break;
                case 'cuadrado':
                    $etiqueta = "Lado";
                    break;
                default:
                    $etiqueta = "Base";
                    break;
            }
            $arr_base_html[$i] = html_select($array_figuras[$i], $array_base, $tipo, $etiqueta);
        }

        $array_altura = [
            50 => 50,
            100 => 100,
            150 => 150,
            200 => 200
        ];

        $tipo = "height";
        $etiqueta = "Altura";

        for ($i = 0; $i < count($array_figuras); $i++) {
            if ($array_figuras[$i] == 'rectangulo' || $array_figuras[$i] == 'triangulo') {
                $arr_altura_html[$i] = html_select($array_figuras[$i], $array_altura, $tipo, $etiqueta);
            } 
        }


        $heredoc = <<<EOT
            <form  action='{$_SERVER['PHP_SELF']}' method='POST'>
                <h1
                <div class='contenedor'>
                    <table>
                        <tr>
                            <td>
                                <input type="checkbox" id="id_rectangulo" name="rectangulo" value="Rectangulo" $checked_rectangulo />
                                <label for="id_rectangulo">Rectángulo</label>
                            </td>
                            <td>
                                $arr_color_html[0]
                            </td>
                            <td>
                                $arr_base_html[0]
                            </td>
                            <td>
                                $arr_altura_html[0]
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox" id="id_triangulo" name="triangulo" value="Triangulo" $checked_triangulo />
                                <label for="id_triangulo">Triangulo</label>
                            </td>
                            <td>
                                $arr_color_html[1]
                            </td>
                            <td>
                                $arr_base_html[1]
                            </td>
                            <td>
                                $arr_altura_html[1]
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox" id="id_circulo" name="circulo" value="Circulo" $checked_circulo />
                                <label for="id_circulo">Circulo</label>
                            </td>
                            <td>
                                $arr_color_html[2]
                            </td>
                            <td colspan="2">
                                $arr_base_html[2]
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox" id="id_cuadrado" name="cuadrado" value="Cuadrado" $checked_cuadrado />
                                <label for="id_cuadrado">Cuadrado</label>
                            </td>
                            <td>
                                $arr_color_html[3]
                            </td>
                            <td colspan="2">
                                $arr_base_html[3]
                            </td>
                        </tr>
                    </table>
                    <button type='submit' class='botones' name='accion' value='Enviar'>Enviar</button>
                </div>
            </form>
        EOT;
        return $heredoc;
    }

?>
