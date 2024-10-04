<?php

namespace LandingBundle\Controller;

use LandingBundle\Repository\TemplateRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use LandingBundle\Entity\Template;
use LandingBundle\Form\TemplateType;
use Symfony\Component\HttpFoundation\Response;

/**
 *
 */
class TemplateController extends Controller
{

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/templates/lister", name="template")
     */
    public function listerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $templates = $em->getRepository(Template::class)->findBy([], ["nom" => "asc"]);
        return $this->render('LandingBundle:Templates:lister.html.twig', array(
            "templates" => $templates
        ));
    }

    //ajouter

    /**
     * @param Request $request
     * @return RedirectResponse|Response
     * @Route("/admin/templates/ajouter", name="template_ajout")
     */
    public function ajouterAction(Request $request)
    {
        $template = new Template();
        $form = $this->createForm(TemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $template = $form->getData();
            $fichier = $form["fichier"]->getData();
            if ($fichier !== null) {
                $final = $this->container->get('landing.upload_template')->upload($fichier, $template->getNom(), "html.twig");
                $template->setFichier($final);
            }
            $em->persist($template);
            $em->flush();
            $this->addFlash('success', 'Template ajouté avec succes');
            return $this->redirectToRoute('template');
        }
        return $this->render('LandingBundle:Templates:ajouter.html.twig', array(
            'template' => $template,
            'form' => $form->createView()
        ));
    }

    /**
     * @param Request $request
     * @param $id
     * @return RedirectResponse|Response
     * @Route("/admin/templates/modifier/{id}", name="template_modif", requirements={"\d+"})
     */
    public function modifierAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $template = $em->getRepository(Template::class)->find($id);
        $form = $this->createForm(TemplateType::class, $template);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $template = $form->getData(); // récupère les données du formulaire
            $fichier = $form["fichier"]->getData();
            if ($fichier !== null) {
                $serviceFichiersTemplate = $this->get("landing.upload_template"); // obtient le service
                $final = $serviceFichiersTemplate->remplace($fichier, $template->getFichier(), $template->getNom(), "html.twig");
                $template->setFichier($final);
            }
            $em->flush();
            $this->addFlash('notice', 'Template bien modifié');
            return $this->redirectToRoute("template_modif", array('id' => $template->getId()));
        }

        return $this->render('LandingBundle:Templates:modifier.html.twig', array(
            'template' => $template,
            'form' => $form->createView(),
            'serviceFichiersTemplate' => $this->get("landing.upload_template") // passe l'objet réel
        ));
    }


    /**
     * Action pour changer le modèle associé à des pages spécifiques.
     *
     * Cette action permet à l'utilisateur de changer le modèle de page associé à des pages spécifiques en sélectionnant un nouveau modèle parmi ceux disponibles.
     *
     * @param Request $request La requête HTTP entrante.
     * @return RedirectResponse|Response Une réponse HTTP de redirection ou de rendu de vue.
     *
     * @Route("/admin/templates/changer/{id}", name="template_changer")
     */
    public function changerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Template");
        $id = $request->get("id");
        $templateOriginal = $rp->find($id);
        $templates = $rp->findAll();
        $elements = array();

        foreach ($templates as $template) {
            $elements[] = array("idcible" => $template->getId(), "label" => $template->getNom());

        }

        if ($request->getMethod() === "POST") {
            $idcible = $request->get("cible");
            $cible = $rp->find($idcible);

            foreach ($templateOriginal->getPages() as $page) {
                $page->setTemplate($cible);
            }

            $em->flush();
            return $this->redirectToRoute('template_supprime', array("id" => $id));
        }
        return $this->render('LandingBundle:Admin:changer.html.twig', array(
            "elements" => $elements,
            "original" => $id
        ));
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     * @Route("/admin/templates/supprimer", name="template_supprime")
     */

    public function supprimerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $id = $request->get("id");
        $template = $em->getRepository(Template::class)->find($id);
        if (count($template->getPages()) > 0) {
            //il a des pages relié → redirection pour changer template
            return $this->redirectToRoute("template_changer", array(
                'id' => $template->getId()
            ));
        } else {  //archive le document et supprime l'enregistrement

            // archive le fichier dans le dossier archive s'il n'est pas vide
            if ($template->getFichier() !== null && $template->getFichier() !== "") {
                $this->get("landing.upload_template")->archive($template->getFichier());

            }

            // supprime l'enregistrement dans la bdd
            $em->remove($template);
            $em->flush();

        }


        return $this->redirectToRoute("template");
    }

}

