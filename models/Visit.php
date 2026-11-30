<?php
namespace App\Models;

class Visit
{
    public int $visita_grupal_id;
    public string $nombre_completo;
    public int $folio_visita;
    public string $ine;
    public string $nss;
    public string $archivo_nombre_ine;
    public string $archivo_nombre_nss;
    public string $archivo_path_ine;
    public string $archivo_path_nss;
    public string $fecha_registro;

    public function __construct(
        int $visita_grupal_id,
        string $nombre_completo,
        int $folio_visita,
        string $ine,
        string $nss,
        string $archivo_nombre_ine,
        string $archivo_nombre_nss,
        string $archivo_path_ine,
        string $archivo_path_nss,
        string $fecha_registro
    ) {
        $this->visita_grupal_id = $visita_grupal_id;
        $this->nombre_completo = $nombre_completo;
        $this->folio_visita = $folio_visita;
        $this->ine = $ine;
        $this->nss = $nss;
        $this->archivo_nombre_ine = $archivo_nombre_ine;
        $this->archivo_nombre_nss = $archivo_nombre_nss;
        $this->archivo_path_ine = $archivo_path_ine;
        $this->archivo_path_nss = $archivo_path_nss;
        $this->fecha_registro = $fecha_registro;
    }

    public function toArray(): array
    {
        return [
            'visita_grupal_id' => $this->visita_grupal_id,
            'nombre_completo' => $this->nombre_completo,
            'folio_visita' => $this->folio_visita,
            'ine' => $this->ine,
            'nss' => $this->nss,
            'archivo_nombre_ine' => $this->archivo_nombre_ine,
            'archivo_nombre_nss' => $this->archivo_nombre_nss,
            'archivo_path_ine' => $this->archivo_path_ine,
            'archivo_path_nss' => $this->archivo_path_nss,
            'fecha_registro' => $this->fecha_registro
        ];
    }
}