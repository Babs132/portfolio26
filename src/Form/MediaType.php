<?php

namespace App\Form;

use App\Entity\Media;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class MediaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('imageFile', FileType::class, [
                'label' => 'Image de la galerie',
                'mapped' => false,
                'required' => false,
            ])
            ->add('caption', TextType::class, [
                'label' => 'Légende (Optionnel)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control bg-white rounded-3 shadow-none',
                    'placeholder' => 'Description de l\'image...'
                ]
            ]);

        // Écouteur pour traiter l'upload et remplir le champ filename automatiquement
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            /** @var Media|null $media */
            $media = $event->getData();
            $form = $event->getForm();

            if (!$media) {
                return;
            }

            /** @var UploadedFile|null $file */
            $file = $form->get('imageFile')->getData();

            if ($file) {
                // Génération d'un nom de fichier unique
                $newFilename = md5(uniqid()) . '.' . $file->guessExtension();
                
                // Dossier de destination des images de couverture/galerie
                $destination = dirname(__DIR__, 2) . '/public/uploads/covers';
                
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }

                // Déplacement du fichier uploadé
                $file->move($destination, $newFilename);
                
                // Attribution du nom au champ filename de l'entité Media
                $media->setFilename($newFilename);
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Media::class,
        ]);
    }
}