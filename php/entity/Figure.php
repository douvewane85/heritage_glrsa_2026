<?php 
abstract class Figure {
  
    protected int  $cote;
    public function __construct(?int $cote=null) {
        $this->cote = $cote;
    }
    public function getCote(): int {
        return $this->cote;
    }
    public function setCote(int $cote): void {
        $this->cote = $cote;
    }
    public abstract function perimetre(): float;
    public abstract function surface(): float;  
    public function toString()
    {
        return "Cote : " . $this->cote . " Perimetre : " . $this->perimetre() . " Surface : " . $this->surface();
    }

}