<?php
//
if( isset($_POST['envoi']))
{

    $nom=$_POST['nom'];
    $email=$_POST['email'];
    $objet=$_POST['objet'];
    $message=$_POST['message'];

    echo 'Affichage des valeurs saisies dans le formulaire';
    echo '<br> nom :'  . $nom . '<br> Email : '  . $email . '<br> Objet : '  . $objet . ' <br> Message : ' .$message;
}
//On etablit la connexion avec le serveur et la base de données

$link = mysqli_connect("localhost","root","","dv -khady") or
die("Impossible de se connecter:" .mysqli_error());
echo '<br> Etat: Connexion au serveur et à la base de données reussies';

//requete insertion dans la base
$sql=" INSERT INTO khady (nom, email, objet, message)
VALUES ('$nom','$email','$objet','$message') ";

if (!mysqli_query($link,$sql)) 
{
    die("Impossible d'ajouter cet enregistrement:" .mysqli_error($link));
}
echo  "<br> L'enregistrement est ajouté";
echo'<br>';

    // requete affichage données de la base

  $res1="SELECT * FROM khady";

  $res = mysqli_query($link,$res1);
$row=mysqli_fetch_row($res);
echo " Vous venez d'enregistrer l'internaute:";
echo "&nbsp;".$row[0]; // l'INE
echo "&nbsp;".$row[1]; // le NOM
echo "&nbsp;".$row[2];
echo "&nbsp;".$row[3];

//requete affichage toutes les enreistrements 
$result = mysqli_query($link,"SELECT * FROM khady");

echo " <br> Et voici la liste des Messages :";

echo "<table border='1'>
<tr>
<th>NOM</th>
<th>Addresse de courriel</th>
<th>Objet</th>
<th>Message</th>
</tr>";

while($row = mysqli_fetch_array($result))
{
echo "<tr>";
echo "<td>" . $row['nom'] . "</td>";
echo "<td>" . $row['email'] . "</td>";
echo "<td>" . $row['objet'] . "</td>";
echo "<td>" . $row['message'] . "</td>";
echo "</tr>";
}
echo "</table>";

// fermeture de la connexion
mysqli_close($link);

?>