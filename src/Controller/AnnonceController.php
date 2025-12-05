<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Annonce;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Formulaire\AnnonceType;
use App\Repository\AnnonceRepository;

class AnnonceController extends AbstractController
{
    #[Route('listeAnnonces', name: 'ListeAnnonces')]
    function listeAnnonce(ManagerRegistry $doctrine)
    {
        /* Création de l'objet $entityManager responsable de l'enregistrement et de la récupération des objets dans la base de données. */
        $entityManager = $doctrine->getManager(); 
        // Recupération de la liste de toutes les annonces
        $listeannonces = $entityManager->getRepository (Annonce::class) -> findAll();
        /* Appel de la vue permettant l'affichage de la liste des annonces
        en lui passant la liste des annonces précédemment récupérées */
        return $this->render('listeannonces.html.twig', ['listeannonces' => $listeannonces]);
    }


    #[Route('annonce', name: 'annonce')]
    function ajoutAnnonce(Request $requeteHTTP, ManagerRegistry $doctrine)
    {
        $annonce = new Annonce();
        $formulaireAnnonce = $this->createForm(AnnonceType::class, $annonce);
        $formulaireAnnonce->handleRequest($requeteHTTP);
        if ($formulaireAnnonce->isSubmitted() && $formulaireAnnonce->isValid()) {
            /* Récupération d'un objet contenant les valeurs saisies dans le formulaire */
            $utilisateurAnnonce = $formulaireAnnonce->getData();
            /* Création d'un objet $entityManager qui va s'occuper de toutes nos entités 
            et permet les intéractions entre entités et base de données */
            $entityManager = $doctrine->getManager();
            /* Demande à l'entityManager de faire persister l'objet que l'ont vient de créer, $utilisateurInfos 
            La méthode persist prépare l'opération */
            $entityManager->persist($utilisateurAnnonce);
            /* Demande d'exécution de l'opération par la méthode flush */
            $entityManager->flush();
            return $this->redirectToRoute('ListeAnnonces');
    }
    return $this->render('annonceform.html.twig', ['annonceform' => $formulaireAnnonce->createView()]);
    }


    #[Route('detailAnnonce/{id}', name: 'detailAnnonce')]
    function detailAnnonce($id, ManagerRegistry $doctrine)
    {
        $annonce = $doctrine->getRepository (Annonce::class) -> find($id);
        return $this->render('detailAnnonce.html.twig', ['annonce' => $annonce, 'categorie' => $annonce->getMaCategorie(), 'livraison' => $annonce->getLesLivraisons(),]);
    }


    #[Route('suppAnnonce/{id}', name: 'suppAnnonce')]
    function suppAnnonce($id, ManagerRegistry $doctrine)
    {
        $entityManager = $doctrine->getManager();
        $annonce = $doctrine->getRepository(Annonce::class)->find($id);
        $entityManager->remove($annonce);
        $entityManager->flush($annonce);
        return $this->redirectToRoute('ListeAnnonces');
    }
    
    #[Route('modifAnnonce/{id}', name: 'modifAnnonce')]
    function modifierAnnonce($id, Request $requeteHTTP, ManagerRegistry $doctrine)
    {
        $annonce = $doctrine->getRepository(Annonce::class)->find($id);

        $formulaireAnnonce = $this->createForm(AnnonceType::class, $annonce);
        $formulaireAnnonce->handleRequest($requeteHTTP);

        if ($formulaireAnnonce->isSubmitted() && $formulaireAnnonce->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->flush();
            return $this->redirectToRoute('ListeAnnonces');
        }
        return $this->render('annonceform.html.twig', ['annonceform' => $formulaireAnnonce->createView()]);
    }

    #[Route('detailAnnonce/', name: 'detailTome100')]
    function annoncePrecise(ManagerRegistry $doctrine)
    {
        $annonce = $doctrine->getRepository (Annonce::class) -> findOneBy(['titre' => 'Tome 100']);
        return $this->render('detailAnnonce.html.twig', ['annonce' => $annonce, 'categorie' => $annonce->getMaCategorie(), 'livraison' => $annonce->getLesLivraisons(),]);
    }

    #[Route('annoncesAuteur/', name: 'annoncesdeAuteur')]
    function topAnnoncesAuteur(ManagerRegistry $doctrine)
    {
        $annonces = $doctrine->getRepository(Annonce::class)->findBy(['auteur' => 'Oda'], ['titre' => 'ASC'], 2);

        return $this->render('listeannonces.html.twig', ['listeannonces' => $annonces]);
    }

    #[Route('Annoncemot', name: 'annonceMot')]
    function annonceMot(AnnonceRepository $repository): Response
    {
        $annonces = $repository->findByExampleField();
        return $this->render('listeannonces.html.twig', ['listeannonces' => $annonces]);
    }

    #[Route('detailVoiture', name: 'detail_voiture')]
    function detailCanape(AnnonceRepository $repository): Response
    {
        $annonce = $repository->findOneBySomeField(null);
        return $this->render('detailAnnonce.html.twig', ['annonce' => $annonce,'categorie' => $annonce->getMaCategorie(),'livraison' => $annonce->getLesLivraisons()]);
    }

    #[Route('annonceStats', name: 'annonces_stats')]
    public function statistiques(AnnonceRepository $repository): Response
    {
        $total = $repository->countTotalAnnonces();
        $stats = $repository->countByCategorie();

        return $this->render('stats.html.twig', ['totalAnnonces' => $total,'statsParCategorie' => $stats]);
    }


    #[Route('testrepo', name: 'test_repository')]
    public function testRepository(ManagerRegistry $doctrine): Response
    {
        $repository = $doctrine->getRepository(Annonce::class);

        // Test de findAll()
        $toutesLesAnnonces = $repository->findAll();

        // Test de find() recherche l'annonce avec l'ID 
        $annonceId1 = $repository->find(1);

        // Test de findBy() recherche par auteur
        $annoncesAuteur = $repository->findBy(['auteur' => 'Oda']);

        // Test de findOneBy() recherche une annonce avec un titre précis
        $AnnonceSpecifique = $repository->findOneBy(['titre' => 'Tome 100']);

        return $this->render('test_repo.html.twig', [
            'listeComplete' => $toutesLesAnnonces,
            'annonce1' => $annonceId1,
            'annoncesAuteur' => $annoncesAuteur,
            'annonceTitre' => $AnnonceSpecifique
        ]);
    }
}
?>