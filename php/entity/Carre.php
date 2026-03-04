<?php 
require_once "Figure.php";
class Carre extends Figure {

  public function __construct(?int $cote = null)
  {
      parent::__construct($cote);
  }


   //Redefinition
    public function perimetre(): float {
        return 4 * $this->cote;
    }
    public function surface(): float {
        return $this->cote * $this->cote;
    }

    public function diagonale(): float {
        return sqrt(2) * $this->cote;
    }

    public function toString()
    {
        return "Carre : " . parent::toString() . " Diagonale : " . $this->diagonale();
    }
}