<?php

trait Calculator {
    public function sum($a, $b) {
        return $a + $b;
    }

    public function sub($a, $b) {
        return $a - $b;
    }

    public function mul($a, $b) {
        return $a * $b;
    }

    public function div($a, $b) {
        if ($b == 0) {
            return "Errore: divisione per zero";
        }
        return $a / $b;
    }

    public function sqr($a){
        return sqrt($a);
    }
}


class Rettangolo {
    use Calculator; 

    public $b;
    public $h;

    public function __construct($b, $h) {
        $this->b = $b;
        $this->h = $h;
    }

    
    public function area() {
        return $this->mul($this->b, $this->h);
    }

  
    public function perimetro() {
        $doppioB = $this->mul(2, $this->b);
        $doppioH = $this->mul(2, $this->h);
        return $this->sum($doppioB, $doppioH);
    }

    
    public function diagonale() {
        $b2 = $this->mul($this->b, $this->b);
        $h2 = $this->mul($this->h, $this->h);
        return $this->sqr($this->sum($b2, $h2));
    }
}


$rettangolo = new Rettangolo(46, 90);

echo "Area: " . $rettangolo->area() . "\n";
echo "Perimetro: " . $rettangolo->perimetro() . "\n";
echo "Diagonale: " . $rettangolo->diagonale() . "\n";
?>
