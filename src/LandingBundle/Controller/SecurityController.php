<?php
namespace LandingBundle\Controller;

use LandingBundle\Entity\Auteur;
use LandingBundle\Form\ForgotPasswordType;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
class SecurityController extends Controller
{
    public function loginAction()
    {
        // Obtenez le service via le conteneur
        $authenticationUtils = $this->get('security.authentication_utils');

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('LandingBundle:security:login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    public function forgotPasswordAction(Request $request)
    {
        $form = $this->createForm(ForgotPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $email = $data['email'];

            // Chercher l'utilisateur par email
            $auteur = $this->getDoctrine()->getRepository(Auteur::class)->findOneBy(['email' => $email]);

            if ($auteur) {
                // Générer un nouveau mot de passe temporaire
                $newPassword = bin2hex(random_bytes(16)); // Nouveau mot de passe
                $auteur->setPassword(password_hash($newPassword, PASSWORD_BCRYPT)); // Hashage du mot de passe

                // Sauvegarder le nouveau mot de passe dans la base de données
                $em = $this->getDoctrine()->getManager();
                $em->persist($auteur);
                $em->flush();

                // Envoyer l'email avec le nouveau mot de passe
                $message = (new \Swift_Message('Réinitialisation de votre mot de passe'))
                    ->setFrom('noreply@votreapp.com')
                    ->setTo($auteur->getEmail())
                    ->setBody(
                        $this->renderView(
                            'LandingBundle:Emails:reset_password.html.twig',
                            ['newPassword' => $newPassword]
                        ),
                        'text/html'
                    );

                $this->get('mailer')->send($message);

                $this->addFlash('success', 'Un email avec un lien de réinitialisation a été envoyé à votre adresse.');
                return $this->redirectToRoute('landing_forgot_password'); // Redirection vers la page
            }

            return new Response("Aucun utilisateur trouvé avec cet email.");
        }

        return $this->render('LandingBundle:security:forgot_password.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}




