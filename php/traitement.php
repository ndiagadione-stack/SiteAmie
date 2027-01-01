<?php
//On rérifie les valeur et les récupére
if(isset($_POST["s'inscrire"]))
    {
    $ine = htmlspecialchars($_POST["ine_name"]);
    $nom = htmlspecialchars($_POST["nom_name"]);
    $prenom = htmlspecialchars($_POST["prenom_name"]);
    $mail = htmlspecialchars($_POST["mail_name"]);
    $telephone = htmlspecialchars($_POST["telephone_name"]);
    $sexe = htmlspecialchars($_POST["sexe_name"]);
    $filiere = htmlspecialchars($_POST["filiere_name"]);
    $eno = htmlspecialchars($_POST["eno_name"]);
     
    
    echo "<h1>Affichage des informations saisies du formulaire</h1>";
    echo"Ine: $ine <br> Nom: $nom <br> Prénom: $prenom <br> Email: $mail <br> Téléphone: $telephone <br> 
    Sexe: $sexe  <br> Filière: $filiere  <br> Eno: $eno";
    }
  //On établit la connexion à la connexion avec le serveur et la base de donnée
    $link = mysqli_connect("localhost", "root", "", "donnees_etudiant") or
        die("Impossible de se connecter :" . @mysqli_error($link));
        echo"<br><br>";
//On fait une requete d'insertion dans la base de donnée les valeurs saisies
$sql = "INSERT INTO  `etudiant` (`Ine`, `Nom`, `Prenom`, `Email`, `Telephone`, `Sexe`, `Filiere`, `Eno`) VALUES ('$ine', '$nom', '$prenom', '$mail', '$telephone', '$sexe', '$filiere', '$eno');";
              
        if(!mysqli_query($link, $sql))
            {
                die("Impossible d'ajouter cet enrégistrement à la base de donnée:"  . @mysqli_error($link, $sql));
            }
            echo"<center><mark><h2>Vous êtes bien inscrit sur le site.</h2></mark></center>";
            echo"<br>";

// requete affichage données de la base
$res1="SELECT * FROM etudiant";
$res = mysqli_query($link,$res1);
$row=mysqli_fetch_row($res);
echo " Abonné(e) ajouté(e) du site:";
     echo "&nbsp;".$row[0]; // id
     echo "&nbsp;".$row[1]; // table ine
     echo "&nbsp;".$row[2];// table nom
     echo "&nbsp;".$row[3];// table prenom
     echo "&nbsp;".$row[4];// table email
     echo "&nbsp;".$row[5];// table telepone
     echo "&nbsp;".$row[6];// table sexe
     echo "&nbsp;".$row[7];// table filiere
     echo "&nbsp;".$row[8];// table eno
//requete affichage toutes les enreistrements
$result = mysqli_query($link,"SELECT * FROM etudiant");
echo " <br> Affichage liste des etudiants enrégistrés dans la base de donnée :";
echo "<table border='1'> 
<tr>
    <th>idetudiant</th>
    <th>Ine</th>
    <th>Nom</th>
    <th>Prenom</th>
    <th>Email</th>
    <th>Telephone</th>
    <th>Sexe</th>
    <th>Filiere</th>
    <th>Eno</th>
</tr>";
while($row = mysqli_fetch_array($result))
    {
        echo "<tr>";
            echo "<td>" . $row['idetudiant'] . "</td>";
            echo "<td>" . $row['Ine'] . "</td>";
            echo "<td>" . $row['Nom'] . "</td>";
            echo "<td>" . $row['Prenom'] . "</td>";
            echo "<td>" . $row['Email'] . "</td>";
            echo "<td>" . $row['Telephone'] . "</td>";
            echo "<td>" . $row['Sexe'] . "</td>";
            echo "<td>" . $row['Filiere'] . "</td>";
            echo "<td>" . $row['Eno'] . "</td>";
        echo"</tr>";
    }

    // fermeture de la connexion
    mysqli_close($link);
?>
