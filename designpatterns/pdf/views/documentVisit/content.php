<?php
/** @var array{
 *   empresa: array,
 *   visitantes: array,
 *   visita: array,
 *   vehiculos: array,
 *   atiende: array,
 *   VisitaGrupal: array
 * } $viewData
 */
?>
<div id="content">
    <table id='visitantes' style='font-size: 14px;'>
        <tr>
            <td width='350'><a><?= $viewData['empresa']['usuario'] ?></a></td>
            <td width='120'><a><?= $viewData['empresa']['nss'] ?></a></td>
            <td><a><?= $viewData['empresa']['ine'] ?></a></td>
        </tr>
            <?php
                $count = count($viewData['VisitaGrupal'] ?? []);
                if ($count === 0): ?>

                <?php foreach (($viewData['visitantes'] ?? []) as $item): ?>
                    <tr>
                        <td width='350'><a><?= $item['cantidad'] ?></a></td>
                        <td width='120'><a><?= $item['nss'] ?></a></td>
                        <td><a><?= $item['ine'] ?></a></td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <?php foreach (($viewData['VisitaGrupal'] ?? []) as $index => $item): ?>
                    <?php if ($index > 0 && $index % 6 === 0): ?>
                        <tr style="page-break-before: always;">
                            <td width='350'><a><?= $item->nombre_completo ?></a></td>
                            <td width='120'><a><?= $item->nss ?></a></td>
                            <td><a><?= $item->ine ?></a></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td width='350'><a><?= $item->nombre_completo ?></a></td>
                            <td width='120'><a><?= $item->nss ?></a></td>
                            <td><a><?= $item->ine ?></a></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>

            <?php endif; ?>
    </table>
</div>