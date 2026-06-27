

    <?php
        function Afficher($creer){
            echo"$creer";
        }
        function lireVariable(){
            return trim(fgets(STDIN));
        }
        function menu(){
        do{     
        $menu =  "\n**Menu distributeur** \n"; 
        Afficher($menu);
        $Creer = "> 1.Creer Wallet \n";
        Afficher($Creer);
        $depot = "> 2.Faire Depot \n";
        Afficher($depot);
        $retrait = "> 3.Faire retrait \n";
        Afficher($retrait);
        $trans = "> 4.Lister les transactions\n";
        Afficher($trans);
        $quitter = "> 5.Quitter\n";
        Afficher($quitter);
        $choixMenu = "Faites un choix";
        Afficher($choixMenu);
        $choix =lireVariable();
        Afficher($choix);
            $bool = true;
        if ($choix != 1 && $choix !=2 && $choix !=3 && $choix !=4 && $choix !=5  ){
            $choice= "Choix Invalide\n";
            Afficher($choice);   
            $bool = false;
            }
        }while($choix != 0 && $bool == false);
        }
        menu();

        
    ?>   
