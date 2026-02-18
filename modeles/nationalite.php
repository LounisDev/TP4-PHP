<?php
Class Nationalite {



/**
 * Numero de la nationalite
 *
 * @var int
 */
private $num;


/**
 * Libelle de la nationalite
 *
 * @var string
 */
private $libelle; 
/**
 * num continent (clé étrangère) relié à num de nationalite
 *
 * @var [type]
 */
private $numContinent;


/**
 * Lit le numéro de la nationalite (Getter)
 *
 * @var int
 */
public function getNum() : int {
    return $this->num;
}

/**
 * Lit le libelle de la nationalite (Getter)
 *
 * @var string
 */
public function getLibelle() : string {
    return $this->libelle;
}

/**
 * Ecrit le libelle de la nationalite (Setter)
 *
 * @var string
 */
public function setLibelle(string $libelle) : self {
    $this->libelle = $libelle;
    return $this;
}

/**
 * Récupere le numéro du continent (Getter)
 *
 * @return Continent
 */
public function getNumContinent() : Continent {
    return Continent::findByNum($this->numContinent);
}

/**
 * Ecrit le numéro du continent (Setter)
 *
 * @var self
 */
public function setNumContinent(Continent $continent) : self {
    $this->numContinent = $continent->getNum();
    return $this;
}






/**
 * Retourne l'entiérté des nationalites
 *
 * @var nationalite[] tableau d'objet de type nationalite
 */
public static function findall() :array 
    {
        $req=MonPdo::getInstance()->prepare("SELECT n.num, n.libelle as 'natio_lib', c.libelle as 'conti_lib' FROM nationalite n, continent c WHERE n.numContinent = c.num");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $lesNationalites=$req->fetchAll();
        return $lesNationalites;
    }
/**
 * Trouve la nationalité par son numéro
 *
 * @param integer $num, numéro de la nationalité
 * @return Nationalite objet de type nationalite qui correspond au numéro passé en paramètre
 */
    public static function findByNum(int $num) : Nationalite
    {
        $req=MonPdo::getInstance()->prepare("SELECT * FROM nationalite WHERE num=:num");
        $req->setFetchMode(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE,'Nationalite');
        $req->bindParam(':num',$num);
        $req->execute();
        $laNationalaite=$req->fetch();
        return $laNationalaite;
    }

    /**
     * Permet d'ajouter un nationalite dans la base de données
     *
     * @param Nationalite $nationalite nationalite à ajouter
     * @return integer resultat de l'ajout : 1 si l'ajout a réussi, 0 sinon
     */
    public static function add(Nationalite $nationalite) :int
    {
        $req=MonPdo::getInstance()->prepare("INSERT INTO nationalite(libelle,numContinent) VALUES (:libelle,:numContinent)");
        $req->bindParam(':libelle',$nationalite->getLibelle());
        $req->bindParam(':numContinent',$nationalite->numContinent());
        $nb=$req->execute();
        return $nb;
    }

    /**
     * Permet de modifier un Nationalite
     *
     * @param Nationalite $nationalite nationalite à modifier
     * @return integer resultat de la modification : 1 si la modification a réussi, 0 sinon
     */
    public static function update(Nationalite $nationalite) :int
    {
        $req=MonPdo::getInstance()->prepare("UPDATE nationalite SET libelle=:libelle, numContinent=:numContinent WHERE num=:num");
        $req->bindParam(':libelle',$nationalite->getLibelle());
        $req->bindParam(':numContinent',$nationalite->numContinent());
        $req->bindParam(':num',$nationalite->getNum());
        $nb=$req->execute();
        return $nb;
    }
    /**
     * permet de modifier un Nationalite
     * 
     * @param Nationalite $nationalite nationalite à supprimer
     * @return integer resultat (1 si l'opération a reussi, 0 sinon)
     */
    public static function delete(Nationalite $nationalite) :int
    {
        $req=MonPdo::getInstance()->prepare("DELETE FROM nationalite WHERE num= :num");
        $req->bindParam(':libelle',$nationalite->getLibelle());
        $req->bindParam(':num',$nationalite->getNum());
        $nb=$req->execute();
        return $nb;
    }
}
?>