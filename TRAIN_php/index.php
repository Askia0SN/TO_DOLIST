<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train_PHP</title>
</head>
<body>
    <h1 style="text-align:center;" >GREATER IN PHP</h1>
    <p> <?php echo ("<b><u>1-echo-test</u></b>  <br>get the job done <br>")?> </p>
    <p> <?php 
        echo ("<b><u>2-variable-test</u></b> <br>");
        $nom="mola";$Age=12;$revenue=95.5;$bool=empty($nom);
        var_dump($nom,$Age,$revenue,$bool);echo("<br>");
        $personna=["mola","Askia"];
        $mola=[
            "age"=> 21,
            "Nom"=> "THE_UNDERDOG"
        ];
    ?> 
    <?php echo("Test-LOOP<br>");
        for($i=0;$i>5;$i++){
            echo("$i ");
        }
        $condition;
        if(empty($condition)){
            echo("test IF<br>");
        }
        $condition=0;
        while($condition==NULL){
            echo("test while<br>"); break;
        }
    ?>
    <?php
    echo("<u><b>3-Array</u></b> <br>");
    $user =[
        "name"=> "askia",
        "adresse" => ["ville"=>"Dakar","Pays"=>"Senegal"] ];
    foreach($user as $key => $value){
        if(is_array($value)){
            echo("$key : <br>");
            foreach($value as $key2 => $value2){
                echo("$key2 : $value2 ");
            }
        }else{
            echo("$key : $value <br>");
        }
    }
    function calcul($A,$B){
        return ($A+$B);
    }
        $resultat = calcul(1,5);
        echo($resultat);
    ?>
</p>
<a href="form.php">formulaire</a>
</body>
</html>