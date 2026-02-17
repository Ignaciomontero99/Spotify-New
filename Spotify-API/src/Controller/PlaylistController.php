<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Activa;
use App\Entity\AnyadeCancionPlaylist;
use App\Entity\Cancion;
use App\Entity\Eliminada;
use App\Entity\Playlist;
use App\Entity\Usuario;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

class PlaylistController extends AbstractController
{
    public function playlists(Request $request, SerializerInterface $serializer){
        $userId = $request -> get('userId');
        $entityManager = $this->getDoctrine()->getManager();

        if($request->isMethod("GET")){
            $user = $this ->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
            if(empty($user)){
                return new Response("No existe el usuario.", 404);
            }

            $playlist = $this ->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['usuario' => $userId]);
            if(empty($playlist)){
                return new Response("No existe el playlist en el usuario.", 404);
            }

            $dataPlaylist = [
                'id' => $playlist->getId(),
                'titulo' => $playlist->getTitulo(),
                'numero_canciones' => $playlist->getNumeroCanciones(),
                'fecha_creacion' => $playlist->getFechaCreacion()
            ];
            $data =[
                'usuario' => $user,
                'playlist' => $dataPlaylist
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read','playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        if ($request->isMethod("POST")) {
            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
            if (empty($user)) {
                return new Response("No existe el usuario.", 404);
            }
            $data = json_decode($request->getContent(), true);
            if (!isset($data['titulo'])) {
                return new Response("No se ha enviado el titulo.", 400);
            }
 
            $titulo = $data['titulo'];
            
            $playlist = new Playlist();
            $playlist->setTitulo($titulo);
            $playlist->setUsuario($user);
            $entityManager->persist($playlist);
            $entityManager->flush();
            
            $dataPlaylist=[
                'id' => $playlist->getId(),
                'titulo' => $playlist->getTitulo(),
                'numero_canciones' => $playlist->getNumeroCanciones(),
                'fecha_creacion' => $playlist->getFechaCreacion()
            ];
            $data = [
                'usuario' => $user,
                'playlist' => $dataPlaylist
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Not allowed", 405);
    }
    public function playlistInfo(Request $request, SerializerInterface $serializer){
        $playlistId = $request->get('playlistId');

        if ($request->isMethod("GET")) {
            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['id' => $playlistId]);

            if (empty($playlist)) {
                return new Response("No existe el playlist.", 404);
            }

            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $playlist->getUsuario()->getId()]);

            $dataPlaylist = [
                'id' => $playlist->getId(),
                'titulo' => $playlist->getTitulo(),
                'fecha creacion' => $playlist->getFechaCreacion()
            ];
            $data = [
                'usuario' => $user,
                'playlist' => $dataPlaylist

            ];
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }

        return new Response("Not allowed", 405);
    }
    public function songPlaylist(Request $request, SerializerInterface $serializer)
    {
        $playlistId = $request->get('playlistId');
        if ($request->isMethod("GET")) {
            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['id' => $playlistId]);

            if (empty($playlist)) {
                return new Response("No existe el playlist.", 404);
            }

            $songs = $this->getDoctrine()
                ->getRepository(Cancion::class)
                ->findAll();

            if (empty($songs)) {
                return new Response("No hay canciones.", 404);
            }

            $listPlaylistSongs = $this->getDoctrine()
                ->getRepository(AnyadeCancionPlaylist::class)
                ->findBy(['playlist' => $playlistId]);

            if (empty($listPlaylistSongs)) {
                return new Response("No hay canciones en el playlist.", 404);
            }
            $data = [];

            $dataPlaylist = [
                'Nombre playlist' => $playlist->getTitulo(),
            ];

            foreach ($listPlaylistSongs as $listPlaylistSong) {
                $cancion = $listPlaylistSong->getCancion();
                $data[] = [
                    'Playlist' => $dataPlaylist,
                    'nombre_cancion' => $cancion->getTitulo(),
                    'duracion' => $cancion->getDuracion(),
                    'numero_reproducciones' => $cancion->getNumeroReproducciones()
                ];
            }
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read', 'playlists:read', 'cancion:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }

        if ($request->isMethod("POST")) {
            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['id' => $playlistId]);

            if (empty($playlist)) {
                return new Response("No existe el playlist.", 404);
            }

            $data = json_decode($request->getContent(), true);
            $songId = $data['cancionId'];
            $userId = $data['usuarioId'];

            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);

            $song = $this->getDoctrine()
                ->getRepository(Cancion::class)
                ->findOneBy(['id' => $songId]);

            if (empty($song)) {
                return new Response("No existe la canción.", 404);
            }

            $addSongPlaylist = new AnyadeCancionPlaylist();
            $addSongPlaylist->setPlaylist($playlist);
            $addSongPlaylist->setCancion($song);
            $addSongPlaylist->setUsuario($user);
            $addSongPlaylist->setFechaAnyadida(new \DateTime(date('Y-m-d H:i:s')));

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($addSongPlaylist);
            $entityManager->flush();

            $responseData = [
                'Nombre playlist' => $playlist->getTitulo(),
                'Cancion' => $song->getTitulo(),
                'Fecha anyadida' => $addSongPlaylist->getFechaAnyadida()
            ];

            $data = $serializer->serialize($responseData, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
        }

        return new Response("Not allowed", 405);
    }
    public function playlistDeleteSong(Request $request){
        $playlistId = $request->get('playlistId');
        $songId = $request->get('songId');
        if ($request->isMethod("DELETE")) {
            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['id' => $playlistId]);

            if (empty($playlist)) {
                return new Response("No existe el playlist.", 404);
            }

            $songPlaylist = $this->getDoctrine()
                ->getRepository(AnyadeCancionPlaylist::class)
                ->findOneBy([
                    'playlist' => $playlistId,
                    'cancion' => $songId
                ]);

            if (empty($songPlaylist)) {
                return new Response("La canción no existe en la playlist.", 404);
            }

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($songPlaylist);
            $entityManager->flush();

            return new Response("Canción eliminada correctamente", Response::HTTP_OK);
        }
        return new Response("Not allowed", 405);
    }
    public function playlistFollow(Request $request, SerializerInterface $serializer)
    {
        $userId = $request->get('userId');
        if ($request->isMethod("GET")) {
            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
//            dump($user);die;
            if (empty($user)) {
                return new Response("No existe el usuario.", 404);
            }

            $playlistFollow = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findBy(['usuarioSeguidor' => $user->getId()]);

            if (empty($playlistFollow)) {
                return new Response ("No existe ninguna playlist.", 404);
            }

            $data = [];
            foreach ($playlistFollow as $playlist) {
                $data[] = [
                    'id' => $playlist->getId(),
                    'titulo' => $playlist->getTitulo(),
                    'numero_canciones' => $playlist->getNumeroCanciones(),
                    'fecha_creacion' => $playlist->getFechaCreacion()
                ];
            }
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        if ($request->isMethod("PUT")) {
            $data = json_decode($request->getContent(), true);
            $playlistId = $data['playlist_id'];

            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);

            if (empty($user)) {
                return new Response("No existe el usuario.", 404);
            }

            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['id' => $playlistId]);

            if (empty($playlist)) {
                return new Response("No existe la playlist.", 404);
            }

            $playlist->setUsuarioSeguidor($user);

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($playlist);
            $entityManager->flush();

            $responseData = [
                'playlist' => $playlist,
                'usuario' => $user
            ];

            $data = $serializer->serialize($responseData, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }

        if ($request->isMethod("DELETE")) {
            $playlistId = $request->get('playlistId');

            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy([
                    'id' => $playlistId,
                    'usuarioSeguidor' => $userId
                ]);

            if (empty($playlist)) {
                return new Response("No existe la playlist seguida.", 404);
            }

            $playlist->setUsuarioSeguidor(null);

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($playlist);
            $entityManager->flush();

            return new Response("Playlist dejada de seguir correctamente", Response::HTTP_OK);
        }
        return new Response("Not allowed", 405);
    }
    public function followOrDeletePlaylist (Request $request, SerializerInterface $serializer)
    {
        $userId = $request->get('userId');
        $playlistId = $request->get('playlistId');

        $user = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $userId]);
        if (empty($user)) {
            return new Response("No existe el usuario.", 404);
        }
        $playlist = $this->getDoctrine()
            ->getRepository(Playlist::class)
            ->findOneBy(['id' => $playlistId]);
        if (empty($playlist)) {
            return new Response("No existe la playlist.", 404);
        }

        if ($request->isMethod("PUT")) {
            $user->getPlaylist()->add($playlist);
            $this->getDoctrine()->getManager()->flush();

            return new Response("Playlist follow", 200);
        }
        if ($request->isMethod("DELETE")) {
            $user->getPlaylist()->removeElement($playlist);
            $this->getDoctrine()->getManager()->flush();

            return new Response("Playlist delete", 200);
        }
        return new Response("Not allowed", 405);
    }
    public function playlistDelete(Request $request, SerializerInterface $serializer)
    {
        if ($request->isMethod('GET')) {
            $playlists = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findAll();

            if (empty($playlists)) {
                return new Response("No hay playlist.", 404);
            }

            $data = [];

            foreach ($playlists as $playlist) {
                $eliminada = $this->getDoctrine()
                    ->getRepository(Eliminada::class)
                    ->findOneBy(['playlist' => $playlist]);

                if (empty($eliminada)) {
                    $data[] = [
                        'id' => $playlist->getId(),
                        'titulo' => $playlist->getTitulo(),
                        'numero_canciones' => $playlist->getNumeroCanciones(),
                        'fecha_creacion' => $playlist->getFechaCreacion()
                    ];
                }
            }
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Not allowed", 405);
    }
    public function playlistShared(Request $request, SerializerInterface $serializer): Response
    {
        $playlistId = $request->get('playlistId');

        if ($request->isMethod("GET")) {
            $playlist = $this->getDoctrine()
                ->getRepository(Playlist::class)
                ->findOneBy(['id' => $playlistId]);

            if (empty($playlist)) {
                return new Response("No existe el playlist.", 404);
            }

            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $playlist->getUsuario()->getId()]);

            $data = [
                'playlist' => $playlist,
                'usuario' => $user,
                'fecha creacion' => $playlist->getFechaCreacion(),
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read', 'playlists:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }

        return new Response("Not allowed", 405);
    }
}
