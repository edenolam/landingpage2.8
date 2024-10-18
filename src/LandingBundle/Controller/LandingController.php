<?php

namespace LandingBundle\Controller;

use Datetime;
use Exception;
use LandingBundle\Entity\Css;
use LandingBundle\Entity\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use LandingBundle\Entity\Landing;
use LandingBundle\Form\LandingType;
use LandingBundle\Entity\Redactionnel;
use LandingBundle\Form\RedactionnelType;
use LandingBundle\Entity\Lien;
use LandingBundle\Form\LienType;


class LandingController extends Controller
{
    /**
     * @return Response
     */
    public function indexAction()
    {
        $pages = $this->getDoctrine()->getRepository(Landing::class)->findBy(array('publie' => 1));
        return $this->render('LandingBundle:Default:indextest.html.twig', array(
            "pages" => $pages
        ));
    }

    /**
     * @return Response
     */
    public function listerAction()
    {
        $em = $this->getDoctrine()->getManager();
        $pages = $em->getRepository(Landing::class)->findBy([], ['date' => 'DESC']);
        return $this->render('LandingBundle:Landings:lister.html.twig', array(
            "pages" => $pages
        ));
    }

    public function testExistUrl($url) // test si l'url existe par rapport au titre
    {
        $em = $this->getDoctrine()->getManager();
        // trouve toutes les url dans la table landing
        $existe = $em->getRepository("LandingBundle:Landing")->findBy(array("url" => $url));
        if ($existe === null or ($existe !== null and (is_array($existe) and count($existe) == 0))) {
            return false;
        } else {
            return true;
        }
    }

    public function genereUrl($titre)
    {
        $slugify = $this->get("landing.slugify");
        $url = $slugify->slugify($titre);
        $compteur = 0;
        while ($this->testExistUrl($url)) {
            $compteur++;
            $url = $slugify->slugify($titre) . "-" . $compteur;
        }
        return $url;
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Response
     * @throws Exception
     */
    public function ajouterAction(Request $request)
    {
        $landing = new Landing();
        $form = $this->createForm(LandingType::class, $landing);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $landing = $form->getData();
            $landing->setAuteur($this->getUser());
            $landing->setDate(new \Datetime("now"));
            $landing->setDateModif(new \Datetime("now"));

            // Générer l'URL en fonction du titre
            $url = $this->get("landing.slugify")->slugify($landing->getTitre());

            // Vérifier si le titre existe déjà dans la base de données
            $existingLanding = $em->getRepository('LandingBundle:Landing')->findOneBy(['titre' => $landing->getTitre()]);

            // Si le titre existe, générer un titre unique
            if ($existingLanding) {
                $counter = 1;
                $newTitle = $landing->getTitre() . ' ' . $counter;
                while ($em->getRepository('LandingBundle:Landing')->findOneBy(['titre' => $newTitle])) {
                    $counter++;
                    $newTitle = $landing->getTitre() . ' ' . $counter;
                }
                $landing->setTitre($newTitle);
            }

            // Vérifier si l'URL existe déjà dans la base de données
            $existingUrlLanding = $em->getRepository('LandingBundle:Landing')->findOneBy(['url' => $url]);

            // Si l'URL existe, générer une URL unique
            if ($existingUrlLanding) {
                $urlCounter = 1;
                $newUrl = $url . '-' . $urlCounter; // Ajout d'un suffixe à l'URL
                while ($em->getRepository('LandingBundle:Landing')->findOneBy(['url' => $newUrl])) {
                    $urlCounter++;
                    $newUrl = $url . '-' . $urlCounter;
                }
                $landing->setUrl($newUrl);
            } else {
                // Sinon, utiliser l'URL générée
                $landing->setUrl($url);
            }
            $em->persist($landing);
            $em->flush();

            $this->addFlash('success', 'Landing créé avec succès !');
            return $this->redirectToRoute('admin_landing_liste');
        }
        return $this->render('LandingBundle:Landings:ajouter.html.twig', array(
            'landing' => $landing,
            'form' => $form->createView(),
        ));
    }


    /**
     * @param Request $request
     * @param $id
     * @return RedirectResponse|Response
     * @throws Exception
     */
    public function modifierAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $landing = $em->getRepository(Landing::class)->find($id);
        $form = $this->createForm(LandingType::class, $landing);
        $ancienTitre = $landing->getTitre();
        $ancienUrl = $landing->getUrl();

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $landing = $form->getData();
            $landing->setDateModif(new Datetime("now"));

            if ($ancienTitre != $landing->getTitre()) {
                $url = $this->genereURL($landing->getTitre());
                $landing->setUrl($url);
            }
            $em->flush();

            $this->addFlash('success', 'landing modifié avec success !');

            return $this->redirectToRoute('admin_landing_modif', array('id' => $landing->getId()));
        }
        $redacvide = new Redactionnel();
        $formRedac = $this->createForm(RedactionnelType::class, $redacvide);
        $lienvide = new Lien();
        $formLien = $this->createForm(LienType::class, $lienvide);

        //formulaire ajout ckeditor et lien

        return $this->render('LandingBundle:Landings:modifier.html.twig', array(
            "landing" => $landing,
            "form" => $form->createView(),
            "formRedac" => $formRedac->createView(),
            "formLien" => $formLien->createView()
        ));
    }
    // recuperation de toutes les informations
    /**
     * @param Request $request
     * @return Response
     */
    public function previsualiserAction(Request $request)
    {
        $url = $request->get("url");
        $pages = $this->getDoctrine()->getRepository(Landing::class)->findPageUrl($url);
        $templates = $this->getDoctrine()->getRepository(Template::class)->findTemplateAsc();
        $styles = $this->getDoctrine()->getRepository(Css::class)->findCssAsc();

        return $this->render('LandingBundle:Landings:previsualiser.html.twig', array(
            "pages" => $pages,
            "templates" => $templates,
            "styles" => $styles
        ));
    }
    //AJAX ! modifie puis retourne le nouveau statut d'un document

    /**
     * @param Request $request
     * @return Response
     */
    public function masquerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Landing");
        $id = $request->get("id");
        $response = array();
        if ($request->getMethod() === "POST" && $id !== null) {
            $page = $rp->find($id);
            if ($page !== null) {
                $page->setPublie(abs($page->getPublie() - 1));
                $em->flush();
                $response = array("retour" => true, "statut" => $page->getPublie());
            } else {
                $response = array("retour" => false, "erreur" => "Pages non trouvé");
            }
        } else {
            $response = array("retour" => false, "erreur" => "Requête invalide");
        }
        return new Response(json_encode($response));
    }
}
