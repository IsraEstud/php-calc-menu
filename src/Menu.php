<?php

namespace App;

class Menu
{
  private Operations $operations;

  public function __construct()
  {
    $this->operations = new Operations();
  }

  public function display(): void
  {
    echo "\n--- CALCULADORA CLI ---\n";
    echo "1. Sumar\n";
    echo "2. Restar\n";
    echo "3. Multiplicar\n";
    echo "4. Dividir\n";
    echo "5. Salir\n";
    echo "Seleccione una opción: ";
  }

  public function run(): void
  {
    while (true) {
      $this->display();
      $option = trim(fgets(STDIN));

      if ($option === '5') break;

      echo "Ingrese el primer número: ";
      $n1 = (float)trim(fgets(STDIN));
      echo "Ingrese el segundo número: ";
      $n2 = (float)trim(fgets(STDIN));

      try {
        $result = match ($option) {
          '1' => $this->operations->add($n1, $n2),
          '2' => $this->operations->subtract($n1, $n2),
          '3' => $this->operations->multiply($n1, $n2),
          '4' => $this->operations->divide($n1, $n2),
          default => throw new \Exception("Opción no válida."),
        };
        echo "\n✅ Resultado: $result\n";
      } catch (\Exception $e) {
        echo "\n❌ " . $e->getMessage() . "\n";
      }
    }
  }
}
