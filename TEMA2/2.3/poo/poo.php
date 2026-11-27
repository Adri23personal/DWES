<?php

/*

POO: Programación Orientada a Objetos
- La POO 
- Consiste en organizar el código en:
  clases y objetos que tienen atributos (propiedades) 
  y métodos (funciones)
- Es ideal para crear código escalable, reutilizable y 
  fácil de mantener.
  PE: Programación Estructurada
  -La programación procedimental tradicional:
  sigue un enfoque paso a paso y ejecuta los comandos secuencialmente,
  mientras que la programación orientada a objetos se centra en la 
  creación de clases y objetos,
  y en decidir cómo interactuarán entre sí
  
  La programación orientada a objetos
  
*/



// Crear Clase

class Persona {
  public $nombre;
  public $apellido;
  public $dni;
  public $fechaNacimiento;
  public $sexo;
  public $nacionalidad;
  public $fechaEmision;
  public $fechaValidez;
  public $numSoporte;



// Constructor
public function __construct(
  $nombre, 
  $apellido, 
  $dni, 
  $fechaNacimiento, 
  $sexo, 
  $nacionalidad, 
  $fechaEmision, 
  $fechaValidez, 
  $numSoporte) {


  $this->nombre = $nombre;
  $this->apellido = $apellido;
  $this->dni = $dni;
  $this->fechaNacimiento = $fechaNacimiento;
  $this->sexo = $sexo;
  $this->nacionalidad = $nacionalidad;
  $this->fechaNacimiento = $fechaNacimiento;
  $this->fechaValidez = $fechaValidez;
  $this->numSoporte = $numSoporte;
}

// Getters

// Setters

// Destruct


// Prueba con objeto

}
?>