<?php $__env->startSection('title','Catalogo videogiochi'); ?>

<?php $__env->startSection('content'); ?>

    <h1><?php echo e($titolo); ?></h1>

    <h2>Elenco videogiochi</h2>

    <ul>
        <?php $__empty_1 = true; $__currentLoopData = $videogiochi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $videogioco): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <li><?php echo e($videogioco); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <li>La tua collezione è vuota!</li>
        <?php endif; ?>
    </ul>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('Layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Guglielmo\Documents\GitHub\VO351-2026-001\Guglielmo\Laravel\resources\views/videogiochi.blade.php ENDPATH**/ ?>