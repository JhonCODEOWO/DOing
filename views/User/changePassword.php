<main class="changePass">
    <div class="doing">
        <h1>DOing</h1>
        <p>Crea y administra tus actividades.</p>
    </div>
    <form action="/account/resetPassword" method="post">
        <div class="flex gap-x-3 items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path d="M0 0h48v48H0z" fill="none" />
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M24 25.28a3.26 3.26 0 0 0-1.64 6.07V36h3.32v-4.65a3.28 3.28 0 0 0 1.61-2.8A3.27 3.27 0 0 0 24 25.28" />
                <rect width="33.23" height="25.73" x="7.38" y="17.77" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" rx="4.32" />
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M13.35 17.77v-2.61a10.66 10.66 0 0 1 21.32 0v2.61" />
            </svg>

            <h2>Ingresa tu nueva contraseña</h2>
        </div>
        <?php if(error("token")): ?>
            <p class="alert alert-error"><?php echo error("token") ?></p>
        <?php endif ?>
        <fieldset class="fieldset">
            <legend for="name" class="fieldset-legend">Contraseña nueva</legend>
            <input type="password" class="input" name="password">
            <p class="label text-error"><?php echo error("password") ?></p>
        </fieldset>
        <fieldset class="fieldset">
            <legend for="name" class="fieldset-legend">Confirma la nueva contraseña</legend>
            <input type="password" class="input" name="password_confirmation">
            <p class="label text-error"><?php echo error("password_confirmation")?> </p>
        </fieldset>
        <input type="hidden" name="token" value="<?php echo $token ?>">
        <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
    </form>
</main>