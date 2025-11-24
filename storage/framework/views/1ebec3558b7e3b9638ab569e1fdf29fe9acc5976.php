<div>
    <div>Nous avons reçu une demande de réinitialisation du mot de passe de votre compte le <?php echo e($data['time']); ?>.</div>
    <div>Demandé depuis IP : <?php echo e($data['ip']); ?> en utilisant <?php echo e($data['browser']); ?> sur <?php echo e($data['operating_system']); ?>

        .</div>
    <div><br></div>
    <div><br></div>
    <div>Le code de récupération de votre compte est : <?php echo e($data['code']); ?></div>
    <br>
    <a href="<?php echo e(route('user.password.code.verify')); ?>">Cliquez ici pour réinitialiser</a>
</div>
<div>
    <div>
        <div><br></div>
    </div>
</div>
<div><br></div>
<div>
    <font color="#cc0000" size="4">Si vous ne souhaitez pas réinitialiser votre mot de passe, veuillez ignorer ce
        message.</font><br>
</div><br>
<?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/email/PASS_RESET_CODE.blade.php ENDPATH**/ ?>