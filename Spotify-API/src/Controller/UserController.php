<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Calidad;
use App\Entity\Cancion;
use App\Entity\Configuracion;
use App\Entity\Free;
use App\Entity\Idioma;
use App\Entity\Premium;
use App\Entity\Suscripcion;
use App\Entity\TipoDescarga;
use App\Entity\Usuario;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class UserController extends AbstractController
{
    public function users(Request $request, SerializerInterface $serializer){
        if ($request->isMethod('GET')) {
            $usuarios = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findAll();

            $data = $serializer->serialize($usuarios, 'json', ['groups' => 'user:read']);

            return new Response($data, 200, ['Content-Type' => 'application/json']);
        }

        if ($request->isMethod('POST')) {
            // leemos query parameter (premium)
            $premium = $request->query->get('premium');

            // leer usuario del body
            $data = $request->getContent();
            $usuario = $serializer->deserialize(
                $data,
                Usuario::class,
                'json',
                ['groups' => 'user:write']);

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($usuario);

            // dependiendo del tipo de usuario, creamos free o premium
            if($premium) {
                $premium = new Premium();
                $premium->setUsuario($usuario);
                $proximaRenovacion = (new \DateTime('today'))->modify('+1 month');
                $premium->setFechaRenovacion($proximaRenovacion);
                $entityManager->persist($premium);
            } else {
                $free = new Free();
                $free->setUsuario($usuario);
                $fechaRevision = (new \DateTime('today'))->modify('+1 month');
                $free->setFechaRevision($fechaRevision);
                $entityManager->persist($free);
            }

            // creamos configuracion por defecto
            $configuracion = new Configuracion();
            $configuracion->setUsuario($usuario);
            $configuracion->setAutoplay(true);
            $configuracion->setNormalizacion(true);
            $configuracion->setAjuste(true);
            $calidad = $entityManager
                ->getRepository(Calidad::class)
                ->findOneBy(['id' => 1]);
            $idioma = $entityManager
                ->getRepository(Idioma::class)
                ->findOneBy(['id' => 1]);
            $tipoDescarga = $entityManager
                ->getRepository(TipoDescarga::class)
                ->findOneBy(['id' => 1]);
            $configuracion->setCalidad($calidad);
            $configuracion->setIdioma($idioma);
            $configuracion->setTipoDescarga($tipoDescarga);

            $entityManager->persist($configuracion);

            $entityManager->flush();

            $data = $serializer->serialize(
                $usuario,
                'json',
                ['groups' => 'user:read']
            );

            return new Response($data, Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
        }

        return new Response("Not allowed", 405);
    }
    public function userInfo(Request $request, SerializerInterface $serializer)
    {
        $id = $request->get('userId');
        $usuario = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $id]);

        $entityManager = $this->getDoctrine()->getManager();

        if (!empty($user)) {
            return new Response("User not found", Response::HTTP_NOT_FOUND);
        }

        if ($request->isMethod('GET')) {
            $data = $serializer->serialize($usuario, 'json', ['groups' => 'user:read']);

            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }

        if ($request->isMethod('PUT')) {
            $data = $request->getContent();

            $serializer->deserialize($data, Usuario::class, 'json', [
                AbstractNormalizer::OBJECT_TO_POPULATE => $usuario,
                AbstractNormalizer::ALLOW_EXTRA_ATTRIBUTES => ['id'],
                'groups' => 'user:write'
            ]);

            $entityManager->flush();

            $data = $serializer->serialize($usuario, 'json', ['groups' => 'user:read']);

            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }

        if ($request->isMethod('DELETE')) {
            $configuracion = $entityManager
                ->getRepository(Configuracion::class)
                ->findOneBy(['usuario' => $usuario]);

            $entityManager->remove($configuracion);

            $free = $entityManager
                ->getRepository(Free::class)
                ->findOneBy(['usuario' => $usuario]);

            if (!empty($free)) {
                $entityManager->remove($free);
            } else {
                $premium = $entityManager
                    ->getRepository(Premium::class)
                    ->findOneBy(['usuario' => $usuario]);

                // si el usuario es premium,
                // tendriamos que sacar todas las suscripciones,
                // de esas suscripciones borrar los pagos asociados,
                // de esos pagos borrar los metodos de pago
                // en esta parte de implementación no vamos a entrar

                $entityManager->remove($premium);

            }
            $entityManager->remove($usuario);

            $entityManager->flush();

            return new Response("User deleted", 200);
        }

        return new Response("Not allowed", 405);
    }
    public function consultaPlan (Request $request, SerializerInterface $serializer){
        if ($request->isMethod('GET')) {

            $id = $request->get('userId');

            $usuario = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $id]);

            if (empty($usuario)) {
                return new Response("User not found", Response::HTTP_NOT_FOUND);
            }

            $fecha = null;
            $plan = 'free';

            $premium = $this->getDoctrine()
                ->getRepository(Premium::class)
                ->findOneBy(['usuario' => $usuario->getId()]);

            if (!empty($premium)) {
                $plan = 'premium';
                $fecha = $premium->getFechaRenovacion();
            } else {
                $free = $this->getDoctrine()
                    ->getRepository(Free::class)
                    ->findOneBy(['usuario' => $usuario->getId()]);

                if (!empty($free)) {
                    $fecha = $free->getFechaRevision();
                }
            }

            $data = [
                'user' => $usuario,
                'plan' => $plan,
                'Fecha' => $fecha
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'user:read']);


            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);

        }
        return new Response("Not allowed", 405);
    }
    public function enablePremium(Request $request, SerializerInterface $serializer){
        if ($request->isMethod('POST')) {
            $id = $request->get('userId');

            $usuario = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $id]);

            if (empty($usuario)) {
                return new Response("User not found", Response::HTTP_NOT_FOUND);
            }

            $entityManager = $this->getDoctrine()->getManager();

            $premium = $this->getDoctrine()
                ->getRepository(Premium::class)
                ->findOneBy(['usuario' => $id]);

            if (empty($premium)) {
                $free = $this->getDoctrine()
                    ->getRepository(Free::class)
                    ->findOneBy(['usuario' => $id]);
                if (!empty($free)) {
                    $entityManager->remove($free);
                }

                $premium = new Premium();
                $premium->setUsuario($usuario);
                $proximaRenovacion = (new \DateTime('today'))->modify('+1 month');
                $premium->setFechaRenovacion($proximaRenovacion);
                $entityManager->persist($premium);
            } else {
                $nuevaFecha = $premium->getFechaRenovacion()->modify('+1 month');
                $premium->setFechaRenovacion($nuevaFecha);
            }

            $suscription = new Suscripcion();
            $suscription->setPremiumUsuario($premium);
            $fechaInicio = new \DateTime('today');
            $suscription->setFechaInicio($fechaInicio);
            $fechaFin = (clone $fechaInicio)->modify('+1 month');
            $suscription->setFechaFin($fechaFin);

            $entityManager->persist($suscription);
            $entityManager->flush();

            $data = [
                'user' => $usuario,
                'plan' => 'premium',
                'suscripcion_inicio' => $suscription->getFechaInicio()
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => 'user:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Not allowed", 405);
    }
    public function paymentUser(Request $request, SerializerInterface $serializer){
        if ($request->isMethod('GET')) {
            $id = $request->get('userId');

            $usuario = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $id]);

            if (empty($usuario)) {
                return new Response("User not found", Response::HTTP_NOT_FOUND);
            }

            $premiumUser = $this->getDoctrine()
                ->getRepository(Premium::class)
                ->findOneBy(['usuario' => $id]);

            $subscriptions = $this->getDoctrine()
                ->getRepository(Suscripcion::class)
                ->findBy(['premiumUsuario' => $premiumUser]);

            $data = [
                'user' => $usuario,
                'premium' => 'Premium',
                'suscripciones' => $subscriptions
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => 'user:read', 'suscripcion:read']);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Not allowed", 405);
    }
    public function subscriptionInfo (Request $request, SerializerInterface $serializer){
        if ($request->isMethod('GET')) {
            $id = $request->get('id');

            $suscripcion = $this->getDoctrine()
                ->getRepository(Suscripcion::class)
                ->findOneBy(['id' => $id]);
            if (empty($suscripcion)) {
                return new Response("Subscription not found", Response::HTTP_NOT_FOUND);
            }

            $data = $serializer->serialize($suscripcion, 'json', ['groups' => ['suscripcion:read', 'premium']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Not allowed", 405);
    }
    public function configurationUser(Request $request, SerializerInterface $serializer){
        $userId = $request -> get('userId');
        $entityManager = $this->getDoctrine()->getManager();

        if ($request->isMethod('GET')) {

            $usuario = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);

            if (empty($usuario)) {
                return new Response("User not found", Response::HTTP_NOT_FOUND);
            }

            $configuration = $this->getDoctrine()
                ->getRepository(Configuracion::class)
                ->findOneBy(['usuario' => $usuario]);

            if (empty($configuration)) {
                return new Response("Configuration not found", Response::HTTP_NOT_FOUND);
            }
            $dataConfiguration = [
                'tipoDescarga' => $configuration->getTipoDescarga(),
                'idioma' => $configuration->getIdioma(),
                'calidad' => $configuration->getCalidad()
            ];

            $data = [
                'user' => $usuario->getUsername(),
                'configuration' => $dataConfiguration
            ];

            $data = $serializer->serialize($data, 'json', ['groups' => ['user:read','configuracion:read','tipoDescargas:read','idioma:read','calidad:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        if ($request->isMethod('PUT')){
            $user = $this->getDoctrine()
                ->getRepository(Usuario::class)
                ->findOneBy(['id' => $userId]);
            if(empty($user)){
                return new Response("No existe el usuario.", 404);
            }
            $configuration = $this->getDoctrine()
                ->getRepository(Configuracion::class)
                ->findOneBy(['usuario' => $user]);

            $data = json_decode($request->getContent(), true);

            $serializer->deserialize($request->getContent(), Configuracion::class, 'json', [
                AbstractNormalizer::OBJECT_TO_POPULATE => $configuration,
                'groups' => 'configuracion:write',
                'allows-extra-attributes' => true,
            ]);

            $calidad = $this->getDoctrine()
                ->getRepository(Calidad::class)
                ->findOneBy(['id' => $data['calidadId']]);

            if(empty($calidad)){
                return new Response("No existe la calidad.", 404);
            }

            $idioma = $this->getDoctrine()
                ->getRepository(Idioma::class)
                ->findOneBy(['id' => $data['idiomaId']]);

            if(empty($idioma)){
                return new Response("No existe el idioma.", 404);
            }

            $tipoDescarga = $this->getDoctrine()
                ->getRepository(TipoDescarga::class)
                ->findOneBy(['id' => $data['tipoDescargaId']]);

            if(empty($tipoDescarga)){
                return new Response("No existe el tipo de descarga.", 404);
            }

            $configuration->setCalidad($calidad);
            $configuration->setIdioma($idioma);
            $configuration->setTipoDescarga($tipoDescarga);
            $entityManager->flush();


            $data = $serializer->serialize($configuration, 'json', ['groups' => ['configuracion:read','tipoDescargas:read','idioma:read','calidad:read']]);
            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);

        }
        return new Response("Not allowed", 405);
    }

    public function savedSongs(Request $request, SerializerInterface $serializer){
        $userId = $request -> get('userId');
        $user = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $userId]);
        if(empty($user)){
            return new Response("No existe el usuario.", 404);
        }
        if ($request -> isMethod('GET')){
            $savedSongs = $user->getCancion();
            if(empty($savedSongs)){
                return new Response("No hay canciones guardadas.", 404);
            }
            $data =[
                'usuario' => $user->getUsername(),
                'cancion' => $savedSongs
            ];
            $data = $serializer->serialize($data, 'json', ['groups' => ['cancion:read','user:read']]);

            return new Response($data, Response::HTTP_OK, ['Content-Type' => 'application/json']);
        }
        return new Response("Not allowed", 405);
    }
    public function updateOrDeleteSavedSong(Request $request, SerializerInterface $serializer){
        $userId = $request -> get('userId');
        $songId = $request -> get('songId');
        $user = $this->getDoctrine()
            ->getRepository(Usuario::class)
            ->findOneBy(['id' => $userId]);
        if(empty($user)){
            return new Response("No existe el usuario.", 404);
        }
        $song = $this->getDoctrine()
            ->getRepository(Cancion::class)
            ->findOneBy(['id' => $songId]);
        if(empty($song)){
            return new Response("No existe la cancion.", 404);
        }
        if ($request -> isMethod('PUT')){
            $user->getCancion()->add($song);
            $this->getDoctrine()->getManager()->flush();
            return new Response("Song saved", 200);
        }
        if ($request -> isMethod('DELETE')){
            $user->getCancion()->removeElement($song);
            $this->getDoctrine()->getManager()->flush();
            return new Response("Song delete", 200);
        }
        return new Response("Not allowed", 405);
    }
}
