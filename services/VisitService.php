<?php
namespace App\Services;

use App\Repositories\VisitRepository;
use App\Models\Visit;
use App\Utilities\Response;

class VisitService
{
    private VisitRepository $visitRepository;

    public function __construct(
        VisitRepository $visitRepository
    ) {
        $this->visitRepository = $visitRepository;
    }

    public function add(Visit $visit): array {
        return $this->visitRepository
                    ->add($visit);
    }

    public function getByFolioVisita(int $folio_visita): array {
        return $this->visitRepository
                    ->getByFolioVisita($folio_visita);
    }

    public function addMultiVisits(array $visits): array {
        foreach ($visits as $visit) {
            if (!$visit instanceof Visit) {
                return Response::error('El arreglo contiene elementos inválidos.');
            }

            $response = $this->add($visit);

            if (!$response['success']) {
                return $response;
            }
        }

        return Response::success('Visitantes agregados correctamente.');
    }

    public function UpdateFolioVisitaBy(int $visita_grupal_id, int $folio_visita): array {

        $visit = $this->visitRepository->getBy($visita_grupal_id);

        if ($visit === null) {
            return Response::error(
                "No se encontró el visitante con ID {$visita_grupal_id}"
            );
        }

        $visit->folio_visita = $folio_visita;

        return $this->visitRepository->update($visit);
    }

    public function UpdateMultiFolioVisita(array $visita_grupal_ids, int $folio_visita): array {

        foreach ($visita_grupal_ids as $visita_grupal_id) {

            $response = $this->UpdateFolioVisitaBy(
                (int)$visita_grupal_id,
                $folio_visita
            );

            if (!$response['success']) {
                return $response;
            }
        }

        return Response::success(
            'Folio de visita actualizado correctamente para todos los visitantes'
        );
    }
}