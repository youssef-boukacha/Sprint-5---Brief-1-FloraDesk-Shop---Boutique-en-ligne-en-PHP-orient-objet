class Plante {

private $id;
private $nom;
private $description;
private $prix;
private $stock;
private $seuilAlerte;

function __construct($id,$nom, $description,$prix,$stock,$seuilAlerte){
    $this->id =$id;
    $this->nom =$nom;
    $this->description = $description;
    $this->prix= $prix;
    $this->stock= $stock;
    $this->seuilAlerte= $seuilAlerte;
}
public function getprix(){
    return $this->prix;
}
public  function getNom(){
    return $this->nom;
}
public function getStock(){
    return $this->stock;
}

public function setPrix($prix){
    if ($prix >=0){
         $this->prix = $prix;
        }
} 
public  function setStock ($stock){
    if ($stock >= 0){
        $this->stock = $stock;
    }
}
}

$Olivier = new Plante (1,'oliver','Arbre décoratif', 120, 15,5);