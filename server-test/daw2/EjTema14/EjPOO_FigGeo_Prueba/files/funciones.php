<?php
    function figuras_geometricas() {

        interface FiguraGeometrica
        {
            public function calcularArea(): float;
            public function calcularPerimetro(): float;
            public function renderSvg(): string;
        }

        class Rectangulo implements FiguraGeometrica
        {
            public function __construct(
                private float $ancho,
                private float $alto,
                private string $color = '#3b82f6'
            ) {}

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

        class Circulo implements FiguraGeometrica
        {
            public function __construct(
                private float $radio,
                private string $color = '#10b981'
            ) {}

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

    }
?>
