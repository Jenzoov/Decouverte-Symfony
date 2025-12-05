<?php
namespace App\Formulaire;

use Dom\Text;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;

class UtilisateurType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('nom', TextType::class)
        ->add('email', EmailType::class)
        ->add('date', DateType::class
        , [
            'widget' => 'choice',
            'years' => range(1960, date('Y'))
        ])
        ->add('sauvegarde', SubmitType::class);
    }
}
?>