<?php 
namespace App\Formulaire;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use App\Entity\Categorie;
use App\Entity\Livraison;


class AnnonceType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('titre', TextType::class)
        ->add('auteur', TextType::class)
        ->add('contenu', TextareaType::class)
        ->add('maCategorie', EntityType::class, ['class' => Categorie::class,'choice_label' => 'libelle',])
        ->add('lesLivraisons', EntityType::class, ['class' => Livraison::class,'choice_label' => 'mode_livraison','multiple' => true,'expanded' => true,])
        ->add('sauvegarde', SubmitType::class);
        
    }
    
}

?>