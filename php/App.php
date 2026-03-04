<?php 

class App {
    public static function main() {
        
        $figures = [];
        do {
             echo "1-Ajouter Figure\n";
             echo "2-Lister Figures\n";
             echo "3-Quitter\n";
            $choice = readline("Votre choix : ");
            switch ($choice) {
                case 1:
                    $type = readline("Type de figure (carre/triangle) : ");
                    $cote = (int)readline("Cote : ");
                    if ($type === "carre") {
                        $figures[] = new Carre($cote);
                    } elseif ($type === "triangle") {
                        $figures[] = new Triangle($cote);
                    } else {
                        echo "Type de figure invalide.\n";
                    }
                    break;
                case 2:
                    foreach ($figures as $figure) {
                        echo $figure->toString() . "\n";
                    }
                    break;
                case 3:
                    echo "Au revoir!\n";
                    break;
                default:
                    echo "Choix invalide.\n";
            }
        } while ($choice != 3);
    }
}