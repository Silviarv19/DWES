<?php
class Persona
{
    public $nombre;
    public $apellidos;
    public $sexo;
    public $nacionalidad;
    public $nacimiento;
    public $emision;
    public $DNI;
    public $validez;
    public $numSoporte;

    //constructor
    public function __construct($nombre, $apellidos, $sexo, $nacionalidad, $nacimiento, $emision, $DNI, $validez, $numSoporte){
        $this ->nombre = $nombre;
        $this ->apellidos = $apellidos;
        $this ->sexo = $sexo;
        $this ->nacionalidad = $nacionalidad;
        $this ->nacimiento = $nacimiento;
        $this ->emision = $emision;
        $this ->DNI = $DNI;
        $this ->validez = $validez;
        $this ->numSoporte = $numSoporte;
    }

    //destructor
    public function __destruct(){
        echo "Persona cerrada: {$this->nombre}<br>";
        echo "Persona cerrada: {$this->apellidos}<br>";
        echo "Persona cerrada: {$this->sexo}<br>";
        echo "Persona cerrada: {$this->nacionalidad}<br>";
        echo "Persona cerrada: {$this->nacimiento}<br>";
        echo "Persona cerrada: {$this->emision}<br>";
        echo "Persona cerrada: {$this->DNI}<br>";
        echo "Persona cerrada: {$this->validez}<br>";
        echo "Persona cerrada: {$this->numSoporte}<br>";
    }

    //getters
    public function getNombre() {
        return $this->nombre;
    }
    public function getApellidos() {
        return $this->apellidos;
    }
    public function getSexo() {
        return $this->sexo;
    }
    public function getNacionalidad() {
        return $this->nacionalidad;
    }
    public function getNacimiento() {
        return $this->nacimiento;
    }
    public function getEmision() {
        return $this->emision;
    }
    public function getDNI() {
        return $this->DNI;
    }
    public function getValidez() {
        return $this->validez;
    }
    public function getNumSoporte() {
        return $this->numSoporte;
    }

    //setters
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    public function setApellidos($apellidos){
        $this->apellidos = $apellidos;
    }
    public function setSexo($sexo){
        $this->sexo = $sexo;
    }
    public function setNacionalidad($nacionalidad){
        $this->nacionalidad = $nacionalidad;
    }
    public function setNacimientp($nacimiento){
        $this->nacimiento = $nacimiento;
    }
    public function setEmision($emision){
        $this->emision = $emision;
    }
    public function setDNI($DNI){
        $this->DNI = $DNI;
    }
    public function setValidez($validez){
        $this->validez = $validez;
    }
    public function setNumSoporte($numSoporte){
        $this->numSoporte = $numSoporte;
    }
}

//crear objeto persona
$persona = new Persona("Carmen", "Española", "F", "ESP", "01-01-1980", "02-06-2021", "99999999R", "02-06-2031", "CAA000000");


//CREAR CLASE estudiante
class Estudiante extends Persona{
    public $modulo;

    //CREAR CONSTRUCTORES
     public function __construct($nombre, $apellidos, $sexo, $nacionalidad, $nacimiento, $emision, $DNI, $validez, $numSoporte, $modulo){
        $this ->nombre = $nombre;
        $this ->apellidos = $apellidos;
        $this ->sexo = $sexo;
        $this ->nacionalidad = $nacionalidad;
        $this ->nacimiento = $nacimiento;
        $this ->emision = $emision;
        $this ->DNI = $DNI;
        $this ->validez = $validez;
        $this ->numSoporte = $numSoporte;
        $this ->modulo = $modulo;
     }

     //GET
     public function getModulo(){
        return $this ->modulo;
     }

     //SET

     public function setModulo($modulo){
        $this ->modulo = $modulo;
     }

     //DESTRUCTOR
     public function __destruct(){
     }
}

//CREAR OBJETO ESTUDIANTE
$estudiante = new Estudiante("Carmen", "Española", "F", "ESP", "01-01-1980", "02-06-2021", "99999999R", "02-06-2031", "CAA000000", "DAW");



//CREAR CLASE DOCENTE
class Docente extends Persona{
    public $modulo;

    //CREAR CONSTRUCTORES
     public function __construct($nombre, $apellidos, $sexo, $nacionalidad, $nacimiento, $emision, $DNI, $validez, $numSoporte, $modulo){
        $this ->nombre = $nombre;
        $this ->apellidos = $apellidos;
        $this ->sexo = $sexo;
        $this ->nacionalidad = $nacionalidad;
        $this ->nacimiento = $nacimiento;
        $this ->emision = $emision;
        $this ->DNI = $DNI;
        $this ->validez = $validez;
        $this ->numSoporte = $numSoporte;
        $this ->modulo = $modulo;
     }

     //GET
     public function getModulo(){
        return $this ->modulo;
     }

     //SET

     public function setModulo($modulo){
        $this ->modulo = $modulo;
     }

     //DESTRUCTOR
     public function __destruct(){
     }
}

//CREAR OBJETO ESTUDIANTE
$docente = new Docente("Carmen", "Española", "F", "ESP", "01-01-1980", "02-06-2021", "99999999R", "02-06-2031", "CAA000000", "DAW");
?>