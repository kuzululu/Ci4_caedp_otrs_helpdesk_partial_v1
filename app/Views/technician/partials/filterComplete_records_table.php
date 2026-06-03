<div id="CompleteRecords">
<?php if (empty($edp_logs)): ?>
    <tr>
        <td colspan="10" class="text-center fw-bolder">
            <h3 class="text-danger fw-bolder fst-italic">No Record</h3>
        </td>
    </tr>
<?php else: ?>
    <?php $ctr = 1; ?>
    <?php foreach($edp_logs as $edp_log): ?>
        <?php
            $date = $edp_log["date_troubleshoot"];
            $newDate = new DateTime($date);
            $formatDate = $newDate->format("M d, Y");
        ?>
        <tr class="text-center align-middle">
            <td class="align-top"><?= $ctr ?></td>
            <td class="align-top"><?= $edp_log["ticketId"] ?></td>
            <td class="align-top"><?= $formatDate ?></td>
            <td class="align-top"><?= $edp_log["services"] ?></td>
            <td class="align-top"><?= $edp_log["end_user"] ?></td>
            <td class="align-top"><?= $edp_log["unit_status"] ?></td>
            <td class="align-top"><?= $edp_log["remarks"] ?></td>
            <td class="align-top"><?= $edp_log["status_report"] ?></td>
            <td class="hidden align-top">
                <a target="_blank" href="<?= base_url('upload/' . $edp_log['upload_file']) ?>" class="text-success fst-italic fw-bolder">
                    <?= shortenLinkName($edp_log["upload_file"]) ?>
                </a>
            </td>
            <td class="hidden">
                <a href="<?= base_url('technician/complete_report') ?>?id=<?= urlencode(base64_encode($edp_log['id'])) ?>&technician=<?= urlencode(base64_encode(session()->get('first_name') . ' ' . session()->get('last_name'))) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-regular fa-eye"></i>
                </a>
                <a href="#" class="btn btn-outline-primary btn-sm uploadFile" id="<?= $edp_log['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalFileUpload">
                    <i class="fa-regular fa-file"></i>
                </a>
            </td>
        </tr>
        <?php $ctr++; ?>
    <?php endforeach; ?>

  <!-- ✅ Total row — idagdag dito -->
    <tr>
        <th class="border border-2 fw-bolder" colspan="2">Total:</th>
        <td class="border border-2 fst-italic text-success fw-bolder">
            <?= count($edp_logs) ?>
        </td>
    </tr>
    
<?php endif; ?>    
</div>