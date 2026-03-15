<?php

class Car {
  private $num_telaio;

  protected function setCarTelaio($string) {
    return $this->num_telaio = $string;
  }
  protected function getCarTelaio() {
    return $this->num_telaio;
  }


}

class Fiat extends Car {
  protected $license;
  protected $name;

  public function __construct($_license, $_name) {
    $this->license = $_license;
    $this->name = $_name;
  }

  public function setMyCarTelaio($string){
    return $this->setCarTelaio ($string);
  }

  public function getMyCarTelaio(){
    return $this->getCarTelaio();
  }



public function cosaGuida(){
    echo " La mia macchina e' $this->name , con targa $this->license e numero di Telaio " . $this->getMyCarTelaio() . ".\n";
}
}   

$car = new Fiat('ND 123 OJ', 'Opel');
$car->setMyCarTelaio("1234");
$car->cosaGuida();






