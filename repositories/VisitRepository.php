<?php
namespace App\Repositories;

use App\Utilities\Response;
use App\Models\Visit;
use mysqli;

class VisitRepository
{
    private mysqli $mysqli;

    public function __construct(mysqli $mysqli)
    {
        $this->mysqli = $mysqli;
    }

    public function add(Visit $visit) {

        $stmt = $this->mysqli->prepare("
            INSERT INTO arg_visita_grupal
            (
                nombre_completo,
                folio_visita,
                ine,
                nss,
                archivo_nombre_ine,
                archivo_nombre_nss,
                archivo_path_ine,
                archivo_path_nss
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sissssss",
            $visit->nombre_completo,
            $visit->folio_visita,
            $visit->ine,
            $visit->nss,
            $visit->archivo_nombre_ine,
            $visit->archivo_nombre_nss,
            $visit->archivo_path_ine,
            $visit->archivo_path_nss
        );

        if (!$stmt->execute()) {
            return Response::error($stmt->error);
        }

        return Response::success(
            "Registro guardado",
            ["id" => $this->mysqli->insert_id]
        );
    }

    public function delete(int $visita_grupal_id)
    {
        $stmt = $this->mysqli->prepare("
            DELETE FROM arg_visita_grupal
            WHERE visita_grupal_id = ?
        ");

        $stmt->bind_param(
            "i",
            $visita_grupal_id
        );

        if (!$stmt->execute()) {
            return Response::error($stmt->error);
        }

        if ($stmt->affected_rows === 0) {
            return Response::error(
                "No se encontró el visitante con ID {$visita_grupal_id}"
            );
        }

        return Response::success(
            "Visitante eliminado correctamente"
        );
    }

    public function update(Visit $visit): array
    {
        $stmt = $this->mysqli->prepare("
            UPDATE arg_visita_grupal
            SET
                nombre_completo = ?,
                folio_visita = ?,
                ine = ?,
                nss = ?,
                archivo_nombre_ine = ?,
                archivo_nombre_nss = ?,
                archivo_path_ine = ?,
                archivo_path_nss = ?
            WHERE visita_grupal_id = ?
        ");

        $stmt->bind_param(
            "sissssssi",
            $visit->nombre_completo,
            $visit->folio_visita,
            $visit->ine,
            $visit->nss,
            $visit->archivo_nombre_ine,
            $visit->archivo_nombre_nss,
            $visit->archivo_path_ine,
            $visit->archivo_path_nss,
            $visit->visita_grupal_id
        );

        if (!$stmt->execute()) {
            return Response::error($stmt->error);
        }

        if ($stmt->affected_rows === 0) {
            return Response::error(
                "No se encontró el visitante con ID {$visit->visita_grupal_id}"
            );
        }

        return Response::success(
            "Visitante actualizado correctamente"
        );
    }

    public function getBy(int $visita_grupal_id): ?Visit
    {
        $stmt = $this->mysqli->prepare("
            SELECT
                visita_grupal_id,
                nombre_completo,
                folio_visita,
                ine,
                nss,
                archivo_nombre_ine,
                archivo_nombre_nss,
                archivo_path_ine,
                archivo_path_nss,
                fecha_registro
            FROM arg_visita_grupal
            WHERE visita_grupal_id = ?
            LIMIT 1
        ");

        $stmt->bind_param(
            "i",
            $visita_grupal_id
        );

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        $row = $result->fetch_assoc();

        return new Visit(
            visita_grupal_id: (int)$row['visita_grupal_id'],
            nombre_completo: $row['nombre_completo'],
            folio_visita: (int)$row['folio_visita'],
            ine: $row['ine'],
            nss: $row['nss'],
            archivo_nombre_ine: $row['archivo_nombre_ine'],
            archivo_nombre_nss: $row['archivo_nombre_nss'],
            archivo_path_ine: $row['archivo_path_ine'],
            archivo_path_nss: $row['archivo_path_nss'],
            fecha_registro: $row['fecha_registro']
        );
    }
    
    public function getByFolioVisita(int $folio_visita): array
    {
        $stmt = $this->mysqli->prepare("
            SELECT
                visita_grupal_id,
                nombre_completo,
                folio_visita,
                ine,
                nss,
                archivo_nombre_ine,
                archivo_nombre_nss,
                archivo_path_ine,
                archivo_path_nss,
                fecha_registro
            FROM arg_visita_grupal
            WHERE folio_visita = ?
            ORDER BY visita_grupal_id
        ");

        $stmt->bind_param(
            "i",
            $folio_visita
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $visits = [];

        while ($row = $result->fetch_assoc()) {

            $visits[] = new Visit(
                visita_grupal_id: (int)$row['visita_grupal_id'],
                nombre_completo: $row['nombre_completo'],
                folio_visita: (int)$row['folio_visita'],
                ine: $row['ine'],
                nss: $row['nss'],
                archivo_nombre_ine: $row['archivo_nombre_ine'],
                archivo_nombre_nss: $row['archivo_nombre_nss'],
                archivo_path_ine: $row['archivo_path_ine'],
                archivo_path_nss: $row['archivo_path_nss'],
                fecha_registro: $row['fecha_registro']
            );
        }

        return $visits;
    }

}