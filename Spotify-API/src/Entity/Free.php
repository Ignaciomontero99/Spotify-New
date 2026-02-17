<?php

namespace App\Entity;
use Symfony\Component\Serializer\Annotation\Groups;

use Doctrine\ORM\Mapping as ORM;

/**
 * Free
 *
 * @ORM\Table(name="free", indexes={@ORM\Index(name="fk_free_usuario1_idx", columns={"usuario_id"}), @ORM\Index(name="fecha_revision_idx", columns={"fecha_revision"})})
 * @ORM\Entity
 */
class Free
{
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_revision", type="date", nullable=false)
     * @GROUPS ({"free"})
     */
    private $fechaRevision;

    /**
     * @var int
     *
     * @ORM\Column(name="tiempo_publicidad", type="integer", nullable=false, options={"default"="600"})
     */
    private $tiempoPublicidad = 600;

    /**
     * @var Usuario
     *
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     * @ORM\OneToOne(targetEntity="Usuario")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="usuario_id", referencedColumnName="id")
     * })
     */
    private $usuario;

    public function getFechaRevision(): \DateTime
    {
        return $this->fechaRevision;
    }

    public function setFechaRevision(\DateTime $fechaRevision): void
    {
        $this->fechaRevision = $fechaRevision;
    }

    public function getTiempoPublicidad(): int
    {
        return $this->tiempoPublicidad;
    }

    public function setTiempoPublicidad(int $tiempoPublicidad): void
    {
        $this->tiempoPublicidad = $tiempoPublicidad;
    }

    public function getUsuario(): Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(Usuario $usuario): void
    {
        $this->usuario = $usuario;
    }
}
