<?php

namespace LandingBundle\Controller;

use Datetime;
use Exception;
use LandingBundle\Entity\Css;
use LandingBundle\Entity\Template;
use LandingBundle\Repository\CssRepository;
use LandingBundle\Repository\LandingRepository;
use LandingBundle\Repository\TemplateRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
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
     * @Route("/")
     */
    public function indexAction()
    {
        return $this->render('LandingBundle:Default:index.html.twig');
    }

    /**
     * @return Response
     * @Route("/admin/pages/lister", name="admin_landing_liste")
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
     * @Route("/admin/pages/ajouter", name="admin_landing_ajout")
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
            // tester si l'url créé en fonction du titre existe deja en bdd???)
            $url = $this->genereURL($landing->getTitre());
            $landing->setUrl($url);
            $landing->setUrl($this->get("landing.slugify")->slugify($landing->getTitre()));//formate l'url en fonction du titre
            $em->persist($landing);
            $em->flush();
            $this->addFlash('success', 'landing creé avec success !');
            return $this->redirectToRoute('admin_landing_liste');
        }
        return $this->render('LandingBundle:Landings:ajouter.html.twig', array(
            'landing' => $landing,
            'form' => $form->createView()
        ));
    }


    /**
     * @param Request $request
     * @param $id
     * @return RedirectResponse|Response
     * @throws Exception
     * @Route("/admin/pages/modifier/{id}", name="admin_landing_modif")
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
     * @Route("/previsualisation/{url}", name="previsualisation")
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
     * @Route("/admin/pages/masquer", name="admin_landing_masquer")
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
