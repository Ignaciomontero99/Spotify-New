<?php

namespace App\Controller;

use App\Entity\Album;
use App\Entity\Artista;
use App\Entity\Cancion;
use App\Entity\Usuario;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class ArtistController extends AbstractController{
    public function artists(Request $request, SerializerInterface $serializer){
        if ($request->isMethod('GET')) {
            $artistas = $this->getDoctrine()
                ->getRepository(Artista::class)
                ->findAll();

            if (empty($artistas)) {
                return new Response("No hay artistas.", 404);
            }

            $data = [
                'artista' => $artistas
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'artista:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function artistInfo(Request $request, SerializerInterface $serializer){
        $artistId = $request->get('artistaId');

        if ($request->isMethod('GET')) {
            $artista = $this->getDoctrine()
                ->getRepository(Artista::class)
                ->findOneBy(['id' => $artistId]);

            if (empty($artista)) {
                return new Response("No hay artista.", 404);
            }

            $artistData = [
                'nombre' => $artista->getNombre(),
                'imagen' => $artista->getImagen()
            ];

            $data = [
                'artista' => $artistData
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'artista:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }

    public function artistFollow(Request $request, SerializerInterface $serializer){
        $userId = $request->get('userId');
        if($request->isMethod('GET')){
            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
            if(empty($user)){
                return new Response("No existe el usuario.", 404);
            }
            $artistas = $this->getDoctrine()
                ->getRepository(Artista::class)
                ->findAll();
            if(empty($artistas)){
                return new Response("No hay artistas.", 404);
            }
            $dataArtist =[
              'Nombre' => $artistas->getNombre(),
            ];
            $data = [
                'Usuario' => $user,
                'artista' => $dataArtist
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => 'artista:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }

    public function followOrDeleteArtist(Request $request, SerializerInterface $serializer){
        $userId = $request->get('userId');
        $artistId = $request->get('artistId');
        $user = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $userId]);
        if (empty($user)) {
            return new Response("No existe el usuario.", 404);
        }
        $artista = $this->getDoctrine()
            ->getRepository(Artista::class)
            ->findOneBy(['id' => $artistId]);
        if (empty($artista)) {
            return new Response("No existe el artista.", 404);
        }
        if($request->isMethod('PUT')){
            $user->getArtista()->add($artista);
            $this->getDoctrine()->getManager()->flush();
            return new Response("follow artist", 200);
        }
        if($request->isMethod('DELETE')){
            $user->getArtista()->removeElement($artista);
            $this->getDoctrine()->getManager()->flush();
            return new Response("delete artist", 200);
        }
        return new Response("Not allowed", 405);
    }
    public function artistsAlbums(Request $request, SerializerInterface $serializer){
        $artistId = $request->get('artistaId');
        if ($request->isMethod('GET')) {
            $artista = $this->getDoctrine()
                ->getRepository(Artista::class)
                ->findOneBy(['id' => $artistId]);

            if (empty($artista)) {
                return new Response("No hay artista.", 404);
            }

            $album = $this-> getDoctrine()
                ->getRepository(Album::class)
                ->findOneBy(['artista' => $artista->getId()]);

            $artistData = [
                'nombre' => $artista->getNombre(),
            ];

            $data = [
                'nombre' => $album->getTitulo(),
                'imagen' => $album->getImagen(),
                'artista' => $artistData,
                'fecha inicio Patrocinio' => $album->getFechaInicioPatrocinio(),
                'fecha fin Patrocinio' => $album->getFechaFinPatrocinio(),
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'album:read','album:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);

        }
        return new Response("Method not allowed", 405);
    }
    public function artistsSongs(Request $request, SerializerInterface $serializer)
    {
        $artistId = $request->get('artistaId');
        if ($request->isMethod('GET')) {
            $artista = $this->getDoctrine()
                ->getRepository(Artista::class)
                ->findOneBy(['id' => $artistId]);

            if (empty($artista)) {
                return new Response("No hay artista.", 404);
            }

            $album = $this->getDoctrine()
                ->getRepository(Album::class)
                ->findOneBy(['artista' => $artista->getId()]);

            $canciones = $this->getDoctrine()
                ->getRepository(Cancion::class)
                ->findBy(['album' => $album->getId()]);

            $artistData = [
                'nombre' => $artista->getNombre(),
            ];

            $cancionesData = [];
            foreach ($canciones as $cancion) {
                $cancionesData[] = [
                    'nombre_cancion' => $cancion->getTitulo(),
                    'duracion' => $cancion->getDuracion(),
                    'ruta' => $cancion->getRuta(),
                    'reproducciones' => $cancion->getNumeroReproducciones()
                ];
            }

            $data = [
                'nombre' => $album->getTitulo(),
                'imagen' => $album->getImagen(),
                'artista' => $artistData,
                'fecha inicio Patrocinio' => $album->getFechaInicioPatrocinio(),
                'fecha fin Patrocinio' => $album->getFechaFinPatrocinio(),
                'canciones' => $cancionesData
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'album:read', 'album:read', 'cancion:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);

        }
        return new Response("Method not allowed", 405);
    }



}