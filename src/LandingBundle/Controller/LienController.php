<?php

namespace LandingBundle\Controller;

use Doctrine\ORM\NonUniqueResultException;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use LandingBundle\Form\LienType;
use LandingBundle\Entity\Lien;


class LienController extends Controller
{

    //contenu principal boucle des contenu redactionnel
    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/liens/recuperer", name="lien_recup")
     */
    public function recupererAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Landing");
        $id = $request->get("id");
        $landing = $rp->find($id);
        $content = "";
        $liens = $em->createQueryBuilder()
            ->select("lien")
            ->from("LandingBundle:Lien", "lien")
            ->andWhere("lien.page = :landing")
            ->addOrderBy("lien.ordre", "asc")
            ->setParameters(array("landing" => $landing))
            ->getQuery()
            ->getResult();

        foreach ($liens as $lien) {
            $content .= $this->rendu($request, $lien->getId());
        }
        if ($content == "") {
            $content = "Aucun lien associé";
        }
        return new Response($content);
    }


    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/liens/ajouter", name="lien_ajout")
     */
    public function ajouterAction(Request $request)
    {
        $lien = new Lien();
        $em = $this->getDoctrine()->getManager();
        $repLien = $em->getRepository('LandingBundle:Lien');
        $repLanding = $em->getRepository('LandingBundle:Landing');
        $id = $request->get('id');//landing
        $landing = $repLanding->find($id);

        $form = $this->createForm(LienType::class, $lien);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $lien = $form->getData();//pour recuperate l'information du formulaire n'est pas lié a l'entitee
            $lien->setPage($landing);
            $prochainordre = $repLien->prochainOrdre($landing);
            $lien->setOrdre($prochainordre);
            $lien->setMasque(0);
            $em->persist($lien);
            $em->flush();
            $this->addFlash('success', 'Lien ajouté avec succes !');
            $lienFinal = $this->rendu($request, $lien->getId());
            return new Response($lienFinal);
        }
        return new Response("echec");


    }

    //sous contenu affichage de chaque plan
    public function rendu(Request $request, $idlien = null)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Lien");
        $idlien = ($idlien === null) ? $request->get("idlien") : $idlien;
        $lien = $rp->find($idlien);
        $form = $this->createForm(LienType::class, $lien);
        $form->handleRequest($request);

        return $this->renderView('LandingBundle:Liens:modifier.html.twig', array(
            "lien" => $lien,
            'form' => $form->createView()
        ));

    }

    //modifier le lien issu de la bdd

    /**
     * @param Request $request
     * @param $id
     * @return Response
     * @Route("/admin/liens/modifier/{id}", name="lien_modif")
     */
    public function modifierAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $lien = $this->getDoctrine()->getRepository("LandingBundle:Lien")->find($id);
        $form = $this->createForm(LienType::class, $lien);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $lien = $form->getData();
            $em->flush();// execute pile d'instruction

        }

        return new Response(json_encode(array("retour" => true)));
    }

    //supprimer lien

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/liens/supprimer", name="lien_supprime")
     */
    public function supprimerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Lien");
        $id = $request->get("id");
        $lien = $rp->find($id);

        $q = $em->createQuery("UPDATE LandingBundle:Lien ln SET ln.ordre = (ln.ordre - 1) WHERE ln.ordre > :ordre")->setParameters(array("ordre" => $lien->getOrdre()));
        $q->execute();
        $em->remove($lien);
        $em->flush();
        $this->addFlash('notice', 'lien bien supprimé');

        return new Response(json_encode(array("retour" => true, "id" => $id)));
    }

    //AJAX ! modifie puis retourne le nouveau statut d'un document

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/liens/masquer", name="lien_masque")
     */
    public function masquerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Lien");
        $id = $request->get("id");
        $response = array();
        if ($id !== null) {
            $lien = $rp->find($id);
            if ($lien !== null) {
                $lien->setMasque(abs($lien->getMasque() - 1));//valeur absolue
                $em->persist($lien);
                $em->flush();

                $response = array("retour" => true, "statut" => $lien->getMasque());
            } else {
                $response = array("retour" => false, "erreur" => "non masqué");
            }
        } else {
            $response = array("retour" => false, "erreur" => "Requête invalide");
        }
        return new Response(json_encode($response));
        //Retourne la représentation JSON d'une valeur

    }

    // inversion des liens

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/liens/inverser", name="lien_inverse")
     * @throws NonUniqueResultException
     */
    public function inverserAction(Request $request)
    {
        $idlien = $request->get('id');
        $direction = $request->get("direction");
        $em = $this->getDoctrine()->getManager();
        $repLien = $em->getRepository("LandingBundle:Lien");
        $lien = $repLien->find($idlien);
        $currentOrdre = $lien->getOrdre();
        $nextOrdre = ($direction == "haut") ? $currentOrdre - 1 : $currentOrdre + 1;
        $q = $repLien->createQueryBuilder("lien")
            ->where('lien.ordre = :ordre')
            ->andWhere('lien.idLanding = :landing')
            ->setParameters(array(
                "ordre" => $nextOrdre,
                "landing" => $lien->getPage()->getId(),
            ));
        $swap = $q->getQuery()->setMaxResults(1)->getOneOrNullResult();
        if ($swap !== null) {
            $lien->setOrdre($nextOrdre);
            $swap->setOrdre($currentOrdre);
            $em->flush();
            return new Response(json_encode(array("retour" => true, "old" => $currentOrdre, "next" => $nextOrdre)));
        }
        return new Response(json_encode(array("retour" => false)));


    }
}
