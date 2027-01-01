<html>
    <head>
        <title>Contact</title>
        <link rel="stylesheet" href="style.css">
    </head>

<style>
  h1{
    text-align:center;
  } 
  fieldset{
    margin-left:25%;
    margin-right:25%;
    border: 2.5px solid #E83885;

  }
</style>

    <body>
   
        <h1>Formulaire d'ajout d'un contact</h1>
    
    <fieldset>

    <form action="lire.php" method="post">

        <p>
             <label for="code"><b>Votre Code Permanent:<b> </label>
             <input type="text" id="code" name="code">
            </p>
      
            <p>
             <label for="prenom"><b>Votre Prenom:<b> </label>
             <input type="text" id="prenom" name="prenom">
            </p>
            
            <p>
             <label for="nom"><b>Nom:<b> </label>
             <input type="text" id="nom" name="nom">
            </p>

              

            <p>
             <label for="genre"><b>Genre:<b> </label>
                <select id="genre" name="genre">
                     <option value="masculin">Masculin</option>
                     <option value="feminin">Feminin</option>
                </select>
            </p>

            <p>
             <label for="naiss"><b>Votre date et lieu de naissance:<b> </label>
             <input type="text" id="datenaiss" name="datenaiss">
            </p>

            <p>
             <label for="NumTel"><b> Votre Numero de Telephone:<b></label>
             <input type="text" id="numero" name="numero">
            </p>
            
            <p>
             <label for="email"><b>Votre email:<b> </label>
             <input type="mail" id="email" name="email">
            </p>


    <p>
        <label for="residence"><b>Résidence:<b> </label>
                <select id="residence" name="residence">
                     <option value="Diourel">Diourbel</option>
                     <option value="Kaolack">Kaolack</option>
                     <option value="Fatick">Fatick</option>
                     <option value="Dakar">Dakar</option>
                </select>
    </p>


   <p>
     <label><b> Apréciation:</b></label><br>
     <textarea name="parcours" rowspan="60" cols="60"> 	
     </textarea>	
     </p>
        
    <p>
     <input type="Submit" value="Enregistrer" name="envoi">
    </p>
    </form>
</fieldset>
   
    

    </body>
</html>