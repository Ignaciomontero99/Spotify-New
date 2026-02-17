<?php

namespace App\Controller;

use App\Entity\Album;
use App\Entity\Cancion;
use App\Entity\Usuario;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class AlbumController extends AbstractController{
    public function albumFollow(Request $request, SerializerInterface $serializer){
        $userId = $request -> get('userId');
        if ($request->isMethod('GET')) {
            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
            if (empty($user)) {
                return new Response("No existe el usuario.", 404);
            }
            $album = $user->getAlbum();

            if (empty($album)) {
                return new Response("No hay album.", 404);
            }

            $dataUser = [
                'Usuario' => $user->getNombre(),
                'Album' => $album
            ];

            $data = $serializer->serialize($dataUser, 'json', ['groups' => 'user:read', 'album:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("follow artist", 200);
    }
    public function followOrDeleteAlbum(Request $request, SerializerInterface $serializer){
        $userId = $request->get('userId');
        $albumId = $request->get('albumId');
        $user = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $userId]);
        if (empty($user)) {
            return new Response("No existe el usuario.", 404);
        }
        $album = $this->getDoctrine()
            ->getRepository(Album::class)
            ->findOneBy(['id' => $albumId]);
        if (empty($album)) {
            return new Response("No existe el album.", 404);
        }
        if($request->isMethod('PUT')){
            $user->getAlbum()->add($album);
            $this->getDoctrine()->getManager()->flush();
            return new Response("follow album", 200);
        }
        if($request->isMethod('DELETE')){
            $user->getAlbum()->removeElement($album);
            $this->getDoctrine()->getManager()->flush();
            return new Response("delete album", 200);
        }
        return new Response("Not allowed", 405);
    }
    public function albumsList(Request $request, SerializerInterface $serializer){
        if ($request->isMethod('GET')) {
            $albums = $this->getDoctrine()
                ->getRepository(Album::class)
                ->findAll();

            if (empty($albums)) {
                return new Response("No hay albums.", 404);
            }

            $data = [
                'albums' => $albums
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => 'album:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function albumInfo(Request $request, SerializerInterface $serializer){
        $albumId = $request -> get('albumId');

        if ($request->isMethod('GET')) {
            $album = $this->getDoctrine()
                ->getRepository(Album::class)
                ->findOneBy(['id' => $albumId]);
            if (empty($album)) {
                return new Response("No hay album.", 404);
            }
            $data = [
              'album' => $album
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => 'album:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
    public function albumSongs(Request $request, SerializerInterface $serializer){
        $albumId = $request -> get('albumId');
        if ($request->isMethod('GET')) {
            $album = $this->getDoctrine()
                ->getRepository(Album::class)
                ->findOneBy(['id' => $albumId]);
            if (empty($album)) {
                return new Response("No hay album.", 404);
            }
            $songs = $this->getDoctrine()
                ->getRepository(Cancion::class)
                ->findBy(['album' => $albumId]);
            if (empty($songs)) {
                return new Response("No hay canciones.", 404);
            }
            $songData = [
                'nombre_cancion' => $songs->getTitulo(),
                'duracion' => $songs->getDuracion(),
                'ruta' => $songs->getRuta(),
                'reproducciones' => $songs->getNumeroReproducciones()
            ];

            $data = [
                'Album' => $album,
                'Total Canciones' => count($songs),
                'Canciones' => $songData
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'album:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Method not allowed", 405);
    }
}