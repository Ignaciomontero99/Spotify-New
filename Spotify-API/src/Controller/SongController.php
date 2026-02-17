<?php

namespace App\Controller;

use App\Entity\Cancion;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class SongController extends AbstractController{
    public function songs(Request $request, SerializerInterface $serializer): Response
    {
        if ($request->isMethod('GET')) {
            $canciones = $this->getDoctrine()
                ->getRepository(Cancion::class)
                ->findAll();

            if (empty($canciones)) {
                return new Response("No hay canciones.", 404);
            }

            $songsList = [];
            foreach ($canciones as $cancion) {
                $songsList[] = [
                    'nombre_cancion' => $cancion->getTitulo(),
                    'duracion' => $cancion->getDuracion(),
                    'ruta' => $cancion->getRuta(),
                    'reproducciones' => $cancion->getNumeroReproducciones()
                ];
            }

            $data = [
                'canciones' => $songsList,
                'total_canciones' => count($canciones)
            ];

            $jsonData = $serializer->serialize($data, 'json', ['groups' => 'cancion:read']);
            return new Response($jsonData, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }

    public function songInfo(Request $request, SerializerInterface $serializer): Response
    {
        $cancionId = $request->get('cancionId');
        if ($request->isMethod("GET")) {
            $cancion = $this->getDoctrine()
                ->getRepository(Cancion::class)
                ->findOneBy(['id' => $cancionId]);

            if (empty($cancion)) {
                return new Response("No hay canciones.", 404);
            }

            $songData = [
                'nombre_cancion' => $cancion->getTitulo(),
                'duracion' => $cancion->getDuracion(),
                'ruta' => $cancion->getRuta(),
                'reproducciones' => $cancion->getNumeroReproducciones()
            ];

            $data = [
                'cancion' => $songData
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'cancion:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
}