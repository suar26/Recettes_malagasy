<?php

function dbconnect(){
    static $connect = null;

    if ($connect === null){
        $connect = mysqli_connect("localhost", "root", "", 'sakafo');

        if (!$connect){
            die('Erreur de connexion a la base de donnees : ' .mysqli_connect_error());
        }

        mysqli_set_charset($connect, 'utf8mb4');
    }
    return $connect;
}

function inscription($nom, $email, $mdp, $confMdp){
    $sqlTabUsers = "select email, mot_de_passe from utilisateurs where email='%s' and mot_de_passe='%s'";
    $sqlTabUsers = sprintf($sqlTabUsers, $email, $mdp);
    $resultTabUser = mysqli_query(dbconnect(), $sqlTabUsers);

    if (mysqli_num_rows($resultTabUser) > 0) {
        echo "Email ou mot de passe deja utilise";
        return;
    }
    elseif ($mdp == $confMdp) {
        $sql = "insert into utilisateurs values (NULL, '%s', '%s', '%s')";
        $sql = sprintf($sql, $nom, $email, $mdp);
        $sql = mysqli_query(dbconnect(), $sql);
    }
    else{
        return;
    }

}

function connexion($email, $mdp){
    $sql = "select email, mot_de_passe from utilisateurs where email='%s' and mot_de_passe='%s'";
    $sql = sprintf($sql, $email, $mdp);
    $result = mysqli_query(dbconnect(), $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "Connexion reussi";
    }
    else {
        echo "Echec lors de la connexion";

    }

}

function attribuer($sql){
    $news_req = mysqli_query(dbconnect(), $sql);
    $result = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $result[] = $news;
    }
    mysqli_free_result($news_req);
    return $result;
}

function get_all_categories(){
    $sql = "select * from categories";
    return attribuer($sql);
}

function get_all_recettes(){
    $sql = "select * from recettes";
    return attribuer($sql);
}

function get_all_etapes(){
    $sql = "select * from etapes";
    return attribuer($sql);
}

function get_all_ingredients(){
    $sql = "select * from ingredients";
    return attribuer($sql);
}

function get_all_recette_ingredients(){
    $sql = "select * from recette_ingredients";
    return attribuer($sql);
}

function get_ingredients_recette($id_recette){
    $sql = "select ri.id, ri.quantite, i.nom from recette_ingredients as ri join ingredients as i on ri.ingredient_id=i.id where recette_id='%s'";
    $sql = sprintf($sql, $id_recette);
    return attribuer($sql);
}

function get_etapes_recette($id_recette){
    $sql = "select numero, description from etapes where recette_id='%s'";
    $sql = sprintf($sql, $id_recette);
    return attribuer($sql);
}

function chercher_recette($nom){
    $sql = "select * from recettes where nom like '%%%s%%'";
    $sql = sprintf($sql, $nom);
    return attribuer($sql);     
}   

function get_recettes_categories($id_categorie){
    $sql = "select * from recettes where categorie_id='%s'";
    $sql = sprintf($sql, $id_categorie);
    return attribuer($sql);
}

function get_image_recette($id_recette){
    $sql = "select image from recettes where id='%s'";
    $sql = sprintf($sql, $id_recette);
    return attribuer($sql);
}

function ajouter_recette($nom, $description, $image, $niveau, $categorie_id){
    $sqlRecettesExistants = "select * from recettes where nom='%s'";
    $sqlRecettesExistants = sprintf($sqlRecettesExistants, $nom);
    $recettesExistants = mysqli_query(dbconnect(), $sqlRecettesExistants);
    if (mysqli_num_rows($recettesExistants) > 0) {
        return;
    }
    $sql = "insert into recettes values (NULL, '%s', '%s', '%s', '%s', '%s', NULL)";
    $sql = sprintf($sql, $nom, $description, $image, $niveau, $categorie_id);
    echo $sql;
    mysqli_query(dbconnect(), $sql);
}

function ajouter_ingredients($nom_ingredient){
    $sql_ingredient_existant = "select * from ingredients where nom='%s'";
    $sql_ingredient_existant = sprintf($sql_ingredient_existant, $nom_ingredient);
    $ingredient_existant = mysqli_query(dbconnect(), $sql_ingredient_existant);
    if (mysqli_num_rows($ingredient_existant) > 0) {
       return;
    }
    $sql = "insert into ingredients values (NULL, '%s')";
    $sql = sprintf($sql, $nom_ingredient);
    echo $sql;
    mysqli_query(dbconnect(), $sql);
}

function ajouter_etapes($tabEtapes){
    
}