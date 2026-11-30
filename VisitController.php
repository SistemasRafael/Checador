<?php

header('Content-Type: application/json');

require_once __DIR__ . '/vendor/autoload.php';
include "config/config.php";

use App\Repositories\VisitRepository;
use App\Models\Visit;
use App\Utilities\Response;

$response = [];

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'add':

        $visitante = new VisitRepository($mysqli);

        try {

            $rutaDestino = __DIR__ . '/upload/visitantes/';

            if (!is_dir($rutaDestino)) {
                mkdir($rutaDestino, 0777, true);
            }

            $archivoIne = '';
            $archivoNss = '';

            $inePathFile = '';
            $nssPathFile = '';

            // Guardar INE
            if (
                isset($_FILES['archivo_ine']) &&
                $_FILES['archivo_ine']['error'] === UPLOAD_ERR_OK
            ) {

                $extension = pathinfo(
                    $_FILES['archivo_ine']['name'],
                    PATHINFO_EXTENSION
                );

                $archivoIne = uniqid('ine_') . '.' . $extension;
                $inePathFile = $rutaDestino . $archivoIne;

                move_uploaded_file(
                    $_FILES['archivo_ine']['tmp_name'],
                    $inePathFile
                );
            }

            // Guardar NSS
            if (
                isset($_FILES['archivo_nss']) &&
                $_FILES['archivo_nss']['error'] === UPLOAD_ERR_OK
            ) {

                $extension = pathinfo(
                    $_FILES['archivo_nss']['name'],
                    PATHINFO_EXTENSION
                );

                $archivoNss = uniqid('nss_') . '.' . $extension;
                $nssPathFile = $rutaDestino . $archivoNss;

                move_uploaded_file(
                    $_FILES['archivo_nss']['tmp_name'],
                    $nssPathFile
                );
            }

            $response = $visitante->add(
                new Visit(
                    visita_grupal_id: 0,
                    nombre_completo: $_POST['nombre_completo'],
                    folio_visita: 0,
                    ine: $_POST['ine'],
                    nss: $_POST['nss'],
                    archivo_nombre_ine: $_POST['archivo_nombre_ine'],
                    archivo_nombre_nss: $_POST['archivo_nombre_nss'],
                    archivo_path_ine: $inePathFile,
                    archivo_path_nss: $nssPathFile,
                    fecha_registro: ''
                )
            );

        } catch (\Exception $e) {

            $response = Response::error(
                $e->getMessage()
            );
        }

        break;

    case 'delete':

        $visitante = new VisitRepository($mysqli);

        try {

            $response = $visitante->delete(
                (int)$_POST['visita_grupal_id']
            );

        } catch (\Exception $e) {

            $response = Response::error(
                $e->getMessage()
            );
        }

        break;
}

echo json_encode($response);