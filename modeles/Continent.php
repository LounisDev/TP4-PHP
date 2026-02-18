<?php
Class Continent {


/**
 * Numero du contient
 *
 * @var int
 */
private $num;


/**
 * Libelle du continent
 *
 * @var string
 */
private $libelle;

/**
 * Lit le numéro du continent (Getter)
 *
 * @var int
 */
public function getNum() : int {
    return $this->num;
}

/**
 * Lit le libelle du continent (Getter)
 *
 * @var string
 */
public function getLibelle() : string {
    return $this->libelle;
}

/**
 * Ecrit le libelle du continent (Setter)
 *
 * @var string
 */
public function setNum(int $num) : self {
    $this->num = $num;
    return $this;
}

/**
 * Ecrit le libelle du continent (Setter)
 *
 * @var string
 */
public function setLibelle(string $libelle) : self {
    $this->libelle = $libelle;
    return $this;
}

/**
 * Retourne l'entiérté des continents
 *
 * @var continent[] tableau d'objet de type continent
 */
public static function findall() :array 
    {
        $req=MonPdo::getInstance()->prepare("SELECT * FROM continent");
        $req->setFetchMode(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE,'Continent');
        $req->execute();
        $lesContinents=$req->fetchAll();
        return $lesContinents;
    }
/**
 * Trouve le contienent par son numéro
 *
 * @param integer $num, numéro du continent
 * @return Continent objet de type continent qui correspond au numéro passé en paramètre
 */
    public static function findByNum(int $num) : Continent
    {
        $req=MonPdo::getInstance()->prepare("SELECT * FROM continent WHERE num=:num");
        $req->setFetchMode(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE,'Continent');
        $req->bindParam(':num',$num);
        $req->execute();
        $leContinent=$req->fetch();
        return $leContinent;
    }

    /**
     * Permet d'ajouter un continent dans la base de données
     *
     * @param Continent $continent contient à ajouter
     * @return integer resultat de l'ajout : 1 si l'ajout a réussi, 0 sinon
     */
    public static function add(Continent $continent) :int
    {
        $req=MonPdo::getInstance()->prepare("INSERT INTO continent(libelle) VALUES (:libelle)");
        $libelle = $continent->getLibelle();
        $req->bindParam(':libelle',$libelle);
        $nb=$req->execute();
        return $nb;
    }

    /**
     * Permet de modifier un Continent
     *
     * @param Continent $continent continent à modifier
     * @return integer resultat de la modification : 1 si la modification a réussi, 0 sinon
     */
    public static function update(Continent $continent) :int
    {
        $req=MonPdo::getInstance()->prepare("UPDATE continent SET libelle=:libelle WHERE num=:num");
        $num = $continent->getNum();
        $libelle = $continent->getLibelle();
        $req->bindParam(':libelle',$libelle);
        $req->bindParam(':num',$num);
        $nb=$req->execute();
        return $nb;
    }
    public static function delete(Continent $continent) :int
    {
        $req=MonPdo::getInstance()->prepare("DELETE FROM continent WHERE num=:num");
        $num = $continent->getNum();
        $req->bindParam(':num',$num);
        $nb=$req->execute();
        return $nb;
    }
}
?>