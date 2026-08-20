//En poo represente 5 objetos tipo frutas, use la función constructor para crear 6 atributos de cada objeto, instancie 5 objetos y cree 4 métodos para cada 1 POO_Zahegh_Murillo

<?php 
    class frutas
    {
        public string $nombre;
        public int $peso;
        public string $color;
        public float $precio;
        public string $sabor;
        public string $tamano;

        public function __construct(string $nombre, int $peso,string $color,float $precio, string $sabor, string $tamano)
        {   
            $this->nombre = $nombre;
            $this->peso = $peso;
            $this->color = $color;
            $this->precio = $precio;
            $this->sabor = $sabor;
            $this->tamano = $tamano;
        }

        public function informacion()
        {
            echo "\n Esta fruta es " . $this->nombre . ", tiene un peso de " . $this->peso .", su color es " . $this->color ." lo que hace que tenga ese sabor tan ". $this->sabor .", normalmente su tamaño es ". $this->tamano ." por eso su peso de ". $this->peso .", y en el mercado se encuentra por un precio de ". $this->precio;
        }

        public function sabor()
        {
            echo "\n Soy una fruta con un sabor muy ". $this->sabor ." por eso mi color ". $this->color .", y por todo lo anterior es que mi precio es de ". $this->precio;
        }

        public function venta()
        {
            echo "\n Por tan solo ". $this->precio .", Puedes llevarte una rica y deliciosa ". $this->nombre .", con lo rico de su sabor ". $this->sabor ." ademas de su tamaño ". $this->tamano;
        }

        public function comer()
        {
            echo "\n Nunca habia probado una fruta tan rica como la ". $this->nombre ." con un sabor tan ". $this->sabor ." ademas de su tamaño ". $this->tamano ." es perfecta y super economica, esta solo vale $". $this->precio;
        }
    }

    $fruta1 = new frutas("Manzana", 150, "Rojo", 1.900, "dulce", "pequeña");
    $fruta1->informacion();
    echo "\n";
    $fruta1->sabor();
    echo "\n";
    $fruta1->venta();
    echo "\n";
    $fruta1->comer();
    echo "\n";
    

    $fruta2 = new frutas("Papaya", 850, "naranja", 5.000, "dulce", "grande");
    $fruta2->informacion();
    echo "\n";
    $fruta2->sabor();
    echo "\n";
    $fruta2->venta();
    echo "\n";
    $fruta2->comer();
    echo "\n";

    $fruta3 = new frutas("Banano", 150, "amarillo", 500, "dulce", "pequeño");
    $fruta3->informacion();
    echo "\n";
    $fruta3->sabor();
    echo "\n";
    $fruta3->venta();
    echo "\n";
    $fruta3->comer();
    echo "\n";

    $fruta4 = new frutas("Maranja", 200, "naranja", 1.500, "acido", "pequeña");
    $fruta4->informacion();
    echo "\n";
    $fruta4->sabor();
    echo "\n";
    $fruta4->venta();
    echo "\n";
    $fruta4->comer();
    echo "\n";

    $fruta5 = new frutas("Maracuya", 300, "amarillo", 1.500, "acido", "grande");
    $fruta5->informacion();
    echo "\n";
    $fruta5->sabor();
    echo "\n";
    $fruta5->venta();
    echo "\n";
    $fruta5->comer();
?>