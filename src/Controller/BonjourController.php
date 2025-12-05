<?php 
namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;


class BonjourController extends AbstractController {
    #[Route('bonjour/{parametre}', name: 'bonjour', requirements: ['parametre' => '[a-zA-Z]+'], methods: ['GET'])]
    function bonjour(Request $request, $parametre) {
        //return new Response('Bonjour !');
        //return $this->render('base.html.twig');
        //return $this->redirectToRoute('/');

        // Déclaration et initialisation de la variable $titre
        $titre = "Liste des utilisateurs";
        // Déclaration et initialisation du tableau stockant une liste d'utilisateurs.
        $listeUtilisateurs = ["Jean", "Pierre", "Louis", "Oliver"];

        /* Appel de la méthode render
        deux paramètres attendus :
        - le nom de la vue (=template)
        - Un tableau associatif contenant les paramètres à passer au template
        - L'association se fait entre les variables twig entre quottes et les variables php préfixées par un $ */
        
        return $this->render('bonjour.html.twig', ['titreDeLaPage' => $titre, 'tabUtilisateur' => $listeUtilisateurs, 'parametre' => $parametre]);

        //var_dump($request->query);
        //die;

        /* Déclaration d'une variable $paramètres qui contient l'ensemble des paramètres de la requêtes GET */
        /*$parametres = $request->query->all();*/
        /* Traitement pour afficher chaque paramètres */
        /*$message = "Les paramètres qui ont été passés par l'URL sont : <br>";
        foreach ($parametres as $key => $value) {
            $message = $message . ' - ' . $key . ' : ' . $value . '<br>';
        }
        return new Response($message);*/
    }
    #[Route('bienvenue', name: 'bienvenue')]
    function bienvenue() {
        return $this->render('bienvenue.html.twig');
    }
    #[Route('bienvenue/{nom}', name: 'bienvenueAvecNom')]
    function bienvenueAvecNom($nom) {
        return new Response('Bienvenue ' . $nom);
    }
}
?>