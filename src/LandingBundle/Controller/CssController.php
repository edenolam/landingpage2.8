<?php 
namespace LandingBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use LandingBundle\Entity\Css;
use LandingBundle\Form\CssType;
use Symfony\Component\HttpFoundation\Response;

class CssController extends Controller
{

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/styles/lister", name="css")
     */
    public function listerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $styles = $em->getRepository(Css::class)->findBy([], ["nom" => "asc"]);
        return $this->render('LandingBundle:Css:lister.html.twig', array(
            "styles" => $styles,
        ));
    }

    //ajouter

    /**
     * @param Request $request
     * @return RedirectResponse|Response
     * @Route("/admin/styles/ajouter", name="css_ajout")
     */
    public function ajouterAction(Request $request)
    {
      $css = new Css();
      $em = $this->getDoctrine()->getManager();
      $repcss = $em->getRepository("LandingBundle:Css");

      $form = $this->createForm(CssType::class,$css);
      $form->handleRequest($request);
      if ($form->isSubmitted() && $form->isValid()){
            $css = $form->getData();
            $fichier = $form["fichier"]->getData(); 
            if ($fichier !== null){
                $final = $this->get("landing.upload_css")->upload($fichier, $css->getNom(), "css");
                $css->setFichier($final);
            }
            $fichierLess = $form["fichierLess"]->getData();
            if ($fichierLess !== null) {
                $final = $this->get("landing.upload_css")->upload($fichierLess, $css->getNom(), "less");
                $css->setFichierLess($final);
            }
            $em->persist($css);
            $em->flush();
            $this->addFlash('success', 'Style creé avec succes !');
            return $this->redirectToRoute('css');
       }

      return $this->render('LandingBundle:Css:ajouter.html.twig', array(
          'css' => $css,
          'form' => $form->createView()
      ));

  }

    /**
     * @param Request $request
     * @return RedirectResponse|Response
     * @Route("/admin/styles/modifier", name="css_modif")
     */
      public function modifierAction(Request $request)
      {
          $em = $this->getDoctrine()->getManager();
          $rp = $em->getRepository("LandingBundle:Css");
          $id = $request->get("id");
          $css = $rp->find($id);
          $form = $this->createForm(CssType::class, $css);
          $form->handleRequest($request);

            if($form->isSubmitted() && $form->isValid()){
                $css=$form->getData();
                $fichier = $form["fichier"]->getData();
                if ($fichier !== null) {
                      $final=$this->get("landing.upload_css")->remplace($fichier, $css->getFichier(), $css->getNom(), "css");
                      $css->setFichier($final);
                }

                $fichierLess = $form["fichierLess"]->getData(); 
                if ($fichierLess !== null) {
                      $final=$this->get("landing.upload_css")->remplace($fichierLess, $css->getFichierLess(), $css->getNom(), "less");
                      $css->setFichierLess($final);
                }

                $em->flush();
                $this->addFlash('success', 'style modifié avec success !');

                return $this->redirectToRoute("css_modif", array('id'=>$css->getId()));

            }
              return $this->render('LandingBundle:Css:modifier.html.twig', array(
                  "css"=>$css,
                  'form' => $form->createView(),
                  'serviceFichiersCss' => $this->get("landing.upload_css")
              ));
      }


    /**
     * Action pour changer le style associé à des pages spécifiques.
     *
     * Cette action permet à l'utilisateur de changer le style CSS associé à des pages spécifiques en sélectionnant un nouveau style parmi ceux disponibles.
     *
     * @param Request $request La requête HTTP entrante.
     * @return RedirectResponse|Response Une réponse HTTP de redirection ou de rendu de vue.
     *
     * @Route("/admin/styles/changer/{id}", name="css_changer")
     */
    public function changerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Css");
        $id = $request->get("id");
        $cssOriginal = $rp->find($id);
        $css = $rp->findAll();
        $elements = array();
        foreach ($css as $style) {
            $elements[] = array("idcible" => $style->getId(), "label" => $style->getNom());
        }
        if ($request->getMethod() === "POST") {
            $idCible = $request->get("cible");
            $cible = $rp->find($idCible);
            foreach ($cssOriginal->getPages() as $page) {
                $page->setCss($cible);
            }
            $em->flush();
            $this->addFlash('success', 'Style modifié avec succès !');
            return $this->redirectToRoute('css_supprime', array("id" => $id));
        }
        return $this->render('LandingBundle:Admin:changer.html.twig', array(
            "elements" => $elements,
            "original" => $id
        ));
    }




    /**
     * Action pour supprimer un style CSS.
     *
     * Cette action permet de supprimer un style CSS de la base de données. Si le style est associé à des pages, l'utilisateur est redirigé vers une page pour changer le style associé aux pages concernées. Sinon, le style est archivé et l'enregistrement est supprimé de la base de données.
     *
     * @param Request $request La requête HTTP entrante.
     * @return RedirectResponse Une réponse HTTP de redirection.
     *
     * @Route("/admin/styles/supprimer", name="css_supprime")
     */
    public function supprimerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $repCss = $em->getRepository("LandingBundle:Css");
        $id = $request->get("id");
        $css = $repCss->find($id);
        if (count($css->getPages()) > 0) {
            // Il y a des pages associées, redirection vers la page pour changer le style
            return $this->redirectToRoute("css_changer", array('id' => $css->getId()));
        } else {
            // Aucune page associée, archivage du fichier et suppression de l'enregistrement
            if ($css->getFichier() !== null && $css->getFichier() !== "") {
                $final = $this->get("landing.upload_css")->archive($css->getFichier());
            }
            if ($css->getFichierLess() !== null && $css->getFichierLess() !== "") {
                $final = $this->get("landing.upload_css")->archive($css->getFichierLess());
            }
            $em->remove($css);
            $em->flush();
            $this->addFlash('success', 'Style supprimé avec succès !');
        }
        return $this->redirectToRoute("css");
    }



     


}

