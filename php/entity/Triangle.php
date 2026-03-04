<?php 
class Triangle extends Figure {
    public function __construct(?int $cote = null)
    {
        parent::__construct($cote);
    }

    //Redefinition
    public function perimetre(): float {
        return 3 * $this->cote;
    }
    public function surface(): float {
        return (sqrt(3) / 4) * ($this->cote * $this->cote);
    }

    public function toString()
    {
        return "Triangle : " . parent::toString() . " Hauteur : " . $this->hauteur();
    }

    public function hauteur(): float {
        return (sqrt(3) / 2) * $this->cote;
    }
}