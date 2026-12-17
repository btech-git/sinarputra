<?php
/* @var $this DefaultController */
/* @var $client AccurateClient */
/* @var $token array */
/* @var $databases array */
/* @var $logs AccurateImportLog[] */
/* @var $error string|null */
/* @var $journalCount integer */

$this->breadcrumbs = array('Accurate');
?>
<h1>Import Jurnal dari Accurate Online</h1>

<?php foreach (array('success', 'error') as $type): ?>
    <?php if (Yii::app()->user->hasFlash($type)): ?>
        <div class="flash-<?php echo $type; ?>"><?php echo CHtml::encode(Yii::app()->user->getFlash($type)); ?></div>
    <?php endif; ?>
<?php endforeach; ?>
<?php if ($error): ?>
    <div class="flash-error"><?php echo CHtml::encode($error); ?></div>
<?php endif; ?>

<h3>1. Koneksi</h3>
<table class="detail-view">
    <tr><th>Mode</th><td><?php echo $client->isApiTokenMode() ? 'API Token' : 'OAuth'; ?></td></tr>
    <tr><th>Status</th><td><?php echo $client->isConnected() ? '<b style="color:green">Terhubung</b>' : '<b style="color:red">Belum terhubung</b>'; ?></td></tr>
    <?php if (!$client->isApiTokenMode() && !empty($token['expires_at'])): ?>
        <tr><th>Token berlaku sampai</th><td><?php echo CHtml::encode($token['expires_at']); ?> (diperbarui otomatis)</td></tr>
    <?php endif; ?>
    <tr><th>Database Accurate</th><td><?php echo CHtml::encode(trim($client->getDatabaseId() . ' ' . (isset($token['database_alias']) ? $token['database_alias'] : ''))); ?></td></tr>
    <tr><th>Host</th><td><?php echo CHtml::encode($client->getHost()); ?></td></tr>
</table>

<?php if (!$client->isApiTokenMode()): ?>
    <p>
        <?php echo CHtml::link($client->isConnected() ? 'Hubungkan ulang ke Accurate' : 'Connect to Accurate', array('connect'), array('class' => 'button')); ?>
        <?php if ($client->isConnected()): ?>
            &nbsp; <?php echo CHtml::link('Pilih database', array('index', 'showDatabases' => 1)); ?>
            &nbsp; <?php echo CHtml::linkButton('Putuskan koneksi', array('submit' => array('disconnect'), 'confirm' => 'Hapus token Accurate yang tersimpan?', 'csrf' => true)); ?>
        <?php endif; ?>
    </p>

    <?php if ($databases): ?>
        <?php echo CHtml::beginForm(array('selectDatabase')); ?>
        <p>
            <?php
            $options = array();
            foreach ($databases as $database) {
                if (isset($database['id'])) {
                    $options[$database['id']] = $database['id'] . ' - ' . (isset($database['alias']) ? $database['alias'] : '');
                }
            }
            echo CHtml::dropDownList('databaseId', $client->getDatabaseId(), $options);
            ?>
            <?php echo CHtml::submitButton('Gunakan database ini'); ?>
        </p>
        <?php echo CHtml::endForm(); ?>
    <?php endif; ?>
<?php else: ?>
    <p>Mode API Token: kredensial diambil dari <tt>protected/config/accurate.php</tt>.</p>
<?php endif; ?>

<h3>2. Import jurnal</h3>
<p>Kosongkan tanggal untuk menarik semua jurnal. Untuk data yang banyak, sebaiknya jalankan dari server:
    <tt>protected/yiic accuratejournal import</tt></p>
<?php echo CHtml::beginForm(array('import')); ?>
<p>
    Dari <?php echo CHtml::dateField('dateFrom', '', array('placeholder' => 'yyyy-mm-dd')); ?>
    sampai <?php echo CHtml::dateField('dateTo', '', array('placeholder' => 'yyyy-mm-dd')); ?>
    <?php echo CHtml::submitButton('Tarik jurnal dari Accurate', array('disabled' => !$client->isConnected())); ?>
</p>
<?php echo CHtml::endForm(); ?>

<h3>3. Hasil</h3>
<p><?php echo CHtml::link('Lihat ' . number_format($journalCount) . ' jurnal yang sudah diimpor', array('journal/admin')); ?></p>

<?php if ($logs): ?>
    <table class="items">
        <tr>
            <th>Mulai</th><th>Selesai</th><th>Status</th><th>Periode</th>
            <th>Diambil</th><th>Baru</th><th>Diperbarui</th><th>Tetap</th><th>Gagal</th><th>Pesan</th>
        </tr>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?php echo CHtml::encode($log->started_datetime); ?></td>
                <td><?php echo CHtml::encode($log->finished_datetime); ?></td>
                <td><?php echo CHtml::encode($log->status); ?></td>
                <td><?php echo CHtml::encode(($log->date_from ? $log->date_from : '...') . ' s/d ' . ($log->date_to ? $log->date_to : '...')); ?></td>
                <td><?php echo (int) $log->fetched; ?></td>
                <td><?php echo (int) $log->inserted; ?></td>
                <td><?php echo (int) $log->updated; ?></td>
                <td><?php echo (int) $log->unchanged; ?></td>
                <td><?php echo (int) $log->failed; ?></td>
                <td><?php echo nl2br(CHtml::encode(mb_substr((string) $log->message, 0, 300))); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
