<?php

namespace LandingBundle\Controller;

use App\DataFixtures\UserFixtures;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use LandingBundle\Entity\Auteur;
use LandingBundle\Form\AuteurType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuteurController extends Controller
{

    /**
     * @return Response
     * @Route("/admin/auteurs/liste", name="auteurs_list")
     */
    public function listerAction()
    {
        $auteurs = $this->getDoctrine()->getRepository(Auteur::class)->findAll();
        return $this->render('LandingBundle:Auteurs:lister.html.twig', array(
            "auteurs" => $auteurs
        ));
    }

    /**
     * @Route("/admin/auteur/show/{id}", name="auteur_show")
     * @param $id
     * @return Response
     */
    public function show($id)
    {
        $auteur = $this->getDoctrine()->getRepository(Auteur::class)->find($id);
        return $this->render('LandingBundle:Auteurs:show.html.twig', array(
            'auteur' => $auteur
        ));
    }


    /**
     * @param Request $request
     * @return RedirectResponse|Response
     * @Route("/admin/auteur/ajout", name="auteur_ajout")
     */
    public function ajouterAction(Request $request)
    {
        $auteur = new Auteur();
        $em = $this->getDoctrine()->getManager();
        $encoder = $this->container->get('security.password_encoder');
        $form = $this->createForm(AuteurType::class, $auteur);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $auteur = $form->getData();
            $mdp1 = $auteur->getPassword();
            $encoded = $encoder->encodePassword($auteur, $mdp1);
            $auteur->setPassword($encoded);
            $em->persist($auteur);
            $em->flush();
            $this->addFlash('success', 'Auteur creé avec succes !');

            return $this->redirectToRoute("auteurs_list");
        }
        return $this->render('LandingBundle:Auteurs:ajouter.html.twig', array(
            'form' => $form->createView()
        ));

    }


    /**
     * @param Request $request
     * @param $id
     * @return RedirectResponse|Response
     * @Route("/admin/auteur/modifier/{id}", name="auteur_modif", requirements={"id":"\d+"})
     */
    public function modifierAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $auteur = $em->getRepository(Auteur::class)->find($id);
        $ancienpassword = $auteur->getPassword(); //ancien password de l'user ENCODE

        //return $this->redirectToRoute("auteur_modif");// redirection vers auteur_modif
        $encoder = $this->container->get('security.password_encoder');
        $form = $this->createForm(AuteurType::class, $auteur);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $auteur = $form->getData();
            $mdp1 = $auteur->getPassword(); //mot de passe récupéré par le formulaire
            if ($mdp1 == "") { //si mot de passe non rempli
                $auteur->setPassword($ancienpassword);// cree un mot de passe qui est l'ancien mot de passe == rien ne change
            } else { //mot de passe rempli : passe a l'encodage
                $encoded = $encoder->encodePassword($auteur, $mdp1);
                $auteur->setPassword($encoded);
            }
            $em->flush();

            $this->addFlash('success', 'Auteur modifié avec succes !');

            return $this->redirectToRoute("auteurs_list", array(
                'id' => $auteur->getId()
            ));

        }
        return $this->render('LandingBundle:Auteurs:modifier.html.twig', array(
            'form' => $form->createView()
        ));

    }


    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/auteur/changer/{id}", name="auteur_changer", requirements={"id":"\id+"})
     */
    public function changerAction(Request $request)
    {
        $auteur = new Auteur();
        // modifier les landing pages rattaché a l'auteur afin de le supprimer
        // toutes les landings pages relié a cet auteur seront transferé a l'auteur choisi dans le select
        $em = $this->getDoctrine()->getManager();
        $auteurs = $em->getRepository(Auteur::class)->findAll();
        $id = $request->get("id"); //id auteur original qu'on veut supprimer
        $auteurOriginal = $this->getDoctrine()->getRepository(Auteur::class, $auteur)->find($id);//recupere l'auteur que je veux modifier
        $elements = array();
        foreach ($auteurs as $auteur) {
            $elements[] = array(
                "idcible" => $auteur->getId(),
                "label" => $auteur->getNom()
            );
        }

        if ($request->getMethod() === "POST") {
            $idcible = $request->get("cible");
            $cible = $idcible->find($idcible);
            foreach ($auteurOriginal->getPages() as $page) {
                $page->setAuteur($cible);
            }
            $em->flush();
            $this->addFlash('success', 'Auteur supprimé avec succes !');
            return $this->redirectToRoute('auteur_supprime', array(
                "id" => $id
            ));
        }

        return $this->render('LandingBundle:Auteurs:changer.html.twig', array(
            "elements" => $elements,
            "original" => $id,
            "auteurOriginal" => $auteurOriginal
        ));
    }



    //supprimer auteur

    /**
     * @param Request $request
     * @return RedirectResponse
     * @Route("/admin/auteurs/supprimer/{id}", name="auteur_supprime", requirements={"id":"\d+"})
     */
    public function supprimerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $repAuteurs = $em->getRepository("LandingBundle:Auteur");
        $id = $request->get("id");
        $auteur = $repAuteurs->find($id);

        if (count($auteur->getPages()) > 0) {
            //l'auteur a supprimer a des pages -> si oui -> redirection pour reattribuer les pages a un autre auteur
            $this->addFlash('success', 'Auteur a des landing pages a reattribuer');
            return $this->redirectToRoute("auteur_changer", array(
                'id' => $auteur->getId()
            ));
        } else {
            //sinon pas de pages et on supprime l'auteur directement
            $em->remove($auteur);
            $em->flush();
            $this->addFlash('success', 'Auteur supprimé pas de pages !');
        }

        return $this->redirectToRoute("auteurs_list");

    }


}
