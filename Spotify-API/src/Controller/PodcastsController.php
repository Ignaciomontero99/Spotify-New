<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Capitulo;
use App\Entity\Podcast;
use App\Entity\Usuario;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

class PodcastsController extends AbstractController
{
    public function podcastsList(Request $request, SerializerInterface $serializer): Response
    {
        if ($request->isMethod('GET')) {
            $podcasts = $this->getDoctrine()
                ->getRepository(Podcast::class)
                ->findAll();

            if (empty($podcasts)) {
                return new Response("No hay podcasts.", 404);
            }

            $podcastsList = [];
            foreach ($podcasts as $podcast) {
                $podcastsList[] = [
                    'Nombre del podcast' => $podcast->getTitulo(),
                    'Descripción' => $podcast->getDescripcion(),
                    'Fecha de lanzamiento' => $podcast->getAnyo()
                ];
            }

            $data = [
                'podcasts' => $podcastsList,
                'total_podcasts' => count($podcasts)
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'podcast:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function podcastInfo(Request $request, SerializerInterface $serializer)
    {
        $podcastId = $request->get('podcastId');

        if ($request->isMethod('GET')) {
            $podcast = $this->getDoctrine()
                ->getRepository(Podcast::class)
                ->findOneBy(['id' => $podcastId]);

            if (empty($podcast)) {
                return new Response("No existe el podcast.", 404);
            }

            $podcastData = [
                'Nombre del podcast' => $podcast->getTitulo(),
                'Descripción' => $podcast->getDescripcion(),
                'Fecha de lanzamiento' => $podcast->getAnyo()
            ];

            $data = [
                'podcast' => $podcastData
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'podcast:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function podcastsChapter(Request $request, SerializerInterface $serializer)
    {
        $podcastId = $request->get('podcastId');

        if ($request->isMethod('GET')) {
            $podcast = $this->getDoctrine()
                ->getRepository(Podcast::class)
                ->findOneBy(['id' => $podcastId]);

            if (empty($podcast)) {
                return new Response("No existe el podcast.", 404);
            }

            $chapters = $this->getDoctrine()
                ->getRepository(Capitulo::class)
                ->findBy(['podcast' => $podcastId]);

            if (empty($chapters)) {
                return new Response("No hay capitulos.", 404);
            }

            $podcastData = [
                'Nombre del podcast' => $podcast->getTitulo(),
                'Descripción' => $podcast->getDescripcion(),
                'Fecha de lanzamiento' => $podcast->getAnyo()
            ];

            $chaptersList = [];
            foreach ($chapters as $character) {
                $chaptersList[] = [
                    'Titulo' => $character->getTitulo(),
                    'Duracion' => $character->getDuracion(),
                    'Descripcion' => $character->getDescripcion(),
                    'Fecha' => $character->getFecha()
                ];
            }

            $data = [
                'podcast' => $podcastData,
                'capitulos' => $chaptersList
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'podcast:read','capitulo:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function chapterList(Request $request, SerializerInterface $serializer)
    {
        $capituloId = $request->get('capituloId');

        if ($request->isMethod('GET')) {
            $character = $this->getDoctrine()
                ->getRepository(Capitulo::class)
                ->findOneBy(['id' => $capituloId]);

            if (empty($character)) {
                return new Response("No existe el capitulo.", 404);
            }

            $data = [
                'Titulo' => $character->getTitulo(),
                'Duracion' => $character->getDuracion(),
                'Descripcion' => $character->getDescripcion(),
                'Fecha' => $character->getFecha(),
                'Número de reproducciones' => $character->getNumeroReproducciones(),
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'capitulo:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function podcastFollow(Request $request, SerializerInterface $serializer){
        $userId = $request->get('userId');
        if ($request->isMethod('GET')) {
            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
            if (empty($user)) {
                return new Response("No existe el usuario.", 404);
            }
            $podcastFollow = $user->getPodcast();
            $data = [
                'usuario' => $user->getUsername(),
                'total_podcasts' => count($podcastFollow),
                'podcasts' => $podcastFollow
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => 'user:read','podcasts:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function followOrDeletePodcast(Request $request, SerializerInterface $serializer){
        $userId = $request->get('userId');
        $podcastId = $request->get('podcastId');
        $user = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $userId]);
        if (empty($user)) {
            return new Response("No existe el usuario.", 404);
        }
        $podcast = $this->getDoctrine()
            ->getRepository(Podcast::class)
            ->findOneBy(['id' => $podcastId]);
        if (empty($podcast)) {
            return new Response("No existe el podcast.", 404);
        }
        if($request->isMethod('PUT')){
            $user->getPodcast()->add($podcast);
            $this->getDoctrine()->getManager()->flush();
            return new Response("follow podcast", 200);
        }
        if($request->isMethod('DELETE')){
            $user->getPodcast()->removeElement($podcast);
            $this->getDoctrine()->getManager()->flush();
            return new Response("delete podcast", 200);
        }
        return new Response("Not allowed", 405);
    }
}
