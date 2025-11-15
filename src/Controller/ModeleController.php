<?php

namespace App\Controller;

use App\Repository\ModeleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ModeleController extends AbstractController
{
    #[Route('/modele', name: 'app_modele')]
    public function index(): Response
    {
        return $this->render('modele/index.html.twig', [
            'controller_name' => 'ModeleController',
        ]);
    }
    #[Route('/add', name: 'modele_add')]
public function add(ModeleRepository $repo): Response
    {
        $modele=$repo->addModele('clio','france');
        return new Response('modele ajouté avec id : '.$modele->getId());
    }
#[Route('/list',name:'modele_list')]
public function list(ModeleRepository $repo): Response
{
   $modeles=$repo->findAllModele();
   $output='<h2>Liste des modeles</h2>';
   foreach($modeles as $m ){
       $output.='<li>ID:{$m->getId()}|libelle:{$m->getLibelle()}|pays:{$m->getPays()}</li>';

   }
   $output.="</ul>";
   return new Response($output);
}
#[Route ('/update/{id}', name: 'modele_update')]
public function update(ModeleRepository $repo, int $id): Response
{
    $rows=$repo->updateModele($id,'megane','france');
    return new Response("modele mis a jour :{$rows}");
}

#[Route('/delete/{id}', name: 'modele_delete')]
public function del(ModeleRepository $repo, int $id): Response
{
    $rows=$repo->deleteModele($id);
    return new Response("modele supprime :{$rows}");
}


}
