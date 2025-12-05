<?php 
namespace App\Controller;

use App\Formulaire\UtilisateurType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\UtilisateurAppli;


class UtilisateurController extends AbstractController {
    #[Route('FormUtilisateur', name: 'formulaireutilisateur')]
    function appelFormUtilisateur(Request $requeteHTTP, ManagerRegistry $doctrine) {
        $utilisateur = new UtilisateurAppli();
        $formulaireUtilisateur = $this->createForm(UtilisateurType::class, $utilisateur);
        $formulaireUtilisateur->handleRequest($requeteHTTP);
        if ($formulaireUtilisateur->isSubmitted() && $formulaireUtilisateur->isValid()) {
            /* Récupération d'un objet contenant les valeurs saisies dans le formulaire */
            $utilisateurAppli = $formulaireUtilisateur->getData();
            /* Création d'un objet $entityManager qui va s'occuper de toutes nos entités 
            et permet les intéractions entre entités et base de données */
            $entityManager = $doctrine->getManager();
            /* Demande à l'entityManager de faire persister l'objet que l'ont vient de créer, $utilisateurInfos 
            La méthode persist prépare l'opération */
            $entityManager->persist($utilisateurAppli);
            /* Demande d'exécution de l'opération par la méthode flush */
            $entityManager->flush();
            return new Response('Formulaire validé');
        } else {
            return $this->render('utilisateurform.html.twig', ['utilisateurform' => $formulaireUtilisateur->createView()]);
        }
    }
}

?>